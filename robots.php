<?php
// robots.php - robots.txt dinámico con el dominio de APP_URL.
require __DIR__ . '/app/config/config.php';

header('Content-Type: text/plain; charset=utf-8');
$base = cuna_url();

echo "User-agent: *\n";
echo "Allow: /\n";
foreach ([
    '/admin.php',
    '/admin_2fa.php',
    '/login.php',
    '/cuenta.php',
    '/mis-inscripciones.php',
    '/exportar.php',
    '/inscribir.php',
    '/app/',
    '/data/',
    '/scripts/',
    '/resources/',
] as $path) {
    echo "Disallow: {$path}\n";
}
echo "Sitemap: {$base}/sitemap.xml\n";
