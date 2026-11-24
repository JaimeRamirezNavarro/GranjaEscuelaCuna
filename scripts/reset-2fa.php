<?php
// scripts/reset-2fa.php - Desactiva el 2FA de un administrador (recuperación).
// Uso: php scripts/reset-2fa.php [usuario]
require __DIR__ . '/../app/Models/Database.php';

$usuario = $argv[1] ?? 'admin';
$stmt = $pdo->prepare("UPDATE usuarios SET totp_secret = NULL WHERE usuario = :u");
$stmt->execute([':u' => $usuario]);

if ($stmt->rowCount() > 0) {
    echo "2FA desactivado para '{$usuario}'. En el próximo acceso se pedirá configurarlo de nuevo.\n";
} else {
    echo "No se encontró el usuario '{$usuario}'.\n";
    exit(1);
}
