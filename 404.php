<?php
// ============================================================
// ARGOLINK — HALAMAN 404
// ============================================================
http_response_code(404);
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = '404 — Halaman Tidak Ditemukan | ' . SITE_NAME;
$pageDesc  = 'Halaman yang Anda cari tidak ada. Jelajahi katalog 1.000 layanan perizinan Argolink atau tanya tim kami via WhatsApp.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/404';
require __DIR__ . '/includes/header.php';
?>
<section class="page-404">
  <div class="container">
    <span class="eyebrow">Error 404</span>
    <h1 style="font-size:clamp(2.4rem,7vw,4.4rem)">Dokumen Ini <span style="color:var(--gold)">Belum Terbit</span></h1>
    <p class="text-muted" style="max-width:52ch;margin:16px auto 30px">
      Halaman yang Anda tuju tidak ditemukan — mungkin dipindah atau URL-nya salah.
      Mari kembali ke jalur yang benar:
    </p>
    <div class="cta-actions" style="justify-content:center">
      <a class="btn btn-primary" href="<?= e(BASE_URL_PATH) ?>/">Beranda</a>
      <a class="btn btn-outline" href="<?= e(BASE_URL_PATH) ?>/layanan">Katalog 1.000 Layanan</a>
      <a class="btn btn-gold" href="<?= e(wa_link('Halo Argolink, saya mencari halaman yang tidak ada — bisa dibantu?')) ?>">Tanya via WhatsApp</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
