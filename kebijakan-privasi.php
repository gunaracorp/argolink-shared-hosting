<?php
// ============================================================
// ARGOLINK — KEBIJAKAN PRIVASI
// ============================================================
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Kebijakan Privasi | ' . SITE_NAME;
$pageDesc  = 'Bagaimana Argolink mengumpulkan, memakai, dan melindungi data pribadi Anda sesuai UU PDP No. 27/2022.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/kebijakan-privasi';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container" style="max-width:820px">
    <span class="eyebrow">Legal</span>
    <h1>Kebijakan Privasi</h1>
    <p class="text-muted">Terakhir diperbarui: <?= e(date('d F Y')) ?> — berlaku untuk seluruh layanan yang dikelola <?= e(LEGAL_ENTITY) ?>.</p>

    <h2 style="margin-top:30px">1. Data yang Kami Kumpulkan</h2>
    <p class="text-muted">Hanya data yang Anda berikan saat berkonsultasi atau memesan: nama, nomor WhatsApp, email, nama &amp; bidang usaha, serta dokumen legalitas yang diperlukan proses pengurusan (KTP, NPWP, akta, dsb.). Form pemesanan di situs ini <strong>tidak menyimpan data di server hosting</strong> — isian langsung diteruskan ke WhatsApp resmi kami.</p>

    <h2 style="margin-top:26px">2. Penggunaan Data</h2>
    <p class="text-muted">Data dipakai terbatas untuk: (a) memproses pengurusan izin/layanan yang Anda pesan; (b) komunikasi progres &amp; pengiriman dokumen; (c) invoice dan pembukuan wajib; (d) — dengan persetujuan terpisah — informasi layanan relevan. Kami tidak menjual atau menyewakan data Anda ke pihak mana pun.</p>

    <h2 style="margin-top:26px">3. Berbagi ke Pihak Ketiga</h2>
    <p class="text-muted">Data dibagikan HANYA ke instansi resmi yang menjadi objek pengurusan (OSS/DPMPTSP, Kemenkumham, DJP, Kemenag, BPOM, LPPOM, dsb.) dan mitra operasional yang terikat kerahasiaan (notaris, laboratorium uji) sebatas kebutuhan proses.</p>

    <h2 style="margin-top:26px">4. Penyimpanan &amp; Keamanan</h2>
    <p class="text-muted">Dokumen disimpan di penyimpanan terkontrol dengan akses terbatas personel bertugas. Setelah jangka waktu kewajiban hukum berakhir (umumnya 10 tahun untuk dokumen perpajakan/perizinan), data dihancurkan secara aman.</p>

    <h2 style="margin-top:26px">5. Hak Anda</h2>
    <p class="text-muted">Sesuai UU PDP No. 27/2022, Anda berhak meminta akses, koreksi, dan penghapusan data, serta menarik persetujuan pemrosesan. Ajukan ke <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a> — kami respon maks. 14 hari kerja.</p>

    <h2 style="margin-top:26px">6. Kontak Perlindungan Data</h2>
    <p class="text-muted">Pengendali data: <?= e(LEGAL_ENTITY) ?> — <?= e(ADDRESS) ?> — <?= e(CONTACT_EMAIL) ?>.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
