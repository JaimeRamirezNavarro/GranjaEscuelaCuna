<?php
// app/Models/Inscripcion.php - Consultas de inscripciones.
class Inscripcion
{
    public static function forPadre(PDO $pdo, array $padre): array
    {
        $stmt = $pdo->prepare("SELECT * FROM inscripciones
            WHERE padre_id = :pid OR tutor_email = :email
            ORDER BY fecha_registro DESC");
        $stmt->execute([
            ':pid'   => $padre['id'],
            ':email' => $padre['email'],
        ]);
        return $stmt->fetchAll();
    }
}
