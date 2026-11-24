<?php
// app/Models/Usuario.php - Consultas de administradores.
class Usuario
{
    public static function findByUsername(PDO $pdo, string $username): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :u");
        $stmt->execute([':u' => $username]);
        $row = $stmt->fetch();
        return $row ? self::withTotp($row) : null;
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::withTotp($row) : null;
    }

    public static function setTotpSecret(PDO $pdo, int $id, ?string $secret): void
    {
        $stored = $secret === null ? null : Crypto::encrypt($secret);
        $stmt = $pdo->prepare("UPDATE usuarios SET totp_secret = :s WHERE id = :id");
        $stmt->execute([':s' => $stored, ':id' => $id]);
    }

    private static function withTotp(array $row): array
    {
        if (!empty($row['totp_secret'])) {
            $row['totp_secret'] = Crypto::decrypt($row['totp_secret']);
        }
        return $row;
    }
}
