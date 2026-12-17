<?php
// app/config/config.php - Configuración de la inscripción y el pago.

require_once __DIR__ . '/../Core/env.php';
cuna_load_env();

if (!ini_get('date.timezone')) {
    date_default_timezone_set('Europe/Madrid');
}

function cuna_importe(): float
{
    return (float) (getenv('CUNA_IMPORTE') ?: 50);
}

function cuna_iban(): string
{
    return getenv('CUNA_IBAN') ?: '';
}

function cuna_titular(): string
{
    return getenv('CUNA_TITULAR') ?: 'Granja Escuela Cuna';
}

function cuna_importe_fmt(?float $importe = null): string
{
    return number_format($importe ?? cuna_importe(), 0, ',', '.') . ' €';
}

function cuna_concepto(string $campamento, string $nino): string
{
    return 'Inscripción ' . $campamento . ' - ' . $nino;
}

// Resumen compacto de días/semanas para el panel: "S1: 28, 29, 30, 31 · S2: 4, 5, 7, 8".
function cuna_resumen_dias(array $items): string
{
    $grupos = [1 => [], 2 => []];
    $otros = [];
    foreach ($items as $item) {
        $item = trim((string) $item);
        if (preg_match('/^S([12])-(\d+)$/', $item, $m)) {
            $grupos[(int) $m[1]][] = (int) $m[2];
        } elseif ($item !== '') {
            $otros[] = $item;
        }
    }

    $partes = [];
    foreach ([1, 2] as $semana) {
        if ($grupos[$semana]) {
            $partes[] = 'S' . $semana . ': ' . implode(', ', $grupos[$semana]);
        }
    }
    if ($otros) {
        $partes[] = implode(', ', $otros);
    }
    return implode(' · ', $partes);
}

// Documento del tutor: DNI (8 dígitos + letra) o NIE/NIF que empieza por letra
// (letra + 7 dígitos + letra o dígito), p. ej. 12345678A o X1234567L.
function cuna_documento_valido(string $doc): bool
{
    $doc = strtoupper(trim($doc));
    return (bool) preg_match('/^([0-9]{8}[A-Z]|[A-Z][0-9]{7}[A-Z0-9])$/', $doc);
}

function cuna_is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    $trustProxy = filter_var(getenv('TRUST_PROXY') ?: '0', FILTER_VALIDATE_BOOLEAN);
    if ($trustProxy) {
        $proto = strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')[0]));
        return $proto === 'https';
    }
    return false;
}

function cuna_url(): string
{
    $env = getenv('APP_URL');
    if ($env) {
        return rtrim($env, '/');
    }
    $https = cuna_is_https();
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host;
}

function cuna_anio(?int $ts = null): int
{
    return (int) date('Y', $ts ?? time());
}

// Domingo de Pascua (Meeus/Jones/Butcher), sin depender de ext-calendar.
function cuna_easter_ts(int $year): int
{
    $a = $year % 19;
    $b = intdiv($year, 100);
    $c = $year % 100;
    $d = intdiv($b, 4);
    $e = $b % 4;
    $f = intdiv($b + 8, 25);
    $g = intdiv($b - $f + 1, 3);
    $h = (19 * $a + $b - $d - $g + 15) % 30;
    $i = intdiv($c, 4);
    $k = $c % 4;
    $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
    $m = intdiv($a + 11 * $h + 22 * $l, 451);
    $month = intdiv($h + $l - 7 * $m + 114, 31);
    $day = (($h + $l - 7 * $m + 114) % 31) + 1;
    return (int) mktime(0, 0, 0, $month, $day, $year);
}

function cuna_mes_es(int $month): string
{
    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
    ];
    return $meses[$month] ?? '';
}

// Año de la próxima/actual edición de cada campamento.
function cuna_anio_campana(string $camp, ?int $ts = null): int
{
    $ts = $ts ?? time();
    $year = (int) date('Y', $ts);

    if ($camp === 'Easter') {
        $easter = cuna_easter_ts($year);
        return $ts > strtotime('+1 day', $easter) ? $year + 1 : $year;
    }
    if ($camp === 'Verano') {
        return ((int) date('n', $ts) > 8) ? $year + 1 : $year;
    }
    return $year; // Navidad
}

