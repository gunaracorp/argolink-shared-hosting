<?php
// ============================================================
// ARGOLINK — KATALOG LAYANAN (1.000 layanan, filter + pencarian)
// ============================================================
require_once __DIR__ . '/includes/helpers.php';

$kat = $_GET['kat'] ?? '';
$q   = $_GET['q'] ?? '';
$src = $_GET['src'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));

$res = catalog_filter($kat !== '' ? $kat : null, $q !== '' ? $q : null, $page, 24);
$items = $res['items'];

$cats = array_merge(
    array_map(fn($c) => $c + ['src' => 'v2'], data_load('katalog_v2_categories') ?? []),
    array_map(fn($c) => $c + ['src' => 'v3'], data_load('katalog_v3_categories') ?? [])
);

$pageTitle = 'Katalog 1.000 Layanan Perizinan & Legalitas Usaha | ' . SITE_NAME;
$pageDesc  = 'Katalog lengkap 1.000 layanan: badan usaha, izin sektoral, sertifikasi, lingkungan, transportasi, kesehatan, pendidikan, fintech & digital. Harga jasa transparan.';
$pageCanonical = SITE_URL . BASE_URL_PATH . '/layanan';
require __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top:48px">
  <div class="container">
    <span class="eyebrow">Katalog Layanan</span>
    <h1>1.000+ Layanan Perizinan &amp; Legalitas</h1>
    <p class="text-muted" style="max-width:70ch;margin:12px 0 30px">
      Enam divisi utama: Badan Usaha, Bangunan &amp; Properti, Pertambangan &amp; Energi, Kehutanan &amp; Lingkungan,
      Transportasi &amp; Logistik, Kesehatan — ditambah Pendidikan, Pariwisata, Digital, Keuangan &amp; Ketenagakerjaan.
      Semua harga adalah <strong>jasa konsultan</strong>; biaya resmi negara ditagih terpisah.
    </p>

    <form class="filter-bar" id="catalogFilter" method="get" action="<?= e(BASE_URL_PATH) ?>/layanan">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari layanan… (mis. NIB, PBG, SIUP, klinik)" aria-label="Cari layanan">
      <select name="kat" aria-label="Filter kategori">
        <option value="">Semua Kategori</option>
        <?php foreach ($cats as $c): ?>
        <option value="<?= e($c['code']) ?>" <?= $kat === $c['code'] ? 'selected' : '' ?>><?= e($c['name']) ?> (<?= e($c['src']) ?>)</option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary btn-sm" type="submit">Cari</button>
    </form>

    <p class="text-muted" style="margin-bottom:18px">
      Ditemukan <strong><?= number_format($res['total'], 0, ',', '.') ?></strong> layanan
      <?= $q ? 'untuk “' . e($q) . '”' : '' ?><?= $kat ? ' di kategori terpilih' : '' ?> — halaman <?= $res['page'] ?>/<?= $res['pages'] ?>.
    </p>

    <div class="cards cards-4">
      <?php foreach ($items as $it): ?>
      <article class="card svc-item">
        <span class="code"><?= e($it['code']) ?></span>
        <h3><a href="<?= e(service_url($it)) ?>"><?= e($it['name']) ?></a></h3>
        <p class="desc"><?= e(excerpt($it['description'] ?? '', 105)) ?></p>
        <div class="meta">
          <span class="price"><?= fmt_rp($it['discountPrice']) ?><small><?= fmt_rp($it['normalPrice']) ?></small></span>
          <span class="dur"><?= e(catalog_tier($it['discountPrice'])) ?></span>
        </div>
      </article>
      <?php endforeach; ?>
      <?php if (!$items): ?>
      <p class="text-muted">Tidak ada layanan yang cocok. Coba kata kunci lain — atau <a href="<?= e(wa_link('Halo, saya mencari layanan: ' . $q)) ?>">tanyakan via WhatsApp</a>, hampir semua izin bisa kami urus.</p>
      <?php endif; ?>
    </div>

    <?php if ($res['pages'] > 1): ?>
    <nav class="pager" aria-label="Navigasi halaman">
      <?php
        $mk = fn($p) => BASE_URL_PATH . '/layanan?' . http_build_query(array_filter(['q' => $q, 'kat' => $kat, 'page' => $p > 1 ? $p : null]));
        if ($res['page'] > 1) echo '<a href="' . e($mk($res['page'] - 1)) . '">← Sebelumnya</a>';
        for ($i = max(1, $res['page'] - 2); $i <= min($res['pages'], $res['page'] + 2); $i++) {
            echo $i === $res['page'] ? '<span class="cur">' . $i . '</span>' : '<a href="' . e($mk($i)) . '">' . $i . '</a>';
        }
        if ($res['page'] < $res['pages']) echo '<a href="' . e($mk($res['page'] + 1)) . '">Berikutnya →</a>';
      ?>
    </nav>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
