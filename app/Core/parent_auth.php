<?php
// app/parent_auth.php - Autenticación de padres/tutores.
require_once __DIR__ . '/session.php';

function parent_current(): ?array
{
    return $_SESSION['padre'] ?? null;
}

function parent_login(array $padre): void
{
    session_regenerate_id(true);
    $_SESSION['padre'] = [
        'id'        => (int) $padre['id'],
        'email'     => $padre['email'],
        'nombre'    => $padre['nombre'] ?? '',
        'apellidos' => $padre['apellidos'] ?? '',
    ];
}

function parent_logout(): void
{
    unset($_SESSION['padre']);
}

function parent_find_by_email(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM padres WHERE email = :e");
    $stmt->execute([':e' => strtolower(trim($email))]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function parent_create(
    PDO $pdo,
    string $email,
    string $nombre,
    string $apellidos,
    ?string $password,
    string $provider = 'local',
    ?string $providerId = null
): int {
    $stmt = $pdo->prepare("INSERT INTO padres (email, nombre, apellidos, password, provider, provider_id)
        VALUES (:e, :n, :a, :p, :pr, :pid)");
    $stmt->execute([
        ':e'   => strtolower(trim($email)),
        ':n'   => $nombre,
        ':a'   => $apellidos,
        ':p'   => $password,
        ':pr'  => $provider,
        ':pid' => $providerId,
    ]);
    return (int) $pdo->lastInsertId();
}

// Devuelve un destino local seguro (evita redirecciones abiertas).
function parent_redirect_target(string $fallback = 'index.php'): string
{
    $r = $_GET['redirect'] ?? $_POST['redirect'] ?? '';
    if (!is_string($r) || $r === '') {
        return $fallback;
    }
    if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $r) || strpos($r, '//') === 0) {
        return $fallback;
    }
    return $r;
}
