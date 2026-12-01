<?php
// ============================================================
// ARGOLINK — HEADER GLOBAL
// Variabel opsional: $pageTitle, $pageDesc, $pageCanonical, $pageJsonld
// ============================================================
require_once __DIR__ . '/helpers.php';
$pageTitle = $pageTitle ?? SITE_NAME . ' — ' . TAGLINE;
$pageDesc  = $pageDesc  ?? 'Jasa pendirian PT, CV, NIB OSS, izin usaha, sertifikasi halal & BPOM, virtual office, dan kepatuhan bulanan. Proses online, bergaransi, dilayani konsultan senior.';
$canonical = $pageCanonical ?? (SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="robots" content="index, follow">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:image" content="<?= e(SITE_URL . BASE_URL_PATH) ?>/assets/img/og-argolink.png">
<meta name="theme-color" content="#0f715b">
<link rel="icon" href="<?= e(BASE_URL_PATH) ?>/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(BASE_URL_PATH) ?>/assets/css/style.css">
<?= $pageJsonld ?? '' ?>
</head>
<body>
<a class="skip-link" href="#main">Langsung ke konten</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(BASE_URL_PATH) ?>/">
      <img src="<?= e(BASE_URL_PATH) ?>/assets/img/logo-icon.png" alt="Logo Argolink" width="40" height="40" onerror="this.style.display='none'">
      <span class="brand-name">Argo<strong>link</strong></span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="site-nav" id="siteNav" aria-label="Navigasi utama">
      <a href="<?= e(BASE_URL_PATH) ?>/">Beranda</a>
      <a href="<?= e(BASE_URL_PATH) ?>/layanan">Katalog Layanan</a>
      <a href="<?= e(BASE_URL_PATH) ?>/harga">Paket &amp; Harga</a>
      <a href="<?= e(BASE_URL_PATH) ?>/virtual-office">Virtual Office</a>
      <a href="<?= e(BASE_URL_PATH) ?>/faq">FAQ</a>
      <a href="<?= e(BASE_URL_PATH) ?>/tentang-kami">Tentang</a>
      <a class="btn btn-gold btn-sm" href="<?= e(wa_link('Halo Argolink, saya mau konsultasi perizinan usaha.')) ?>">Konsultasi Gratis</a>
    </nav>
  </div>
</header>
<main id="main">
