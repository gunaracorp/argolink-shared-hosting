<?php
/* ARGOLINK — robots.txt dinamis (Sitemap memakai SITE_URL dari config) */
require_once __DIR__ . '/includes/config.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /api/\n";
echo "Disallow: /database/\n";
echo "Disallow: /includes/\n";
echo "Disallow: /data/\n";
echo "\n";
echo "Sitemap: " . SITE_URL . "/sitemap.xml\n";
