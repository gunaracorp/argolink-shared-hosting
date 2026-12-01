<?php
// ============================================================
// ARGOLINK — TENTANG KAMI
// ============================================================
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Tentang Argolink — ' . LEGAL_ENTITY . ' | Konsultan Perizinan';
$pageDesc  = 'Argolink dikelola PT AROFAH GLOBAL SISTEM LINK (NIB ' . LEGAL_NIB . '), konsultan perizinan & legalitas bisnis berbasis Kota Tasikmalaya melayani 38 provinsi Indonesia.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/tentang-kami';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container" style="max-width:860px">
    <span class="eyebrow">Tentang Kami</span>
    <h1>Legalitas Usaha Harusnya Terasa <span style="color:var(--primary)">Tenang</span></h1>

    <p class="text-muted" style="margin:16px 0"><?= e(SITE_NAME) ?> adalah merek layanan konsultan perizinan, legalitas, pajak, dan kepatuhan bisnis yang dikelola oleh <strong><?= e(LEGAL_ENTITY) ?></strong> — badan usaha resmi terdaftar di OSS dengan NIB <?= e(LEGAL_NIB) ?> (<?= e(LEGAL_KBLI) ?>), diterbitkan <?= e(LEGAL_ISSUED_BY) ?>.</p>
    <p class="text-muted" style="margin:16px 0">Kami percaya urusan legal bukan sekadar mengurus formulir: setiap izin adalah fondasi bisnis untuk membuka rekening, menandatangani kontrak, mengikuti tender, dan mendapat kepercayaan pasar. Karena itu setiap klien kami dampingi dari pemilihan KBLI yang paling aman, penyusunan dokumen, sampai dokumen resmi terbit — dengan update progres tiap tahap lewat WhatsApp.</p>
    <p class="text-muted" style="margin:16px 0">Sejak <?= date('Y') - 1 ?> kami mendampingi <strong><?= e(TRUST_CLIENTS) ?>+ klien</strong> dan menyelesaikan <strong><?= e(TRUST_PERMITS) ?>+ pengurusan izin</strong> di <strong><?= e(TRUST_PROVINCES) ?> provinsi, <?= e(TRUST_CITIES) ?> kab/kota</strong> — dari UMKM kuliner sampai travel haji &amp; umrah, kontraktor, klinik, dan perusahaan digital.</p>

    <h2 style="margin-top:36px">Nilai Kerja Kami</h2>
    <div class="cards cards-3" style="margin-top:20px">
      <div class="card"><div class="icon">🛡️</div><h3>Garansi Tertulis</h3><p>Gagal terbit karena kelalaian tim kami = uang kembali 100%. Tidak ada klausul tersembunyi.</p></div>
      <div class="card"><div class="icon">💬</div><h3>Respons Cepat</h3><p>Balasan WhatsApp maksimal 15 menit pada jam kerja. Anda selalu tahu posisi dokumen Anda.</p></div>
      <div class="card"><div class="icon">🧾</div><h3>Harga Transparan</h3><p>Harga jasa jelas di depan; biaya resmi negara/notaris selalu ditagih terpisah sesuai zona wilayah.</p></div>
    </div>

    <h2 style="margin-top:40px">Legalitas &amp; Kemitraan</h2>
    <div class="table-wrap" style="margin-top:18px">
      <table>
        <tbody>
          <tr><th style="width:38%">Badan hukum pengelola</th><td><?= e(LEGAL_ENTITY) ?></td></tr>
          <tr><th>NIB OSS</th><td><?= e(LEGAL_NIB) ?></td></tr>
          <tr><th>Sertifikat Standar</th><td><?= e(LEGAL_SS) ?></td></tr>
          <tr><th>KBLI</th><td><?= e(LEGAL_KBLI) ?></td></tr>
          <tr><th>Diterbitkan</th><td><?= e(LEGAL_ISSUED_BY) ?></td></tr>
          <tr><th>Support system</th><td><?= e(SUPPORT_SYSTEM) ?></td></tr>
          <tr><th>Alamat kantor</th><td><?= e(ADDRESS) ?></td></tr>
          <tr><th>Jam operasional</th><td><?= e(HOURS) ?></td></tr>
        </tbody>
      </table>
    </div>

    <div class="cta-actions" style="margin-top:36px;justify-content:center">
      <a class="btn btn-primary" href="<?= e(BASE_URL_PATH) ?>/kontak">Hubungi Kami</a>
      <a class="btn btn-outline" href="<?= e(BASE_URL_PATH) ?>/layanan">Lihat Katalog Layanan</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
