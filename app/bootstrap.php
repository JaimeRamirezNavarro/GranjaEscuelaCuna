<?php
// app/bootstrap.php - Arranque común de la aplicación (MVC).
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/Core/session.php';
require_once __DIR__ . '/Core/security.php';
require_once __DIR__ . '/Core/parent_auth.php';
require_once __DIR__ . '/Core/oauth.php';
require_once __DIR__ . '/Models/Database.php';

spl_autoload_register(function (string $class): void {
    foreach ([__DIR__ . '/Controllers/', __DIR__ . '/Models/', __DIR__ . '/Core/'] as $dir) {
        $file = $dir . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
