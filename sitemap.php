<?php
// ============================================================
// ARGOLINK — SITEMAP XML (dinamis dari data)
// ============================================================
require_once __DIR__ . '/includes/helpers.php';
header('Content-Type: application/xml; charset=UTF-8');

$base = SITE_URL . BASE_URL_PATH;
$today = date('Y-m-d');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$static = ['', '/layanan', '/harga', '/virtual-office', '/faq', '/tentang-kami', '/kontak', '/garansi', '/kebijakan-privasi', '/syarat-ketentuan'];
foreach ($static as $p) {
    echo "  <url><loc>" . e($base . $p . ($p === '' ? '/' : '')) . "</loc><lastmod>$today</lastmod><changefreq>weekly</changefreq><priority>" . ($p === '' ? '1.0' : '0.8') . "</priority></url>\n";
}

$flagship = data_load('flagship') ?? [];
foreach ($flagship as $f) {
    echo "  <url><loc>" . e($base . '/layanan/' . $f['slug']) . "</loc><lastmod>$today</lastmod><changefreq>weekly</changefreq><priority>0.9</priority></url>\n";
}

foreach (catalog_all() as $item) {
    echo "  <url><loc>" . e($base . '/layanan/' . $item['slug']) . "</loc><lastmod>$today</lastmod><changefreq>monthly</changefreq><priority>0.6</priority></url>\n";
}
echo '</urlset>';
