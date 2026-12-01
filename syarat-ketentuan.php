<?php
// ============================================================
// ARGOLINK — SYARAT & KETENTUAN
// ============================================================
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Syarat & Ketentuan Layanan | ' . SITE_NAME;
$pageDesc  = 'Ketentuan penggunaan layanan konsultan perizinan Argolink: ruang lingkup jasa, pembayaran, kewajiban klien, batasan tanggung jawab.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/syarat-ketentuan';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container" style="max-width:820px">
    <span class="eyebrow">Legal</span>
    <h1>Syarat &amp; Ketentuan</h1>
    <p class="text-muted">Dengan menggunakan layanan <?= e(SITE_NAME) ?> Anda menyetujui ketentuan berikut, dikelola oleh <?= e(LEGAL_ENTITY) ?>.</p>

    <h2 style="margin-top:30px">1. Ruang Lingkup Jasa</h2>
    <p class="text-muted">Argolink menyediakan <strong>jasa konsultan</strong> pengurusan perizinan, legalitas, sertifikasi, pajak, dan kepatuhan. Harga yang Anda bayar adalah harga jasa; <strong>biaya resmi negara, notaris, lembaga, atau pihak ketiga ditagih terpisah</strong> sesuai tarif resmi dan zona wilayah, dengan bukti pembayaran yang transparan.</p>

    <h2 style="margin-top:26px">2. Pemesanan &amp; Pembayaran</h2>
    <p class="text-muted">Pesanan sah setelah Anda menerima invoice resmi bernomor dan melakukan pembayaran. Invoice memuat rincian jasa, estimasi waktu, dan daftar dokumen yang harus disiapkan. Pekerjaan dimulai setelah dokumen awal lengkap diterima.</p>

    <h2 style="margin-top:26px">3. Kewajiban Klien</h2>
    <p class="text-muted">Anda menjamin keabsahan data &amp; dokumen yang diberikan, serta kejujuran informasi usaha. Penolakan instansi akibat dokumen/informasi palsu berada di luar garansi dan tidak memicu refund jasa.</p>

    <h2 style="margin-top:26px">4. Estimasi Waktu</h2>
    <p class="text-muted">Estimasi bersifat wajar berdasarkan praktik terkini dan dapat berubah akibat antrian/politik instansi, libur nasional, atau permintaan revisi dari klien. Kami selalu memberi pembaruan status terkini.</p>

    <h2 style="margin-top:26px">5. Pembatalan &amp; Refund</h2>
    <p class="text-muted">Pembatalan sebelum pekerjaan dimulai: jasa refund 100%. Pembatalan setelah pengajuan ke instansi: jasa terpakai dihitung proporsional, sisanya dikembalikan. Skema garansi mengikuti <a href="<?= e(BASE_URL_PATH) ?>/garansi">halaman Garansi</a>.</p>

    <h2 style="margin-top:26px">6. Batasan Tanggung Jawab</h2>
    <p class="text-muted">Argolink tidak bertanggung jawab atas kerugian tidak langsung (kehilangan keuntungan/kesempatan) akibat keputusan instansi. Total tanggung jawab kami dibatasi maksimal sebesar nilai jasa yang dibayarkan.</p>

    <h2 style="margin-top:26px">7. Hukum yang Berlaku</h2>
    <p class="text-muted">Ketentuan ini tunduk pada hukum Republik Indonesia. Sengketa diselesaikan musyawarah, jika tidak tercapai maka melalui Pengadilan Negeri Tasikmalaya.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
