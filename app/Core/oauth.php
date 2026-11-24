<?php
// app/Core/oauth.php - Utilidades OAuth 2.0 (Google).

function oauth_providers(): array
{
    return [
        'google' => [
            'label'         => 'Google',
            'client_id'     => getenv('GOOGLE_CLIENT_ID') ?: '',
            'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: '',
            'auth_url'      => 'https://accounts.google.com/o/oauth2/v2/auth',
            'token_url'     => 'https://oauth2.googleapis.com/token',
            'userinfo_url'  => 'https://openidconnect.googleapis.com/v1/userinfo',
            'scope'         => 'openid email profile',
        ],
    ];
}

function oauth_config(string $provider): ?array
{
    $all = oauth_providers();
    return $all[$provider] ?? null;
}

function oauth_is_configured(string $provider): bool
{
    $cfg = oauth_config($provider);
    return $cfg && $cfg['client_id'] !== '' && $cfg['client_secret'] !== '';
}

function oauth_base_url(): string
{
    return cuna_url();
}

function oauth_redirect_uri(string $provider): string
{
    // Google exige coincidencia exacta y no admite query string en la URI
    // registrada. El proveedor se guarda en sesión y se recupera en el callback.
    return oauth_base_url() . '/oauth_callback.php';
}

// Petición HTTP GET que devuelve JSON decodificado (o null).
function oauth_http_get(string $url, array $headers = []): ?array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => $headers,
        ]);
        $body = curl_exec($ch);
        curl_close($ch);
    } else {
        $ctx = stream_context_create([
            'http' => ['method' => 'GET', 'header' => implode("\r\n", $headers), 'timeout' => 15],
        ]);
        $body = @file_get_contents($url, false, $ctx);
    }
    if ($body === false || $body === null) {
        return null;
    }
    $json = json_decode($body, true);
    return is_array($json) ? $json : null;
}

// Petición HTTP POST de formulario que devuelve JSON decodificado (o null).
function oauth_http_post(string $url, array $data): ?array
{
    $payload = http_build_query($data);
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded', 'Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        curl_close($ch);
    } else {
        $ctx = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\nAccept: application/json",
                'content' => $payload,
                'timeout' => 15,
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
    }
    if ($body === false || $body === null) {
        return null;
    }
    $json = json_decode($body, true);
    return is_array($json) ? $json : null;
}
