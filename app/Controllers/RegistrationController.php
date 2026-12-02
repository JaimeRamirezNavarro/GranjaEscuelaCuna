<?php
// app/Controllers/RegistrationController.php - Alta de inscripciones.
class RegistrationController
{
    public function store(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        if (!parent_current()) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Debes iniciar sesión para inscribirte.',
                'login' => true,
            ]);
            return;
        }

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            http_response_code(419);
            echo json_encode([
                'success' => false,
                'message' => 'La sesión ha caducado. Recarga la página e inténtalo de nuevo.',
            ]);
            return;
        }

        // Defensa en profundidad: el origen debe ser este mismo dominio.
        $source = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
        if ($source !== '') {
            $expectedHost = parse_url(cuna_url(), PHP_URL_HOST);
            $sourceHost = parse_url($source, PHP_URL_HOST);
            $normalize = static fn($host) => preg_replace('/^www\./i', '', strtolower((string) $host));
            if (!$sourceHost || !$expectedHost || $normalize($sourceHost) !== $normalize($expectedHost)) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Origen no permitido.']);
                return;
            }
        }

        global $pdo;
        $padre = parent_current();
        $importe = cuna_importe();

        // Honeypot anti-spam.
        if (!empty($_POST['website'])) {
            echo json_encode(['success' => true, 'message' => '¡Inscripción registrada con éxito!']);
            return;
        }

        // Límite de frecuencia por IP.
        $ip = client_ip();
        $window = 3600;
        $max_per_window = 10;
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripcion_throttle WHERE ip = :ip AND created_at > datetime('now', :window)");
        $stmt->execute([':ip' => $ip, ':window' => "-$window seconds"]);
        if ((int) $stmt->fetchColumn() >= $max_per_window) {
            echo json_encode(['success' => false, 'message' => 'Has enviado demasiadas solicitudes. Inténtalo más tarde.']);
            return;
        }

        // Campos.
        $campamento     = trim(filter_input(INPUT_POST, 'campamento', FILTER_UNSAFE_RAW) ?? '');
        $tutorNombre    = trim(filter_input(INPUT_POST, 'tutorNombre', FILTER_UNSAFE_RAW) ?? '');
        $tutorApellidos = trim(filter_input(INPUT_POST, 'tutorApellidos', FILTER_UNSAFE_RAW) ?? '');
        $tutorDNI       = strtoupper(trim(filter_input(INPUT_POST, 'tutorDNI', FILTER_UNSAFE_RAW) ?? ''));
        $tutorTelefono  = trim(filter_input(INPUT_POST, 'tutorTelefono', FILTER_UNSAFE_RAW) ?? '');
        $tutorEmail     = filter_input(INPUT_POST, 'tutorEmail', FILTER_VALIDATE_EMAIL);
        $ninoNombre     = trim(filter_input(INPUT_POST, 'ninoNombre', FILTER_UNSAFE_RAW) ?? '');
        $ninoApellidos  = trim(filter_input(INPUT_POST, 'ninoApellidos', FILTER_UNSAFE_RAW) ?? '');
        $ninoNacimiento = trim(filter_input(INPUT_POST, 'ninoNacimiento', FILTER_UNSAFE_RAW) ?? '');
        $alergias       = trim(filter_input(INPUT_POST, 'alergias', FILTER_UNSAFE_RAW) ?? '');
        $observaciones  = trim(filter_input(INPUT_POST, 'observaciones', FILTER_UNSAFE_RAW) ?? '');
        $autorizaImagen = !empty($_POST['autorizaImagen']) ? 1 : 0;

        // Validación en servidor.
        $errors = [];
        if (!in_array($campamento, ['Verano', 'Navidad', 'Easter'], true)) $errors[] = 'campamento';
        if ($tutorNombre === '' || mb_strlen($tutorNombre) > 100) $errors[] = 'tutorNombre';
        if ($tutorApellidos === '' || mb_strlen($tutorApellidos) > 150) $errors[] = 'tutorApellidos';
        if (!preg_match('/^[0-9]{8}[A-Za-z]$/', $tutorDNI)) $errors[] = 'tutorDNI';
        if (!preg_match('/^[+0-9][0-9\s\-]{6,20}$/', $tutorTelefono)) $errors[] = 'tutorTelefono';
        if (!$tutorEmail) $errors[] = 'tutorEmail';
        if ($ninoNombre === '' || mb_strlen($ninoNombre) > 100) $errors[] = 'ninoNombre';
        if ($ninoApellidos === '' || mb_strlen($ninoApellidos) > 150) $errors[] = 'ninoApellidos';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ninoNacimiento)) $errors[] = 'ninoNacimiento';
        if (mb_strlen($observaciones) > 1000) $errors[] = 'observaciones';

        if ($errors) {
            echo json_encode(['success' => false, 'message' => 'Algunos campos no son válidos. Revisa el formulario.', 'fields' => $errors]);
            return;
        }

        // Edición del campamento (p. ej. Verano 2027 aunque se apunte en 2026).
        $edicion = cuna_anio_campana($campamento);

        // Opciones dinámicas.
        $opciones_arr = [];
        $semanas = [];
        foreach ($_POST as $key => $value) {
            if ((strpos($key, 'sem') === 0 || strpos($key, 'eDia') === 0 || strpos($key, 'nSem') === 0 || strpos($key, 'nDia') === 0 || $key === 'eMes') && $value !== '') {
                $semanas[] = $value;
            }
        }
        if (!empty($semanas)) {
            $opciones_arr['semanas'] = $semanas;
        }
        $opciones_arr['matinal'] = isset($_POST['matinal']) && $_POST['matinal'] === 'Si' ? 'Sí' : 'No';
        $opciones_arr['comedor'] = isset($_POST['comedor']) && $_POST['comedor'] === 'Si' ? 'Sí' : 'No';
        $opciones_json = json_encode($opciones_arr, JSON_UNESCAPED_UNICODE);

        try {
            // Duplicados.
            $dup = $pdo->prepare("SELECT id FROM inscripciones
                WHERE campamento = :camp AND tutor_dni = :dni
                  AND nino_nombre = :nn AND nino_apellidos = :na");
            $dup->execute([
                ':camp' => $campamento,
                ':dni'  => $tutorDNI,
                ':nn'   => $ninoNombre,
                ':na'   => $ninoApellidos,
            ]);
            if ($dup->fetchColumn()) {
                echo json_encode(['success' => false, 'message' => 'Ya existe una inscripción idéntica para este niño/a.']);
                return;
            }

            $stmt = $pdo->prepare("INSERT INTO inscripciones
                (campamento, tutor_nombre, tutor_apellidos, tutor_dni, tutor_telefono, tutor_email,
                 nino_nombre, nino_apellidos, nino_nacimiento, alergias, observaciones, autoriza_imagen, opciones, estado, padre_id, importe, edicion)
                VALUES
                (:campamento, :tutor_nombre, :tutor_apellidos, :tutor_dni, :tutor_telefono, :tutor_email,
                 :nino_nombre, :nino_apellidos, :nino_nacimiento, :alergias, :observaciones, :autoriza_imagen, :opciones, 'pendiente', :padre_id, :importe, :edicion)");

            $stmt->execute([
                ':campamento'      => $campamento,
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
                ':opciones'        => $opciones_json,
                ':padre_id'        => $padre['id'],
                ':importe'         => $importe,
                ':edicion'         => $edicion,
            ]);

            $pdo->prepare("INSERT INTO inscripcion_throttle (ip) VALUES (:ip)")->execute([':ip' => $ip]);

            $this->sendPaymentEmail($tutorEmail, $tutorNombre, $ninoNombre, $campamento, $importe);

            echo json_encode([
                'success'  => true,
                'message'  => '¡Inscripción registrada! Te hemos enviado un correo con las instrucciones de pago.',
                'redirect' => 'mis-inscripciones.php',
            ]);
        } catch (PDOException $e) {
            error_log('RegistrationController: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'No se pudo guardar la inscripción. Inténtalo de nuevo más tarde.']);
        }
    }

    private function sendPaymentEmail(string $to, string $tutorNombre, string $ninoNombre, string $campamento, float $importe): void
    {
        if (getenv('GRANJA_DISABLE_MAIL')) {
            return;
        }
        $importeFmt = number_format($importe, 0, ',', '.') . ' €';
        $iban = cuna_iban();
        $titular = cuna_titular();
        $concepto = cuna_concepto($campamento, $ninoNombre);
        $from = filter_var(getenv('MAIL_FROM') ?: 'cuna@granjaescuela.com', FILTER_VALIDATE_EMAIL)
            ?: 'cuna@granjaescuela.com';
        $fromName = str_replace(["\r", "\n"], '', getenv('MAIL_FROM_NAME') ?: 'Granja Escuela Cuna');

        $subject = 'Inscripción recibida · pago pendiente de ' . $importeFmt . ' - Granja Escuela Cuna';
        $datosPago = $iban !== ''
            ? "  Importe: {$importeFmt}\n"
              . "  IBAN: {$iban}\n"
              . "  Titular: {$titular}\n"
              . "  Concepto: {$concepto}\n"
            : "  Importe: {$importeFmt}\n"
              . "  Concepto: {$concepto}\n"
              . "  (Te enviaremos el IBAN en breve; responde a este correo si lo necesitas ya).\n";
        $body = "Hola {$tutorNombre},\n\n"
              . "Hemos recibido la solicitud de inscripción de {$ninoNombre} para el campamento de {$campamento}.\n\n"
              . "Para confirmar la plaza, realiza una transferencia de {$importeFmt} con estos datos:\n\n"
              . $datosPago
              . "\nCuando recibamos el pago, actualizaremos el estado de tu inscripción. Puedes consultarlo en tu cuenta:\n"
              . cuna_url() . "/mis-inscripciones.php\n\n"
              . "Si ya has realizado el pago, puedes ignorar este mensaje.\n\n"
              . "Granja Escuela Cuna\n";

        $headers = "From: {$fromName} <{$from}>\r\n"
                 . "Reply-To: {$from}\r\n"
                 . "Content-Type: text/plain; charset=UTF-8\r\n";

        // Copia oculta para que la granja conserve constancia de lo enviado.
        $bcc = filter_var(trim((string) getenv('MAIL_BCC')), FILTER_VALIDATE_EMAIL);
        if ($bcc) {
            $headers .= "Bcc: {$bcc}\r\n";
        }

        if (!@mail($to, $subject, $body, $headers, '-f ' . $from)) {
            error_log('RegistrationController: mail() falló para ' . $to);
        }
    }
}
