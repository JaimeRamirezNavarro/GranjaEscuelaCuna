<?php
// app/Core/session.php - Arranque de sesión endurecido.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');

    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => cuna_is_https(),
    ]);
    session_start();
}

// Exige sesión de admin y caduca por inactividad (30 min por defecto).
function admin_require_login(int $timeout = 1800): void
{
    if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
        header('Location: login.php');
        exit;
    }

    $last = (int) ($_SESSION['admin_last_activity'] ?? 0);
    if ($last > 0 && (time() - $last) > $timeout) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php?error=timeout');
        exit;
    }

    $_SESSION['admin_last_activity'] = time();
}
