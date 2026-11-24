<?php
// scripts/migrate.php - Aplica migraciones pendientes y muestra la versión.
require __DIR__ . '/../app/Models/Database.php';

$version = isset($marker) && is_file($marker) ? trim((string) file_get_contents($marker)) : '?';
echo "Migraciones aplicadas. Versión de esquema: {$version}\n";
