<?php
// ============================================================
// ARGOLINK — GARANSI LAYANAN
// ============================================================
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Garansi 100% Uang Kembali | ' . SITE_NAME;
$pageDesc  = 'Kebijakan garansi Argolink: gagal terbit karena kelalaian tim = refund 100% jasa. Ketentuan, batasan, dan cara mengajukan refund.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/garansi';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container" style="max-width:840px">
    <span class="eyebrow">Jaminan Layanan</span>
    <h1>Garansi Terbit atau <span style="color:var(--gold)">Uang Kembali 100%</span></h1>
    <p class="text-muted" style="margin:16px 0">Kami hanya mengambil pekerjaan yang benar-benar kami kuasai jalurnya. Karena itu kami berani menulis garansi ini di halaman publik — bukan di balik kontrak.</p>

    <h2 style="margin-top:34px">1. Yang Dijamin</h2>
    <ul class="check-list">
      <li><strong>Garansi terbit:</strong> dokumen izin/sertifikasi yang kami urus terbit sesuai otoritas yang dijanjikan, atau jasa kembali 100%.</li>
      <li><strong>Garansi waktu:</strong> estimasi proses yang kami sampaikan diawasi; keterlambatan dari jalur instansi diinformasikan dengan bukti.</li>
      <li><strong>Garansi harga:</strong> harga jasa yang Anda setujui saat pesan tidak berubah di tengah jalan.</li>
      <li><strong>Garansi dokumen resmi:</strong> semua dokumen diterbitkan oleh instansi resmi dan dapat diverifikasi ke asalnya.</li>
    </ul>

    <h2 style="margin-top:34px">2. Yang Di Luar Garansi</h2>
    <ul class="check-list" style="list-style:none">
      <li>⚠️ Penolakan akibat data/dokumen palsu atau tidak akurat dari klien.</li>
      <li>⚠️ Perubahan regulasi/cetak biru instansi yang terjadi setelah pengajuan (kami bantu remap jalur dengan biaya jasa baru yang disepakati).</li>
      <li>⚠️ Kegagalan verifikasi fisik lokasi akibat kondisi nyata di lapangan di luar dokumen yang kami siapkan.</li>
      <li>⚠️ Biaya resmi negara/notaris yang sudah dibayar ke instansi pihak ketiga (di-refund hanya bila instansi mengembalikannya).</li>
    </ul>

    <h2 style="margin-top:34px">3. Cara Mengajukan Refund</h2>
    <ol class="process-list">
      <li><b>Notifikasi</b><span>Sampaikan via WhatsApp/email maks. 30 hari sejak kegagalan diketahui.</span></li>
      <li><b>Verifikasi</b><span>Tim internal mengaji dalam 7 hari kerja bersama bukti pengajuan.</span></li>
      <li><b>Keputusan</b><span>Refund disetujui → dana kembali ke rekening asal dalam maks. 14 hari kerja, di luar hari libur nasional.</span></li>
    </ol>

    <div class="alert ok"><strong>Prinsip kami:</strong> uang Anda bukan komisi penyesalan. Bila jalur pengurusan terbukti mustahil sejak awal, kami sampaikan sebelum Anda membayar.</div>

    <div class="cta-actions" style="margin-top:26px;justify-content:center">
      <a class="btn btn-primary" href="<?= e(wa_link('Halo Argolink, saya ingin tanya skema garansi layanan.')) ?>">Tanya Detail Garansi</a>
      <a class="btn btn-outline" href="<?= e(BASE_URL_PATH) ?>/syarat-ketentuan">Syarat &amp; Ketentuan</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