// Campaña activa según la fecha, con el texto del plazo ya redactado.
function cuna_campana(?int $ts = null): array
{
    $ts = $ts ?? time();
    $easter = cuna_easter_ts((int) date('Y', $ts));
    $easterStart = strtotime('-7 days', $easter); // Domingo de Ramos
    $easterEnd = strtotime('+1 day', $easter);
    $month = (int) date('n', $ts);

    if ($ts >= $easterStart && $ts <= $easterEnd) {
        $camp = 'Easter';
        $fase = 'celebracion';
        $badge = 'Primavera';
        $titulo = 'Campamento de Easter';
    } elseif ($ts < $easterStart) {
        $camp = 'Easter';
        $fase = 'preinscripcion';
        $badge = 'Primavera';
        $titulo = 'Campamento de Easter';
    } elseif ($month >= 7 && $month <= 8) {
        $camp = 'Verano';
        $fase = 'celebracion';
        $badge = 'Verano';
        $titulo = 'Campamento de Verano';
    } elseif ($month <= 6) {
        $camp = 'Verano';
        $fase = 'preinscripcion';
        $badge = 'Verano';
        $titulo = 'Campamento de Verano';
    } elseif ($month === 12) {
        $camp = 'Navidad';
        $fase = 'celebracion';
        $badge = 'Invierno';
        $titulo = 'Campamento de Navidad';
    } else {
        $camp = 'Navidad';
        $fase = 'preinscripcion';
        $badge = 'Invierno';
        $titulo = 'Campamento de Navidad';
    }

    $anio = cuna_anio_campana($camp, $ts);
    $plazo = $fase === 'preinscripcion'
        ? "Ya está abierto el plazo de pre-inscripción para el {$titulo} {$anio}."
        : "El {$titulo} {$anio} ya está en marcha. Consulta las plazas disponibles.";

    $urls = ['Verano' => 'verano.php', 'Navidad' => 'navidad.php', 'Easter' => 'easter.php'];

    return [
        'campamento'    => $camp,
        'anio'          => $anio,
        'fase'          => $fase,
        'titulo'        => $titulo,
        'badge'         => $badge . ' ' . $anio,
        'plazo_texto'   => $plazo,
        'plazo_abierto' => $fase === 'preinscripcion',
        'url'           => $urls[$camp],
    ];
}

function cuna_root(): string
{
    return dirname(__DIR__, 2);
}

// Devuelve una URL de asset con versión (cache busting).
function asset(string $path): string
{
    $file = cuna_root() . '/' . ltrim($path, '/');
    $version = is_file($file) ? filemtime($file) : time();
    return $path . '?v=' . $version;
}

// ¿Estamos sirviendo el bundle de React desde Vite en desarrollo?
function vite_is_dev(): bool
{
    return (bool) getenv('VITE_DEV');
}

// Devuelve la URL del entry de Vite (hash en producción, dev server en desarrollo).
function vite_asset(string $entry): ?string
{
    if (vite_is_dev()) {
        return 'http://127.0.0.1:5173/' . ltrim($entry, '/');
    }

    $base = cuna_root() . '/assets/dist/';
    foreach ([$base . '.vite/manifest.json', $base . 'manifest.json'] as $manifestPath) {
        if (!is_file($manifestPath)) {
            continue;
        }

        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        $file = $manifest[$entry]['file'] ?? null;
        if ($file) {
            return 'assets/dist/' . ltrim($file, '/');
        }
    }

    return null;
}

// Tema visual de fondo según la temporada.
function cuna_tema(?string $camp = null): string
{
    if ($camp === null) {
        $camp = cuna_campana()['campamento'];
    }
    return ['Verano' => 'verano', 'Navidad' => 'invierno', 'Easter' => 'easter'][$camp] ?? 'neutral';
}

function cuna_estados(): array
{
    return [
        'pendiente' => [
            'label' => 'Pendiente de pago',
            'badge' => 'bg-amber-100 text-amber-700',
            'icon'  => 'bi-hourglass-split',
            'desc'  => 'Hemos registrado tu solicitud. Realiza el pago para confirmar la plaza.',
        ],
        'pagada' => [
            'label' => 'Pago recibido',
            'badge' => 'bg-sky-100 text-sky-700',
            'icon'  => 'bi-credit-card-fill',
            'desc'  => 'Hemos recibido tu pago y lo estamos verificando.',
        ],
        'confirmada' => [
            'label' => 'Confirmada',
            'badge' => 'bg-green-100 text-green-700',
            'icon'  => 'bi-check-circle-fill',
            'desc'  => '¡Plaza confirmada! Te esperamos en la granja.',
        ],
        'anulada' => [
            'label' => 'Anulada',
            'badge' => 'bg-red-100 text-red-700',
            'icon'  => 'bi-x-circle-fill',
            'desc'  => 'La inscripción ha sido anulada. Contacta con nosotros si es un error.',
        ],
    ];
}

function cuna_estado_meta(string $estado): array
{
    $estados = cuna_estados();
    return $estados[$estado] ?? $estados['pendiente'];
}
