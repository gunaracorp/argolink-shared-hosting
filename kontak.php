<?php
// ============================================================
// ARGOLINK — KONTAK
// ============================================================
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Kontak Argolink — WhatsApp, Telepon & Email Resmi';
$pageDesc  = 'Hubungi Argolink: WhatsApp +' . WA_NUMBER . ' (respons ≤15 menit), telepon ' . PHONE_DISPLAY . ', email ' . CONTACT_EMAIL . '. Kantor Kota Tasikmalaya, jam kerja ' . HOURS . '.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/kontak';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container detail-grid">
    <div>
      <span class="eyebrow">Kontak</span>
      <h1>Bicarakan Kebutuhan Legalitas Anda</h1>
      <p class="text-muted" style="margin:14px 0;max-width:64ch">
        Jalur tercepat: <strong>WhatsApp</strong>. Sertakan nama usaha &amp; kebutuhan singkat — tim kami membalas maksimal
        15 menit pada jam kerja. Untuk pertanyaan umum, silakan lihat <a href="<?= e(BASE_URL_PATH) ?>/faq">FAQ</a> dulu.
      </p>
      <div class="cards cards-2" style="grid-template-columns:1fr 1fr;margin-top:24px">
        <div class="card">
          <div class="icon">💬</div>
          <h3>WhatsApp (Tercepat)</h3>
          <p>+<?= e(WA_NUMBER) ?><br><?= e(HOURS) ?></p>
          <a class="btn btn-primary btn-sm" style="margin-top:12px" href="<?= e(wa_link('Halo Argolink!')) ?>">Chat Sekarang</a>
        </div>
        <div class="card">
          <div class="icon">📞</div>
          <h3>Telepon &amp; Email</h3>
          <p><?= e(PHONE_DISPLAY) ?><br><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></p>
          <a class="btn btn-outline btn-sm" style="margin-top:12px" href="mailto:<?= e(CONTACT_EMAIL) ?>">Kirim Email</a>
        </div>
        <div class="card" style="grid-column:1/-1">
          <div class="icon">🏢</div>
          <h3>Kantor</h3>
          <p><?= e(ADDRESS) ?><br><?= e(HOURS) ?></p>
          <p class="text-muted" style="font-size:.85rem;margin-top:8px">Kunjungan kantor dengan perjanjian terlebih dahulu — konsultasi awal selalu gratis.</p>
        </div>
      </div>
    </div>
    <aside class="detail-side">
      <div class="card">
        <h3>Form Cepat</h3>
        <p class="text-muted" style="font-size:.88rem;margin-bottom:14px">Isi form — pesanan &amp; pertanyaan langsung diteruskan ke WhatsApp resmi kami.</p>
        <a class="btn btn-gold btn-block" href="<?= e(BASE_URL_PATH) ?>/pesan">Buka Form Pemesanan</a>
        <hr class="soft">
        <p class="text-muted" style="font-size:.85rem">Awas penipuan: kami <strong>tidak pernah</strong> meminta transfer ke rekening pribadi. Semua pembayaran hanya ke rekening resmi <?= e(LEGAL_ENTITY) ?> yang tertera pada invoice.</p>
      </div>
    </aside>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
