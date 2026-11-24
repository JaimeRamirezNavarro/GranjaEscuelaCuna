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

// IP del cliente. Solo se confía en cabeceras de proxy si TRUST_PROXY=1.
function client_ip(): string
{
    $trustProxy = filter_var(getenv('TRUST_PROXY') ?: '0', FILTER_VALIDATE_BOOLEAN);
    $keys = $trustProxy
        ? ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR']
        : ['REMOTE_ADDR'];

    foreach ($keys as $key) {
        if (empty($_SERVER[$key])) {
            continue;
        }
        $ip = trim(explode(',', $_SERVER[$key])[0]);
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }
    return '0.0.0.0';
}
