<?php
/**
 * Dynamic Sitemap
 */
header('Content-Type: application/xml; charset=UTF-8');
require_once __DIR__ . '/../includes/functions.php';

$pages = [
    '', // home
    'about-us',
    'services',
    'products',
    'manufacturing',
    'quality-control',
    'projects',
    'careers',
    'contact-us',
    'blog',
];

$lastmod = date('c');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($pages as $p) {
    $loc = rtrim(BASE_URL, '/') . '/' . ltrim($p, '/');
    $loc = rtrim($loc, '/');
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>$lastmod</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.8</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
exit;
