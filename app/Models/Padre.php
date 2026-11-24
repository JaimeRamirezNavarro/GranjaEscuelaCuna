<?php
// app/Models/Padre.php - Consultas de cuentas de padres.
class Padre
{
    public static function findByEmail(PDO $pdo, string $email): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM padres WHERE email = :e");
        $stmt->execute([':e' => strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(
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
}
