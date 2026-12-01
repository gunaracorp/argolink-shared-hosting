<?php
// ============================================================
// ARGOLINK — VIRTUAL OFFICE
// ============================================================
require_once __DIR__ . '/includes/helpers.php';
$vo = data_load('virtual_office') ?? [];

$pageTitle = 'Virtual Office Jakarta SCBD & 48 Lokasi — Mulai ' . fmt_rp(975000) . '/bln | ' . SITE_NAME;
$pageDesc  = 'Alamat bisnis resmi untuk NIB, PKP, bank & marketplace di gedung korporat premium: SCBD, Sudirman, dll. Aktif 1-2 hari kerja, 100% proses daring, surat domisili resmi.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/virtual-office';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container">
    <span class="eyebrow">Virtual Office Premium</span>
    <h1>Alamat Bisnis Korporat dari <span style="color:var(--gold)"><?= fmt_rp(975000) ?>/bulan</span></h1>
    <p class="text-muted" style="max-width:70ch;margin:14px 0">
      Dapatkan alamat gedung korporat premium (SCBD, Sudirman, dan 48 lokasi lain di Indonesia) untuk kebutuhan
      NIB OSS, pengukuhan PKP, buka rekening bank, dan registrasi marketplace — tanpa menyewa kantor fisik.
      Aktif 1–2 hari kerja, 100% proses daring, surat keterangan domisili resmi.
    </p>
    <div class="chip-row">
      <span class="chip">✓ Layanan terdaftar &amp; terverifikasi</span>
      <span class="chip">✓ Untuk PT, CV, Perorangan &amp; PMA</span>
      <span class="chip">✓ Penerimaan surat + notifikasi</span>
    </div>

    <h2 style="margin-top:44px">Paket Virtual Office</h2>
    <div class="cards cards-3" style="margin-top:22px">
      <?php foreach ($vo as $v): ?>
      <article class="card price-card">
        <?php if (!empty($v['popular'])): ?><span class="badge pop">Paling Dipilih</span><?php endif; ?>
        <h3><?= e($v['name'] ?? $v['title'] ?? 'Paket') ?></h3>
        <p class="text-muted" style="font-size:.9rem"><?= e(excerpt($v['desc'] ?? $v['description'] ?? '', 150)) ?></p>
        <div style="margin:14px 0">
          <span class="big"><?= e($v['priceMonthly'] ?? (isset($v['priceNumeric']) ? fmt_rp($v['priceNumeric'] / 12) . '/bln' : '—')) ?></span>
          <span class="text-muted" style="font-size:.82rem"><?= e(' · ' . ($v['priceYearly'] ?? '')) ?><?= e($v['duration'] ? ' · ' . $v['duration'] : '') ?></span>
        </div>
        <ul>
          <?php foreach ((array)($v['features'] ?? []) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
        </ul>
        <a class="btn btn-primary" href="<?= e(pesan_url('', 'Virtual Office — ' . ($v['name'] ?? $v['title'] ?? ''))) ?>">Pesan Paket Ini</a>
      </article>
      <?php endforeach; ?>
    </div>

    <h2 style="margin-top:44px">Yang Termasuk di Semua Paket</h2>
    <div class="cards cards-3" style="margin-top:20px">
      <div class="card"><div class="icon">🏢</div><h3>Alamat Gedung Korporat</h3><p>Alamat premium terdaftar resmi — aman untuk OSS, PKP, dan verifikasi marketplace.</p></div>
      <div class="card"><div class="icon">✉️</div><h3>Penerimaan Surat</h3><p>Surat &amp; paket diterima resepsionis, Anda diberi notifikasi dan bisa ambil atau dimajukan.</p></div>
      <div class="card"><div class="icon">📄</div><h3>Surat Domisili</h3><p>Surat keterangan domisili usaha resmi untuk kebutuhan perizinan dan bank.</p></div>
    </div>

    <div class="cta-actions" style="margin-top:40px;justify-content:center">
      <a class="btn btn-gold" href="<?= e(wa_link('Halo Argolink, saya tertarik Virtual Office (mulai ' . fmt_rp(975000) . '/bulan). Lokasi apa saja yang tersedia?')) ?>">Tanya Lokasi via WhatsApp</a>
      <a class="btn btn-outline" href="<?= e(BASE_URL_PATH) ?>/pesan">Form Pemesanan</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
