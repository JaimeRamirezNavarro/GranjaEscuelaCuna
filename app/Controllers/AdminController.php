<?php
// app/Controllers/AdminController.php - Panel de administración.
class AdminController
{
    public function panel(): void
    {
        admin_require_login();

        global $pdo;

        $action = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['action'] ?? '') : '';

        // Las acciones destructivas requieren POST + token CSRF válido.
        if ($action !== '' && !verify_csrf()) {
            $_SESSION['error'] = "Token de seguridad inválido. Vuelve a intentarlo.";
            header('Location: admin.php');
            exit;
        }

        if ($action === 'delete') {
            $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($deleteId) {
                try {
                    $stmt = $pdo->prepare("DELETE FROM inscripciones WHERE id = :id");
                    $stmt->execute([':id' => $deleteId]);
                    $_SESSION['msg'] = "Registro eliminado correctamente.";
                } catch (PDOException $e) {
                    error_log('AdminController (delete): ' . $e->getMessage());
                    $_SESSION['error'] = "No se pudo eliminar el registro.";
                }
            }
            header('Location: admin.php');
            exit;
        }

        if ($action === 'clear_camp') {
            $camp_to_clear = isset($_POST['camp']) ? trim($_POST['camp']) : '';
            $ed_to_clear = isset($_POST['ed']) && ctype_digit((string) $_POST['ed']) ? (int) $_POST['ed'] : null;
            try {
                $sql = "DELETE FROM inscripciones WHERE 1=1";
                $bind = [];
                $desc = 'todas las inscripciones';
                if ($camp_to_clear !== '') {
                    $sql .= " AND campamento = :camp";
                    $bind[':camp'] = $camp_to_clear;
                    $desc = 'el campamento de ' . htmlspecialchars($camp_to_clear);
                }
                if ($ed_to_clear !== null) {
                    $sql .= " AND edicion = :ed";
                    $bind[':ed'] = $ed_to_clear;
                    $desc .= ' (' . $ed_to_clear . ')';
                }
                $stmt = $pdo->prepare($sql);
                $stmt->execute($bind);
                $_SESSION['msg'] = "Se han eliminado las inscripciones de {$desc}.";
            } catch (PDOException $e) {
                error_log('AdminController (clear): ' . $e->getMessage());
                $_SESSION['error'] = "No se pudieron vaciar los registros.";
            }
            header('Location: admin.php');
            exit;
        }

