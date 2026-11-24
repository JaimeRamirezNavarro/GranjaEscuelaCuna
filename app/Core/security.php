<?php
// app/security.php - Protección CSRF. Requiere una sesión iniciada.

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES) . '">';
}

function verify_csrf(?string $token = null): bool
{
    $token ??= $_POST['csrf_token'] ?? '';
    return is_string($token) && $token !== ''
        && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

// IP del cliente teniendo en cuenta posibles proxies.
function client_ip(): string
{
    foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}
