<?php
// app/Models/Usuario.php - Consultas de administradores.
class Usuario
{
    public static function findByUsername(PDO $pdo, string $username): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :u");
        $stmt->execute([':u' => $username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function setTotpSecret(PDO $pdo, int $id, ?string $secret): void
    {
        $stmt = $pdo->prepare("UPDATE usuarios SET totp_secret = :s WHERE id = :id");
        $stmt->execute([':s' => $secret, ':id' => $id]);
    }
}