        if ($action === 'set_estado') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $estado = $_POST['estado'] ?? '';
            $validos = ['pendiente', 'pagada', 'confirmada', 'anulada'];
            if ($id && in_array($estado, $validos, true)) {
                try {
                    $pdo->prepare("UPDATE inscripciones SET estado = :e WHERE id = :id")
                        ->execute([':e' => $estado, ':id' => $id]);
                    $_SESSION['msg'] = "Estado actualizado.";
                } catch (PDOException $e) {
                    error_log('AdminController (estado): ' . $e->getMessage());
                    $_SESSION['error'] = "No se pudo actualizar el estado.";
                }
            }
            $back = isset($_GET['page']) ? '?page=' . (int) $_GET['page'] : '';
            header('Location: admin.php' . $back);
            exit;
        }

        if ($action === 'change_password') {
            $actual  = $_POST['current_password'] ?? '';
            $nueva   = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $stmt = $pdo->prepare("SELECT password FROM usuarios WHERE usuario = :u");
            $stmt->execute([':u' => $_SESSION['admin_username']]);
            $row = $stmt->fetch();

            if (!$row || !password_verify($actual, $row['password'])) {
                $_SESSION['error'] = "La contraseña actual no es correcta.";
            } elseif (strlen($nueva) < 8) {
                $_SESSION['error'] = "La nueva contraseña debe tener al menos 8 caracteres.";
            } elseif ($nueva !== $confirm) {
                $_SESSION['error'] = "La confirmación no coincide.";
            } else {
                $pdo->prepare("UPDATE usuarios SET password = :p WHERE usuario = :u")
                    ->execute([':p' => password_hash($nueva, PASSWORD_DEFAULT), ':u' => $_SESSION['admin_username']]);
                $_SESSION['msg'] = "Contraseña actualizada correctamente.";
            }
            header('Location: admin.php');
            exit;
        }

        // --- Campaña activa y filtros de edición ---------------------------
        $activa = cuna_campana();

        // Distinguir "sin filtros" (abrir en la edición actual) de filtros explícitos.
        $param_keys = ['camp', 'ed', 'q', 'estado', 'from', 'to', 'page', 'all'];
        $has_params = false;
        foreach ($param_keys as $k) {
            if (array_key_exists($k, $_GET)) {
                $has_params = true;
                break;
            }
        }

        $camp_filter = isset($_GET['camp']) ? trim((string) $_GET['camp']) : '';
        if (!in_array($camp_filter, ['Verano', 'Navidad', 'Easter'], true)) {
            $camp_filter = '';
        }

        $ed_has = array_key_exists('ed', $_GET);
        $ed_raw = $ed_has ? trim((string) $_GET['ed']) : '';

        if (!$has_params) {
            $camp_filter = $activa['campamento'];
            $ed_filter = (string) $activa['anio'];
        } elseif ($ed_has) {
            $ed_filter = ctype_digit($ed_raw) ? (int) $ed_raw : '';
        } elseif ($camp_filter !== '') {
            $ed_filter = (int) cuna_anio_campana($camp_filter);
        } else {
            $ed_filter = '';
        }

        $search = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
        $from = isset($_GET['from']) ? trim((string) $_GET['from']) : '';
        $to = isset($_GET['to']) ? trim((string) $_GET['to']) : '';
        $estado_filter = isset($_GET['estado']) ? trim((string) $_GET['estado']) : '';
        if (!in_array($estado_filter, ['pendiente', 'pagada', 'confirmada', 'anulada'], true)) {
            $estado_filter = '';
        }

        // Años disponibles (+ edición activa y seleccionada aunque aún no tengan filas).
        $ediciones = array_map('intval', $pdo->query(
            "SELECT DISTINCT edicion FROM inscripciones WHERE edicion IS NOT NULL ORDER BY edicion DESC"
        )->fetchAll(PDO::FETCH_COLUMN));
        $ediciones[] = (int) $activa['anio'];
        if ($ed_filter !== '') {
            $ediciones[] = (int) $ed_filter;
        }
        $ediciones = array_values(array_unique($ediciones));
        rsort($ediciones);

        // Ámbito: campamento + edición (para las tarjetas y el resumen).
        $where_scope = "WHERE 1=1";
        $params_scope = [];
        if ($camp_filter !== '') {
            $where_scope .= " AND campamento = :camp";
            $params_scope[':camp'] = $camp_filter;
        }
        if ($ed_filter !== '') {
            $where_scope .= " AND edicion = :ed";
            $params_scope[':ed'] = (int) $ed_filter;
        }

        $where = $where_scope;
        $params = $params_scope;

        if ($search !== '') {
            $where .= " AND (
                tutor_nombre LIKE :q
                OR tutor_apellidos LIKE :q
                OR tutor_dni LIKE :q
                OR tutor_telefono LIKE :q
                OR tutor_email LIKE :q
                OR nino_nombre LIKE :q
                OR nino_apellidos LIKE :q
                OR nino_nacimiento LIKE :q
            )";
            $params[':q'] = '%' . $search . '%';
        }
        if ($from !== '') {
            $where .= " AND fecha_registro >= :from";
            $params[':from'] = $from . ' 00:00:00';
        }
        if ($to !== '') {
            $where .= " AND fecha_registro <= :to";
            $params[':to'] = $to . ' 23:59:59';
        }
        if ($estado_filter !== '') {
            $where .= " AND estado = :estado";
            $params[':estado'] = $estado_filter;
        }

        // Tarjetas del ámbito seleccionado (independientes de búsqueda/estado).
        $statsStmt = $pdo->prepare("SELECT COUNT(*) AS total,
            COALESCE(SUM(estado = 'pendiente'), 0) AS pendiente,
            COALESCE(SUM(estado = 'pagada'), 0) AS pagada,
            COALESCE(SUM(estado = 'confirmada'), 0) AS confirmada,
            COALESCE(SUM(estado = 'anulada'), 0) AS anulada
            FROM inscripciones $where_scope");
        $statsStmt->execute($params_scope);
        $stats = $statsStmt->fetch();

        // Resumen de todas las ediciones (para saltar de una a otra).
        $resumen_ediciones = $pdo->query("SELECT campamento, edicion, COUNT(*) AS total,
            COALESCE(SUM(estado = 'pendiente'), 0) AS pendiente
            FROM inscripciones
            GROUP BY campamento, edicion
            ORDER BY edicion DESC, campamento")->fetchAll();

        try {
            $countStmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones $where");
            $countStmt->execute($params);
            $total_filtrado = (int) $countStmt->fetchColumn();

            $per_page = 25;
            $total_pages = max(1, (int) ceil($total_filtrado / $per_page));
            $page = max(1, min($total_pages, (int) ($_GET['page'] ?? 1)));
            $offset = ($page - 1) * $per_page;

            $stmt = $pdo->prepare("SELECT * FROM inscripciones $where ORDER BY fecha_registro DESC LIMIT :limit OFFSET :offset");
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $inscripciones = $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('AdminController (consulta): ' . $e->getMessage());
            die("No se pudieron cargar las inscripciones.");
        }

        require __DIR__ . '/../Views/admin/admin.php';
    }
}
