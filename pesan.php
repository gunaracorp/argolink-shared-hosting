<?php
// ============================================================
// ARGOLINK — PESAN (checkout shared hosting → WhatsApp)
// Tanpa database & tanpa gateway: form divalidasi lalu diarahkan
// ke WhatsApp dengan ringkasan pesanan terisi otomatis.
// ============================================================
require_once __DIR__ . '/includes/helpers.php';

$paketId  = trim($_GET['paket'] ?? $_POST['paket'] ?? '');
$layananNm = trim($_GET['layanan'] ?? $_POST['layanan'] ?? '');
$pkg = $paketId ? find_package($paketId) : null;

$errors = [];
$nama = ''; $wa = ''; $email = ''; $usaha = ''; $catatan = '';
$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

if ($submitted) {
    $paketId   = trim($_POST['paket'] ?? '');
    $layananNm = trim($_POST['layanan_manual'] !== '' ? $_POST['layanan_manual'] : ($_POST['layanan'] ?? ''));
    $nama      = trim(strip_tags($_POST['nama'] ?? ''));
    $wa        = preg_replace('/[^0-9]/', '', $_POST['wa'] ?? '');
    $email     = trim(strip_tags($_POST['email'] ?? ''));
    $usaha     = trim(strip_tags($_POST['usaha'] ?? ''));
    $catatan   = trim(strip_tags($_POST['catatan'] ?? ''));
    $pkg = $paketId ? find_package($paketId) : null;

    if (mb_strlen($nama) < 2) $errors[] = 'Nama wajib diisi (min. 2 huruf).';
    if (strlen($wa) < 9 || strlen($wa) > 15) $errors[] = 'Nomor WhatsApp tidak valid (9–15 digit).';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email salah.';
    if (!$pkg && $layananNm === '') $errors[] = 'Pilih salah satu paket/layanan.';

    if (!$errors) {
        $item  = $pkg ? ($pkg['name'] . ' — ' . fmt_rp($pkg['price'])) : $layananNm;
        $lines = [
            'Halo Argolink, saya ingin memesan:',
            '',
            '• Paket/Layanan: ' . $item,
            '• Nama: ' . $nama,
            '• WhatsApp: ' . $wa,
        ];
        if ($email !== '') $lines[] = '• Email: ' . $email;
        if ($usaha !== '') $lines[] = '• Nama/ Bidang usaha: ' . $usaha;
        if ($catatan !== '') $lines[] = '• Catatan: ' . $catatan;
        $lines[] = '';
        $lines[] = 'Mohon info langkah berikutnya & invoice. Terima kasih.';
        $waUrl = wa_link(implode("\n", $lines));
        header('Location: ' . $waUrl);
        exit;
    }
}

$pageTitle = 'Pesan Paket & Layanan | ' . SITE_NAME;
$pageDesc  = 'Form pemesanan resmi Argolink. Isi data, klik kirim, Anda diarahkan ke WhatsApp tim kami dengan ringkasan pesanan otomatis.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/pesan';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container" style="max-width:820px">
    <span class="eyebrow">Form Pemesanan</span>
    <h1>Pesan Layanan Argolink</h1>
    <p class="text-muted" style="margin:12px 0 26px">
      Tidak ada pembayaran di form ini. Setelah kirim, WhatsApp Anda terbuka dengan ringkasan pesanan —
      tim kami membalas maksimal <strong>15 menit</strong> pada jam kerja (<?= e(HOURS) ?>).
    </p>

    <?php if ($errors): ?>
    <div class="alert err"><strong>Periksa kembali:</strong><br><?= e(implode('<br>', array_map('e', $errors))) ?></div>
    <?php endif; ?>

    <?php if ($pkg): ?>
    <div class="alert ok">
      <strong>Paket dipilih:</strong> <?= e($pkg['name']) ?> — <strong><?= fmt_rp($pkg['price']) ?></strong>
      <?= !empty($pkg['strike']) ? '<span style="text-decoration:line-through">' . e(fmt_rp($pkg['strike'])) . '</span>' : '' ?>
      <br><small><?= e($pkg['duration']) ?> · <?= e(PRICE_POLICY) ?></small>
    </div>
    <?php elseif ($layananNm !== ''): ?>
    <div class="alert ok"><strong>Layanan dipilih:</strong> <?= e($layananNm) ?> — harga final dikonfirmasi tim setelah analisis kebutuhan.</div>
    <?php endif; ?>

    <form method="post" action="<?= e(BASE_URL_PATH) ?>/pesan" class="card" style="padding:28px">
      <div class="form-grid">
        <?php if ($layananNm !== '' && !$pkg): ?><input type="hidden" name="layanan" value="<?= e($layananNm) ?>"><?php endif; ?>

        <div class="form-field">
          <label for="nama">Nama Lengkap *</label>
          <input id="nama" name="nama" required value="<?= e($nama) ?>" placeholder="Nama Anda">
        </div>
        <div class="form-field">
          <label for="wa">Nomor WhatsApp *</label>
          <input id="wa" name="wa" required inputmode="numeric" value="<?= e($wa) ?>" placeholder="08xxxxxxxxxx">
        </div>
        <div class="form-field">
          <label for="email">Email (opsional)</label>
          <input id="email" name="email" type="email" value="<?= e($email) ?>" placeholder="nama@email.com">
        </div>
        <div class="form-field">
          <label for="usaha">Nama / Bidang Usaha (opsional)</label>
          <input id="usaha" name="usaha" value="<?= e($usaha) ?>" placeholder="mis. Toko Maju Jaya — kuliner">
        </div>
        <div class="form-field full">
          <label for="paket-select">Paket / Layanan *</label>
          <?php $allPkgs = data_load('packages') ?? []; ?>
          <select id="paket-select" name="paket" onchange="if(this.value){document.getElementById('layananManual').value='';}">
            <option value="">— Pilih dari katalog paket —</option>
            <?php foreach ($allPkgs as $ap): ?>
            <option value="<?= e($ap['id']) ?>" <?= ($pkg && $pkg['id'] === $ap['id']) ? 'selected' : '' ?>>
              <?= e($ap['name']) ?> — <?= e(fmt_rp($ap['price'])) ?>
            </option>
            <?php endforeach; ?>
          </select>
          <input id="layananManual" name="layanan_manual" value="<?= e($pkg ? '' : $layananNm) ?>" placeholder="…atau tulis nama layanan lain di sini" style="margin-top:10px">
        </div>
        <div class="form-field full">
          <label for="catatan">Catatan kebutuhan (opsional)</label>
          <textarea id="catatan" name="catatan" rows="3" placeholder="Ceritakan singkat kebutuhan legalitas Anda"><?= e($catatan) ?></textarea>
        </div>
      </div>
      <button class="btn btn-gold btn-block" style="margin-top:20px" type="submit">Kirim Pesanan via WhatsApp →</button>
      <p class="text-muted" style="font-size:.82rem;margin-top:12px">
        Dengan mengirim, Anda menyetujui <a href="<?= e(BASE_URL_PATH) ?>/kebijakan-privasi">Kebijakan Privasi</a>
        dan <a href="<?= e(BASE_URL_PATH) ?>/syarat-ketentuan">Syarat &amp; Ketentuan</a> Argolink.
        Data tidak disimpan di server — langsung diteruskan ke WhatsApp resmi kami.
      </p>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
