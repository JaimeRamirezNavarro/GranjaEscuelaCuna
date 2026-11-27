<?php
// app/Models/Database.php - Conexión a SQLite, migraciones y semilla de administrador.

require_once __DIR__ . '/../Core/env.php';
cuna_load_env();

$db_dir = dirname(__DIR__, 2) . '/data';
if (!is_dir($db_dir)) {
    @mkdir($db_dir, 0775, true);
}
$db_path = getenv('DB_PATH') ?: $db_dir . '/database.sqlite';
$db_path_dir = dirname($db_path);
if (!is_dir($db_path_dir)) {
    @mkdir($db_path_dir, 0775, true);
}

function migrations_latest_version(): int
{
    $max = 0;
    foreach (glob(dirname(__DIR__) . '/migrations/*.sql') ?: [] as $file) {
        $max = max($max, (int) basename($file, '.sql'));
    }
    return $max;
}

function migrate(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS schema_migrations (
        version INTEGER PRIMARY KEY,
        applied_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $applied = [];
    foreach ($pdo->query("SELECT version FROM schema_migrations") as $row) {
        $applied[(int) $row['version']] = true;
    }

    $files = glob(dirname(__DIR__) . '/migrations/*.sql') ?: [];
    sort($files);
    foreach ($files as $file) {
        $version = (int) basename($file, '.sql');
        if (isset($applied[$version])) {
            continue;
        }
        try {
            $pdo->exec(file_get_contents($file));
        } catch (PDOException $e) {
            // Tolerar columnas ya existentes en instalaciones antiguas.
            if (stripos($e->getMessage(), 'duplicate column name') === false) {
                throw $e;
            }
        }
        $stmt = $pdo->prepare("INSERT INTO schema_migrations (version) VALUES (?)");
        $stmt->execute([$version]);
    }

    ensure_columns($pdo);
}

// Añade columnas faltantes en instalaciones previas al sistema de migraciones.
function ensure_columns(PDO $pdo): void
{
    $cols = [];
    foreach ($pdo->query("PRAGMA table_info(inscripciones)") as $row) {
        $cols[$row['name']] = true;
    }
    if (!isset($cols['estado'])) {
        $pdo->exec("ALTER TABLE inscripciones ADD COLUMN estado TEXT NOT NULL DEFAULT 'pendiente'");
    }
    if (!isset($cols['padre_id'])) {
        $pdo->exec("ALTER TABLE inscripciones ADD COLUMN padre_id INTEGER");
    }
    if (!isset($cols['importe'])) {
        $pdo->exec("ALTER TABLE inscripciones ADD COLUMN importe REAL NOT NULL DEFAULT 50");
    }

    $userCols = [];
    foreach ($pdo->query("PRAGMA table_info(usuarios)") as $row) {
        $userCols[$row['name']] = true;
    }
    if (!isset($userCols['totp_secret'])) {
        $pdo->exec("ALTER TABLE usuarios ADD COLUMN totp_secret TEXT");
    }
}

function seed_admin(PDO $pdo): void
{
    $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios");
    if ($stmt->fetchColumn() == 0) {
        // La contraseña inicial se toma de .env. Si no existe, se genera una
        // aleatoria y se guarda en data/.admin-password (fuera de Git y de HTTP).
        $initial_password = getenv('GRANJA_ADMIN_PASSWORD') ?: '';
        $password_file = dirname(__DIR__, 2) . '/data/.admin-password';

        if ($initial_password === '' && is_file($password_file)) {
            $initial_password = trim((string) file_get_contents($password_file));
        }

        if ($initial_password === '') {
            $initial_password = bin2hex(random_bytes(12));
            @file_put_contents($password_file, $initial_password, LOCK_EX);
            @chmod($password_file, 0600);
            error_log('GRANJA_ADMIN_PASSWORD no definida: contraseña inicial generada en data/.admin-password');
        }

        $insert = $pdo->prepare("INSERT INTO usuarios (usuario, password) VALUES (:usuario, :password)");
        $insert->execute([
            ':usuario' => 'admin',
            ':password' => password_hash($initial_password, PASSWORD_DEFAULT),
        ]);
    }
}

// Rellena la edición de inscripciones antiguas aplicando la regla del campamento
// a su fecha de registro. Se ejecuta una sola vez (al pasar a la versión 8).
function backfill_edicion(PDO $pdo): void
{
    if (!function_exists('cuna_anio_campana')) {
        require_once dirname(__DIR__) . '/config/config.php';
    }

    $rows = $pdo->query("SELECT id, campamento, fecha_registro FROM inscripciones WHERE edicion IS NULL")->fetchAll();
    if (!$rows) {
        return;
    }

    $upd = $pdo->prepare("UPDATE inscripciones SET edicion = :ed WHERE id = :id");
    foreach ($rows as $row) {
        $ts = strtotime((string) ($row['fecha_registro'] ?: 'now')) ?: time();
        $upd->execute([
            ':ed' => cuna_anio_campana((string) $row['campamento'], $ts),
            ':id' => (int) $row['id'],
        ]);
    }
}

try {
    $pdo = new PDO("sqlite:" . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Ajustes de concurrencia y rendimiento para SQLite.
    $pdo->exec("PRAGMA foreign_keys = ON");
    $pdo->exec("PRAGMA busy_timeout = 5000");
    $pdo->exec("PRAGMA synchronous = NORMAL");
    $pdo->exec("PRAGMA temp_store = MEMORY");
    $pdo->exec("PRAGMA cache_size = -20000"); // ~20 MB
    $pdo->query("PRAGMA journal_mode = WAL")->fetchColumn();

    // Las migraciones solo se comprueban cuando cambia la versión (evita DDL por petición).
    $latest = migrations_latest_version();
    $marker = $db_path_dir . '/.schema-version';
    $current = is_file($marker) ? (int) trim((string) file_get_contents($marker)) : -1;

    if ($current < $latest) {
        $lock = @fopen($db_path_dir . '/.migrate.lock', 'c');
        if ($lock && flock($lock, LOCK_EX)) {
            clearstatcache(true, $marker);
            $current = is_file($marker) ? (int) trim((string) file_get_contents($marker)) : -1;
            if ($current < $latest) {
                migrate($pdo);
                @file_put_contents($marker, (string) $latest);
            }
            flock($lock, LOCK_UN);
            fclose($lock);
        } else {
            migrate($pdo);
        }
    }

    // Instalaciones que ya tenían inscripciones antes de existir `edicion`.
    if ($current < 8) {
        backfill_edicion($pdo);
    }

    seed_admin($pdo);
} catch (PDOException $e) {
    error_log('db.php: ' . $e->getMessage());
    die("Error de conexión a la base de datos.");
}
