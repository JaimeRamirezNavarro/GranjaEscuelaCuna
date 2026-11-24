<?php
// app/Controllers/AuthController.php - Autenticación (admin y padres).
class AuthController
{
    public function login(): void
    {
        if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
            header('Location: admin.php');
            exit;
        }

        global $pdo;
        $error = '';
        if (($_GET['error'] ?? '') === '2fa') {
            $error = 'Demasiados intentos de verificación. Vuelve a iniciar sesión.';
        } elseif (($_GET['error'] ?? '') === '2fa_expired') {
            $error = 'La verificación ha caducado. Vuelve a introducir tu contraseña.';
        } elseif (($_GET['error'] ?? '') === '2fa_key') {
            $error = 'No se pudo descifrar el 2FA. Revisa APP_KEY en .env o restablece el 2FA.';
        } elseif (($_GET['error'] ?? '') === 'timeout') {
            $error = 'La sesión ha caducado por inactividad. Vuelve a iniciar sesión.';
        }
        $ip = client_ip();
        $MAX_ATTEMPTS = 5;
        $WINDOW_SECONDS = 900;

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = :ip AND attempted_at > datetime('now', :window)");
        $stmt->execute([':ip' => $ip, ':window' => "-$WINDOW_SECONDS seconds"]);
        $locked = (int) $stmt->fetchColumn() >= $MAX_ATTEMPTS;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW);
            $password = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

            if (!verify_csrf()) {
                $error = 'La sesión ha caducado. Recarga la página e inténtalo de nuevo.';
            } elseif ($locked) {
                $error = 'Demasiados intentos fallidos. Espera unos minutos e inténtalo de nuevo.';
            } elseif ($usuario && $password) {
                $user = Usuario::findByUsername($pdo, $usuario);
                if ($user && password_verify($password, $user['password'])) {
                    $pdo->prepare("DELETE FROM login_attempts WHERE ip = :ip")->execute([':ip' => $ip]);

                    session_regenerate_id(true);
                    $_SESSION['admin_pending_id'] = (int) $user['id'];
                    $_SESSION['admin_pending_user'] = $user['usuario'];
                    $_SESSION['admin_pending_at'] = time();
                    $_SESSION['admin_2fa_attempts'] = 0;
                    if (empty($user['totp_secret'])) {
                        $_SESSION['admin_totp_setup_secret'] = Totp::generateSecret();
                    } else {
                        unset($_SESSION['admin_totp_setup_secret']);
                    }
                    header('Location: admin_2fa.php');
                    exit;
                }
                $pdo->prepare("INSERT INTO login_attempts (ip) VALUES (:ip)")->execute([':ip' => $ip]);
                $error = 'Usuario o contraseña incorrectos.';
            } else {
                $error = 'Por favor, rellena todos los campos.';
            }
        }

        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function twoFactor(): void
    {
        $pendingId = $_SESSION['admin_pending_id'] ?? null;
        if (!$pendingId) {
            header('Location: login.php');
            exit;
        }

        $pendingAt = (int) ($_SESSION['admin_pending_at'] ?? 0);
        if ($pendingAt === 0 || (time() - $pendingAt) > 600) {
            $this->clearPending();
            header('Location: login.php?error=2fa_expired');
            exit;
        }

        global $pdo;
        $user = Usuario::findById($pdo, (int) $pendingId);
        if (!$user) {
            $this->clearPending();
            header('Location: login.php');
            exit;
        }

        // Si el secreto está cifrado y no se pudo descifrar, no se permite
        // continuar (fail closed): hay que revisar APP_KEY o resetear el 2FA.
        if (!empty($user['totp_secret']) && str_starts_with($user['totp_secret'], 'enc:v1:')) {
            $this->clearPending();
            header('Location: login.php?error=2fa_key');
            exit;
        }

        $ip = client_ip();
        $MAX_2FA_ATTEMPTS = 5;
        $WINDOW_SECONDS = 900;
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM twofa_attempts
             WHERE usuario_id = :uid AND ip = :ip AND attempted_at > datetime('now', :window)"
        );
        $stmt->execute([
            ':uid' => (int) $user['id'],
            ':ip' => $ip,
            ':window' => "-$WINDOW_SECONDS seconds",
        ]);
        if ((int) $stmt->fetchColumn() >= $MAX_2FA_ATTEMPTS) {
            $this->clearPending();
            header('Location: login.php?error=2fa');
            exit;
        }

        $setup = empty($user['totp_secret']);
        $secret = $setup
            ? ($_SESSION['admin_totp_setup_secret'] ?? '')
            : $user['totp_secret'];
        if ($setup && $secret === '') {
            $secret = Totp::generateSecret();
            $_SESSION['admin_totp_setup_secret'] = $secret;
        }

        $error = '';
        $cryptoReady = Crypto::isReady();
        if ($setup && !$cryptoReady) {
            $error = 'Define APP_KEY (32 bytes) en .env antes de activar el 2FA.';
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) {
                $error = 'La sesión ha caducado. Inténtalo de nuevo.';
            } elseif ($setup && !$cryptoReady) {
                // No se permite guardar el secreto TOTP sin cifrar.
            } else {
                $_SESSION['admin_2fa_attempts'] = (int) ($_SESSION['admin_2fa_attempts'] ?? 0) + 1;
                if ($_SESSION['admin_2fa_attempts'] > 5) {
                    $this->clearPending();
                    header('Location: login.php?error=2fa');
                    exit;
                }

                $code = preg_replace('/\D/', '', $_POST['code'] ?? '');
                if (Totp::verify($secret, $code)) {
                    if ($setup) {
                        Usuario::setTotpSecret($pdo, (int) $user['id'], $secret);
                    }
                    $pdo->prepare("DELETE FROM twofa_attempts WHERE usuario_id = :uid AND ip = :ip")
                        ->execute([':uid' => (int) $user['id'], ':ip' => $ip]);
                    session_regenerate_id(true);
                    $_SESSION['admin_logged'] = true;
                    $_SESSION['admin_username'] = $user['usuario'];
                    $_SESSION['admin_last_activity'] = time();
                    $this->clearPending();
                    header('Location: admin.php');
                    exit;
                }

                $pdo->prepare("INSERT INTO twofa_attempts (usuario_id, ip) VALUES (:uid, :ip)")
                    ->execute([':uid' => (int) $user['id'], ':ip' => $ip]);
                $pdo->exec("DELETE FROM twofa_attempts WHERE attempted_at < datetime('now', '-1 day')");
                $error = 'Código incorrecto. Inténtalo de nuevo.';
            }
        }

        $qrUri = $setup ? Totp::provisioningUri($secret, $user['usuario'], 'Granja Escuela Cuna') : '';
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        require __DIR__ . '/../Views/auth/admin_2fa.php';
    }

    private function clearPending(): void
    {
        unset(
            $_SESSION['admin_pending_id'],
            $_SESSION['admin_pending_user'],
            $_SESSION['admin_pending_at'],
            $_SESSION['admin_totp_setup_secret'],
            $_SESSION['admin_2fa_attempts']
        );
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: index.php');
        exit;
    }

    public function logoutPadre(): void
    {
        parent_logout();
        header('Location: index.php');
        exit;
    }

    public function cuenta(): void
    {
        global $pdo;
        $error = '';
        $redirect = parent_redirect_target('index.php');
        $tab = (($_POST['action'] ?? $_GET['tab'] ?? '') === 'register') ? 'register' : 'login';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if (!verify_csrf()) {
                $error = 'La sesión ha caducado. Inténtalo de nuevo.';
            } elseif ($action === 'login') {
                $email = strtolower(trim($_POST['email'] ?? ''));
                $pass  = $_POST['password'] ?? '';
                $u = Padre::findByEmail($pdo, $email);
                if ($u && !empty($u['password']) && password_verify($pass, $u['password'])) {
                    parent_login($u);
                    header('Location: ' . $redirect);
                    exit;
                }
                $error = ($u && empty($u['password']))
                    ? 'Esta cuenta usa Google/Facebook. Entra con ese botón.'
                    : 'Email o contraseña incorrectos.';
            } elseif ($action === 'register') {
                $nombre    = trim($_POST['nombre'] ?? '');
                $apellidos = trim($_POST['apellidos'] ?? '');
                $email     = strtolower(trim($_POST['email'] ?? ''));
                $pass      = $_POST['password'] ?? '';

                if ($nombre === '' || $apellidos === '') {
                    $error = 'Indica tu nombre y apellidos.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'El email no es válido.';
                } elseif (strlen($pass) < 8) {
                    $error = 'La contraseña debe tener al menos 8 caracteres.';
                } elseif (Padre::findByEmail($pdo, $email)) {
                    $error = 'Ya existe una cuenta con ese email. Inicia sesión.';
                } else {
                    $id = Padre::create($pdo, $email, $nombre, $apellidos, password_hash($pass, PASSWORD_DEFAULT));
                    parent_login(['id' => $id, 'email' => $email, 'nombre' => $nombre, 'apellidos' => $apellidos]);
                    header('Location: ' . $redirect);
                    exit;
                }
            }
        }

        $oauthError = $_GET['error'] ?? '';
        if ($oauthError !== '') {
            $mensajes = [
                'oauth_config' => 'El acceso con ese proveedor todavía no está configurado.',
                'oauth_state'  => 'La sesión de acceso caducó. Inténtalo de nuevo.',
                'oauth_token'  => 'No se pudo completar el acceso con el proveedor.',
                'oauth_email'  => 'El proveedor no nos facilitó tu email.',
            ];
            $error = $mensajes[$oauthError] ?? 'No se pudo completar el acceso.';
        }

        $padre = parent_current();
        require __DIR__ . '/../Views/auth/cuenta.php';
    }

    public function misInscripciones(): void
    {
        $padre = parent_current();
        if (!$padre) {
            header('Location: cuenta.php?redirect=mis-inscripciones.php');
            exit;
        }
        global $pdo;
        $inscripciones = Inscripcion::forPadre($pdo, $padre);
        require __DIR__ . '/../Views/auth/mis-inscripciones.php';
    }

    public function oauthStart(): void
    {
        $provider = $_GET['provider'] ?? 'google';
        $cfg = oauth_config($provider);
        $redirect = parent_redirect_target('index.php');

        if (!$cfg || !oauth_is_configured($provider)) {
            header('Location: cuenta.php?error=oauth_config&redirect=' . urlencode($redirect));
            exit;
        }

        $state = bin2hex(random_bytes(16));
        $_SESSION['oauth_state'] = $state;
        $_SESSION['oauth_provider'] = $provider;
        $_SESSION['oauth_redirect'] = $redirect;

        $params = [
            'client_id'     => $cfg['client_id'],
            'redirect_uri'  => oauth_redirect_uri($provider),
            'response_type' => 'code',
            'scope'         => $cfg['scope'],
            'state'         => $state,
        ];
        if ($provider === 'google') {
            $params['access_type'] = 'online';
            $params['prompt'] = 'select_account';
        }

        header('Location: ' . $cfg['auth_url'] . '?' . http_build_query($params));
        exit;
    }

    public function oauthCallback(): void
    {
        global $pdo;
        $provider = $_GET['provider'] ?? ($_SESSION['oauth_provider'] ?? '');
        $state    = $_GET['state'] ?? '';
        $code     = $_GET['code'] ?? '';

        if ($code === '' || $state === ''
            || !hash_equals($_SESSION['oauth_state'] ?? '', $state)
            || $provider !== ($_SESSION['oauth_provider'] ?? '')) {
            header('Location: cuenta.php?error=oauth_state');
            exit;
        }
        unset($_SESSION['oauth_state'], $_SESSION['oauth_provider']);

        $cfg = oauth_config($provider);
        if (!$cfg || !oauth_is_configured($provider)) {
            header('Location: cuenta.php?error=oauth_config');
            exit;
        }

        $token = oauth_http_post($cfg['token_url'], [
            'client_id'     => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
            'redirect_uri'  => oauth_redirect_uri($provider),
            'grant_type'    => 'authorization_code',
            'code'          => $code,
        ]);
        if (!$token || empty($token['access_token'])) {
            header('Location: cuenta.php?error=oauth_token');
            exit;
        }

        if ($provider === 'google') {
            $info = oauth_http_get($cfg['userinfo_url'], ['Authorization: Bearer ' . $token['access_token']]);
        } else {
            $info = oauth_http_get($cfg['userinfo_url'] . '&access_token=' . urlencode($token['access_token']));
        }
        if (!$info || empty($info['email'])) {
            header('Location: cuenta.php?error=oauth_email');
            exit;
        }

        $email     = strtolower(trim($info['email']));
        $nombre    = $info['given_name'] ?? '';
        $apellidos = $info['family_name'] ?? '';
        if ($nombre === '' && !empty($info['name'])) {
            $partes    = preg_split('/\s+/', trim($info['name']), 2);
            $nombre    = $partes[0] ?? '';
            $apellidos = $apellidos !== '' ? $apellidos : ($partes[1] ?? '');
        }
        $providerId = (string) ($info['sub'] ?? $info['id'] ?? '');

        $padre = Padre::findByEmail($pdo, $email);
        if ($padre) {
            if ($padre['provider'] === 'local' || empty($padre['provider_id'])) {
                $pdo->prepare("UPDATE padres SET provider = :pr, provider_id = COALESCE(NULLIF(provider_id, ''), :pid),
                    nombre = COALESCE(NULLIF(nombre, ''), :n), apellidos = COALESCE(NULLIF(apellidos, ''), :a)
                    WHERE id = :id")
                    ->execute([
                        ':pr' => $provider,
                        ':pid' => $providerId,
                        ':n' => $nombre,
                        ':a' => $apellidos,
                        ':id' => $padre['id'],
                    ]);
            }
            parent_login($padre);
        } else {
            $id = Padre::create($pdo, $email, $nombre, $apellidos, null, $provider, $providerId);
            parent_login(['id' => $id, 'email' => $email, 'nombre' => $nombre, 'apellidos' => $apellidos]);
        }

        $target = $_SESSION['oauth_redirect'] ?? 'cuenta.php';
        unset($_SESSION['oauth_redirect']);
        header('Location: ' . $target);
        exit;
    }
}
