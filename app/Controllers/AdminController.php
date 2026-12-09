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

    // Alta manual de una inscripción desde el panel (teléfono, correo, presencial).
    public function nuevo(): void
    {
        admin_require_login();
        global $pdo;

        $activa = cuna_campana();
        $edicionesActuales = [
            'Verano'  => cuna_anio_campana('Verano'),
            'Navidad' => cuna_anio_campana('Navidad'),
            'Easter'  => cuna_anio_campana('Easter'),
        ];

        $camp = isset($_GET['camp']) ? trim((string) $_GET['camp']) : $activa['campamento'];
        if (!in_array($camp, ['Verano', 'Navidad', 'Easter'], true)) {
            $camp = $activa['campamento'];
        }
        $ed = isset($_GET['ed']) && ctype_digit((string) $_GET['ed'])
            ? (int) $_GET['ed']
            : $edicionesActuales[$camp];

        $error = '';
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) {
                $error = 'La sesión ha caducado. Recarga la página e inténtalo de nuevo.';
            } else {
                $old = $_POST;

                $camp = trim((string) ($_POST['campamento'] ?? ''));
                if (!in_array($camp, ['Verano', 'Navidad', 'Easter'], true)) {
                    $camp = '';
                }
                $edicion = (int) ($_POST['edicion'] ?? 0);
                $ed = $edicion;
                $estado = (string) ($_POST['estado'] ?? 'pendiente');
                $importe = (float) ($_POST['importe'] ?? cuna_importe());

                $tutorNombre    = trim((string) ($_POST['tutorNombre'] ?? ''));
                $tutorApellidos = trim((string) ($_POST['tutorApellidos'] ?? ''));
                $tutorDNI       = strtoupper(trim((string) ($_POST['tutorDNI'] ?? '')));
                $tutorTelefono  = trim((string) ($_POST['tutorTelefono'] ?? ''));
                $tutorEmail     = filter_var(trim((string) ($_POST['tutorEmail'] ?? '')), FILTER_VALIDATE_EMAIL);
                $ninoNombre     = trim((string) ($_POST['ninoNombre'] ?? ''));
                $ninoApellidos  = trim((string) ($_POST['ninoApellidos'] ?? ''));
                $ninoNacimiento = trim((string) ($_POST['ninoNacimiento'] ?? ''));
                $alergias       = trim((string) ($_POST['alergias'] ?? ''));
                $observaciones  = trim((string) ($_POST['observaciones'] ?? ''));
                $autorizaImagen = !empty($_POST['autorizaImagen']) ? 1 : 0;
                $matinal        = !empty($_POST['matinal']) ? 'Sí' : 'No';
                $comedor        = !empty($_POST['comedor']) ? 'Sí' : 'No';
                if ($camp === 'Navidad') {
                    $matinal = 'No';
                }

                $semanas = [];
                foreach ($_POST as $key => $value) {
                    if (!is_string($value) || $value === '') {
                        continue;
                    }
                    $esAsistencia = false;
                    if ($camp === 'Navidad' && str_starts_with($key, 'nDia')) {
                        $esAsistencia = true;
                    } elseif ($camp === 'Verano' && str_starts_with($key, 'sem')) {
                        $esAsistencia = true;
                    } elseif ($camp === 'Easter' && (str_starts_with($key, 'eDia') || $key === 'eMes')) {
                        $esAsistencia = true;
                    }
                    if ($esAsistencia) {
                        $semanas[] = $value;
                    }
                }

                if ($camp === '') {
                    $error = 'Selecciona un campamento.';
                } elseif ($edicion < 2000 || $edicion > 2100) {
                    $error = 'La edición (año) no es válida.';
                } elseif (!in_array($estado, ['pendiente', 'pagada', 'confirmada', 'anulada'], true)) {
                    $error = 'El estado no es válido.';
                } elseif ($importe < 0) {
                    $error = 'El importe no puede ser negativo.';
                } elseif ($tutorNombre === '' || mb_strlen($tutorNombre) > 100) {
                    $error = 'Revisa el nombre del tutor.';
                } elseif ($tutorApellidos === '' || mb_strlen($tutorApellidos) > 150) {
                    $error = 'Revisa los apellidos del tutor.';
                } elseif (!preg_match('/^[0-9]{8}[A-Za-z]$/', $tutorDNI)) {
                    $error = 'El DNI del tutor no es válido (8 números y una letra).';
                } elseif (!preg_match('/^[+0-9][0-9\s\-]{6,20}$/', $tutorTelefono)) {
                    $error = 'El teléfono del tutor no es válido.';
                } elseif (!$tutorEmail) {
                    $error = 'El correo del tutor no es válido.';
                } elseif ($ninoNombre === '' || mb_strlen($ninoNombre) > 100) {
                    $error = 'Revisa el nombre del niño/a.';
                } elseif ($ninoApellidos === '' || mb_strlen($ninoApellidos) > 150) {
                    $error = 'Revisa los apellidos del niño/a.';
                } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ninoNacimiento)) {
                    $error = 'La fecha de nacimiento no es válida.';
                } elseif (!$semanas) {
                    $error = 'Selecciona al menos un día o semana de asistencia.';
                } elseif (mb_strlen($observaciones) > 1000) {
                    $error = 'Las observaciones son demasiado largas (máximo 1000 caracteres).';
                }

                if ($error === '') {
                    try {
                        $dup = $pdo->prepare("SELECT id FROM inscripciones
                            WHERE campamento = :camp AND edicion = :ed
                              AND tutor_dni = :dni AND nino_nombre = :nn AND nino_apellidos = :na");
                        $dup->execute([
                            ':camp' => $camp,
                            ':ed'   => $edicion,
                            ':dni'  => $tutorDNI,
                            ':nn'   => $ninoNombre,
                            ':na'   => $ninoApellidos,
                        ]);

                        if ($dup->fetchColumn()) {
                            $error = 'Ya existe una inscripción idéntica para este niño/a en esa edición.';
                        } else {
                            $opciones = [
                                'semanas' => $semanas,
                                'matinal' => $matinal,
                                'comedor' => $comedor,
                            ];

                            $stmt = $pdo->prepare("INSERT INTO inscripciones
                                (campamento, tutor_nombre, tutor_apellidos, tutor_dni, tutor_telefono, tutor_email,
                                 nino_nombre, nino_apellidos, nino_nacimiento, alergias, observaciones, autoriza_imagen,
                                 opciones, estado, padre_id, importe, edicion)
                                VALUES
                                (:campamento, :tutor_nombre, :tutor_apellidos, :tutor_dni, :tutor_telefono, :tutor_email,
                                 :nino_nombre, :nino_apellidos, :nino_nacimiento, :alergias, :observaciones, :autoriza_imagen,
                                 :opciones, :estado, NULL, :importe, :edicion)");

                            $stmt->execute([
                                ':campamento'      => $camp,
                                ':tutor_nombre'    => $tutorNombre,
                                ':tutor_apellidos' => $tutorApellidos,
                                ':tutor_dni'       => $tutorDNI,
                                ':tutor_telefono'  => $tutorTelefono,
                                ':tutor_email'     => $tutorEmail,
                                ':nino_nombre'     => $ninoNombre,
                                ':nino_apellidos'  => $ninoApellidos,
                                ':nino_nacimiento' => $ninoNacimiento,
                                ':alergias'        => $alergias !== '' ? $alergias : 'Ninguna',
                                ':observaciones'   => $observaciones !== '' ? $observaciones : null,
                                ':autoriza_imagen' => $autorizaImagen,
                                ':opciones'        => json_encode($opciones, JSON_UNESCAPED_UNICODE),
                                ':estado'          => $estado,
                                ':importe'         => $importe,
                                ':edicion'         => $edicion,
                            ]);

                            if (!empty($_POST['enviar_correo']) && in_array($estado, ['pendiente', 'pagada'], true)) {
                                (new RegistrationController())->sendPaymentEmail($tutorEmail, $tutorNombre, $ninoNombre, $camp, $importe);
                            }

                            $_SESSION['msg'] = 'Inscripción creada: ' . $ninoNombre . ' ' . $ninoApellidos . ' · ' . $camp . ' ' . $edicion . '.';
                            header('Location: admin.php?camp=' . urlencode($camp) . '&ed=' . $edicion);
                            exit;
                        }
                    } catch (PDOException $e) {
                        error_log('AdminController (nuevo): ' . $e->getMessage());
                        $error = 'No se pudo guardar la inscripción. Inténtalo de nuevo.';
                    }
                }
            }
        }

        require __DIR__ . '/../Views/admin/nuevo.php';
    }
}
