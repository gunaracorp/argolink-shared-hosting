<?php
// ============================================================
// ARGOLINK — FAQ (51 tanya-jawab, 10 kategori)
// ============================================================
require_once __DIR__ . '/includes/helpers.php';
$faqCats = data_load('faq_categories') ?? [];

$pageTitle = 'FAQ — 51 Tanya-Jawab Perizinan, Pajak & Legalitas | ' . SITE_NAME;
$pageDesc  = 'Jawaban lengkap seputar pendirian PT/CV, NIB OSS, sertifikasi halal & BPOM, pajak UMKM, PMA, izin usaha, dan cara pemesanan di Argolink.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/faq';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container" style="max-width:860px">
    <span class="eyebrow">Pusat Bantuan</span>
    <h1>Pertanyaan yang Sering Diajukan</h1>
    <p class="text-muted" style="margin:12px 0 30px">
      10 kategori, 51 jawaban dari praktik nyata pendampingan 1.247+ klien.
      Tidak menemukan jawaban? <a href="<?= e(wa_link('Halo Argolink, saya mau bertanya.')) ?>">Tanya langsung via WhatsApp</a> — gratis.
    </p>

    <?php foreach ($faqCats as $cat): ?>
    <div class="faq-cat">
      <h2><?= e(($cat['emoji'] ?? '') . ' ' . $cat['label']) ?></h2>
      <p class="text-muted" style="margin:6px 0 18px;font-size:.93rem"><?= e($cat['desc'] ?? '') ?></p>
      <?php foreach ($cat['items'] as $item): ?>
      <details class="faq-item">
        <summary><?= e($item['q']) ?></summary>
        <div class="ans"><?= e($item['a']) ?></div>
      </details>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
