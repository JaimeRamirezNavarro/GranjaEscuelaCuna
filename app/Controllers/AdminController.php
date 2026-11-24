<?php
// app/Controllers/AdminController.php - Panel de administración.
class AdminController
{
    public function panel(): void
    {
        if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
            header('Location: login.php');
            exit;
        }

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
            try {
                if ($camp_to_clear !== '') {
                    $stmt = $pdo->prepare("DELETE FROM inscripciones WHERE campamento = :camp");
                    $stmt->execute([':camp' => $camp_to_clear]);
                    $_SESSION['msg'] = "Se han eliminado todas las inscripciones del campamento de " . htmlspecialchars($camp_to_clear) . ".";
                } else {
                    $pdo->exec("DELETE FROM inscripciones");
                    $_SESSION['msg'] = "Se han eliminado todas las inscripciones de la base de datos.";
                }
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

        // Estadísticas.
        $total_registros = $pdo->query("SELECT COUNT(*) FROM inscripciones")->fetchColumn();
        $total_verano = $pdo->query("SELECT COUNT(*) FROM inscripciones WHERE campamento = 'Verano'")->fetchColumn();
        $total_navidad = $pdo->query("SELECT COUNT(*) FROM inscripciones WHERE campamento = 'Navidad'")->fetchColumn();
        $total_easter = $pdo->query("SELECT COUNT(*) FROM inscripciones WHERE campamento = 'Easter'")->fetchColumn();
        $por_mes = $pdo->query("SELECT strftime('%Y-%m', fecha_registro) AS mes, COUNT(*) AS total FROM inscripciones GROUP BY mes ORDER BY mes DESC LIMIT 6")->fetchAll();

        // Filtros.
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        $camp_filter = isset($_GET['camp']) ? trim($_GET['camp']) : '';
        $from = isset($_GET['from']) ? trim($_GET['from']) : '';
        $to = isset($_GET['to']) ? trim($_GET['to']) : '';
        $estado_filter = isset($_GET['estado']) ? trim($_GET['estado']) : '';

        $where = "WHERE 1=1";
        $params = [];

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
        if ($camp_filter !== '') {
            $where .= " AND campamento = :camp";
            $params[':camp'] = $camp_filter;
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
