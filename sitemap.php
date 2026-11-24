<?php
// sitemap.php - Sitemap XML de las páginas públicas.
require __DIR__ . '/app/config/config.php';

header('Content-Type: application/xml; charset=utf-8');
$base = cuna_url();
$today = date('Y-m-d');
$pages = [
    ''            => '1.0',
    'verano.php'  => '0.9',
    'navidad.php' => '0.8',
    'easter.php'  => '0.8',
    'legal.php'   => '0.3',
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $path => $priority) {
    $loc = $base . '/' . ltrim($path, '/');
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>{$today}</lastmod>\n";
    echo "    <changefreq>monthly</changefreq>\n";
    echo "    <priority>{$priority}</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>' . "\n";
