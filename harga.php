<?php
// ============================================================
// ARGOLINK — PAKET & HARGA (semua paket checkout)
// ============================================================
require_once __DIR__ . '/includes/helpers.php';

$packages = data_load('packages') ?? [];
$labels   = data_load('paket_label') ?? [];

$groups = [];
foreach ($packages as $p) $groups[$p['category']][] = $p;

$pageTitle = 'Paket & Harga Layanan — Transparan, Bergaransi | ' . SITE_NAME;
$pageDesc  = 'Semua paket jasa Argolink: KepatuhanPRO bulanan/tahunan, pendirian badan usaha, NIB & OSS, sertifikasi halal/BPOM, IATA GoLite, PPIU, PIHK. Harga jasa konsultan, biaya negara terpisah.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/harga';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container">
    <span class="eyebrow">Paket &amp; Harga</span>
    <h1>Harga Jelas, Garansi Tertulis</h1>
    <p class="text-muted" style="max-width:72ch;margin:12px 0 8px">
      Semua angka di bawah adalah <strong>harga jasa konsultan Argolink</strong> yang sudah termasuk pendampingan penuh.
      <?= e(PRICE_POLICY) ?> Order lama tidak terpengaruh perubahan harga.
    </p>
    <div class="chip-row">
      <span class="chip">✓ Garansi 100% uang kembali</span>
      <span class="chip">✓ Pembayaran via transfer / QRIS / gateway resmi</span>
      <span class="chip">✓ Invoice resmi PT AROFAH GLOBAL SISTEM LINK</span>
    </div>

    <?php foreach ($groups as $cat => $list): ?>
    <div style="margin-top:44px">
      <h2><?= e($labels[$cat] ?? ucfirst($cat)) ?></h2>
      <div class="cards cards-3" style="margin-top:20px">
        <?php foreach ($list as $p): ?>
        <article class="card price-card">
          <?php if (!empty($p['popular'])): ?><span class="badge pop">Paling Dipilih</span><?php endif; ?>
          <h3><?= e($p['name']) ?></h3>
          <p class="text-muted" style="font-size:.9rem"><?= e($p['tagline']) ?></p>
          <div style="margin:14px 0 4px">
            <span class="big"><?= fmt_rp($p['price']) ?></span>
            <?php if (!empty($p['strike'])): ?><span class="strike"><?= fmt_rp($p['strike']) ?></span><?php endif; ?>
          </div>
          <p class="text-muted" style="font-size:.82rem"><?= e($p['duration']) ?></p>
          <ul>
            <?php foreach ($p['features'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
          </ul>
          <a class="btn <?= !empty($p['popular']) ? 'btn-primary' : 'btn-outline' ?>" href="<?= e(pesan_url($p['id'])) ?>">Pesan Sekarang</a>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="alert ok" style="margin-top:44px">
      <strong>Cara pesan:</strong> pilih paket → isi form pesanan → tim kami menghubungi WhatsApp maks. 15 menit (jam kerja)
      untuk invoice &amp; konfirmasi dokumen. Tidak ada biaya tersembunyi.
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
