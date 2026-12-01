<?php
// ============================================================
// ARGOLINK — DETAIL LAYANAN /layanan/{slug}
// Menangani: 3 halaman flagship, 1.000 layanan katalog, 404.
// ============================================================
require_once __DIR__ . '/includes/helpers.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) { header('Location: ' . BASE_URL_PATH . '/layanan'); exit; }

// ---------- 1) Flagship ----------
$flag = find_flagship($slug);
if ($flag) {
    $pageTitle = $flag['metaTitle'];
    $pageDesc  = $flag['metaDescription'];
    $pageCanonical = SITE_URL . BASE_URL_PATH . '/layanan/' . $flag['slug'];
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="section" style="padding-top:48px">
      <div class="container detail-grid">
        <div>
          <nav class="breadcrumb"><a href="<?= e(BASE_URL_PATH) ?>/">Beranda</a> / <a href="<?= e(BASE_URL_PATH) ?>/layanan">Layanan</a> / <?= e($flag['shortName']) ?></nav>
          <span class="eyebrow"><?= e($flag['eyebrow']) ?></span>
          <h1><span class="accent" style="color:var(--primary)"><?= e($flag['heroAccent']) ?></span> — <?= e($flag['heroRest']) ?></h1>
          <div class="chip-row">
            <span class="chip">Otoritas: <?= e($flag['authority']) ?></span>
            <span class="chip">Timeline: <?= e($flag['timeline']) ?></span>
            <span class="chip">Mulai <strong><?= fmt_rp($flag['priceFrom']) ?></strong></span>
          </div>
          <hr class="soft">
          <h2><?= e($flag['about']['heading']) ?></h2>
          <?php foreach ($flag['about']['paras'] as $p): ?><p class="text-muted" style="margin:12px 0"><?= e($p) ?></p><?php endforeach; ?>

          <h2 style="margin-top:36px">Manfaat Nyata</h2>
          <div class="cards cards-3" style="margin-top:20px">
            <?php foreach ($flag['benefits'] as $b): ?>
            <div class="card"><div class="icon">✔</div><h3><?= e($b['title']) ?></h3><p><?= e($b['desc']) ?></p></div>
            <?php endforeach; ?>
          </div>

          <h2 style="margin-top:44px">Pilihan Paket Jasa</h2>
          <div class="cards cards-<?= min(3, max(1, count($flag['tiers']))) ?>" style="margin-top:20px">
            <?php foreach ($flag['tiers'] as $t): ?>
            <article class="card price-card">
              <?php if (!empty($t['popular'])): ?><span class="badge pop">Rekomendasi</span><?php endif; ?>
              <h3><?= e($t['name']) ?></h3>
              <p class="text-muted" style="font-size:.9rem"><?= e($t['desc']) ?></p>
              <div style="margin:14px 0"><span class="big"><?= fmt_rp($t['price']) ?></span><?php if (!empty($t['strike'])): ?><span class="strike"><?= fmt_rp($t['strike']) ?></span><?php endif; ?></div>
              <ul>
                <?php foreach ($t['features'] as $ft): ?><li><?= e($ft) ?></li><?php endforeach; ?>
              </ul>
              <a class="btn btn-primary" href="<?= e(pesan_url('', $flag['shortName'] . ' — ' . $t['name'])) ?>">Pesan Paket Ini</a>
            </article>
            <?php endforeach; ?>
          </div>

          <h2 style="margin-top:44px">Alur Proses</h2>
          <ol class="process-list">
            <?php foreach ($flag['process'] as $st): ?><li><b><?= e($st['title']) ?></b><span><?= e($st['desc']) ?></span></li><?php endforeach; ?>
          </ol>

          <h2 style="margin-top:44px">Syarat Dokumen</h2>
          <ul class="check-list">
            <?php foreach ($flag['requirements'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?>
          </ul>

          <h2 style="margin-top:44px">Argolink vs Jasa Umum</h2>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Aspek</th><th>Argolink</th><th>Jasa Umum</th></tr></thead>
              <tbody>
                <?php foreach ($flag['compare'] as $c): ?>
                <tr><td><strong><?= e($c['aspek']) ?></strong></td><td><?= e($c['argolink']) ?></td><td class="text-muted"><?= e($c['umum']) ?></td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <p class="text-muted" style="margin-top:14px;font-size:.85rem"><strong>Dasar hukum:</strong> <?= e($flag['legalBasis']) ?></p>

          <h2 style="margin-top:44px">FAQ <?= e($flag['shortName']) ?></h2>
          <?php foreach ($flag['faq'] as $f): ?>
          <details class="faq-item"><summary><?= e($f['q']) ?></summary><div class="ans"><?= e($f['a']) ?></div></details>
          <?php endforeach; ?>
        </div>

        <aside class="detail-side">
          <div class="card">
            <span class="badge gold">Produk Unggulan #<?= (int)$flag['rank'] ?></span>
            <h3 style="margin-top:12px"><?= e($flag['name']) ?></h3>
            <p class="text-muted" style="font-size:.9rem">Jasa inti mulai <strong style="color:var(--gold)"><?= fmt_rp($flag['priceFrom']) ?></strong> · <?= e($flag['timeline']) ?> · biaya resmi lembaga ditagih terpisah.</p>
            <a class="btn btn-primary btn-block" style="margin-top:16px" href="<?= e(pesan_url('', $flag['name'])) ?>">Pesan / Minta Penawaran</a>
            <a class="btn btn-outline btn-block" style="margin-top:10px" href="<?= e(wa_link('Halo Argolink, saya tertarik dengan ' . $flag['name'] . ' (mulai ' . fmt_rp($flag['priceFrom']) . '). Boleh minta penjelasan?')) ?>">Tanya Dulu via WhatsApp</a>
            <p class="text-muted" style="font-size:.8rem;margin-top:14px">Garansi 100% uang kembali bila gagal terbit karena kelalaian kami.</p>
          </div>
        </aside>
      </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

// ---------- 2) Katalog (v2 + v3) ----------
$item = catalog_find($slug);
if (!$item) { http_response_code(404); require __DIR__ . '/404.php'; exit; }

$catName = $item['category'] ?? '';
$related = array_slice(array_values(array_filter(catalog_all(), fn($i) => $i['categoryCode'] === $item['categoryCode'] && $i['slug'] !== $item['slug'])), 0, 4);

$pageTitle = e($item['name']) . ' — Jasa & Harga | ' . SITE_NAME;
$pageDesc  = excerpt($item['description'] ?? '', 155);
$pageCanonical = SITE_URL . BASE_URL_PATH . '/layanan/' . $item['slug'];
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:48px">
  <div class="container detail-grid">
    <div>
      <nav class="breadcrumb"><a href="<?= e(BASE_URL_PATH) ?>/">Beranda</a> / <a href="<?= e(BASE_URL_PATH) ?>/layanan">Layanan</a> / <?= e($catName) ?> / <?= e($item['name']) ?></nav>
      <span class="eyebrow"><?= e($item['code']) ?> · <?= e($catName) ?></span>
      <h1><?= e($item['name']) ?></h1>
      <p class="text-muted" style="margin:14px 0;max-width:68ch"><?= e($item['description'] ?? '') ?></p>

      <dl class="detail-meta">
        <div><dt>Estimasi Proses</dt><dd><?= e($item['estimate'] ?? '-') ?></dd></div>
        <div><dt>Instansi</dt><dd><?= e($item['authority'] ?? '-') ?></dd></div>
        <div><dt>Masa Berlaku</dt><dd><?= e($item['validity'] ?? '-') ?></dd></div>
        <div><dt>Tier Harga</dt><dd><?= e(catalog_tier($item['discountPrice'])) ?></dd></div>
      </dl>

      <?php if (!empty($item['notes'])): ?>
        <div class="alert ok"><strong>Catatan:</strong> <?= e($item['notes']) ?></div>
      <?php endif; ?>

      <h2 style="margin-top:30px">Syarat &amp; Kelengkapan</h2>
      <p class="text-muted"><?= e($item['requirements'] ?? 'Diskusikan via WhatsApp — dokumen tiap kasus berbeda.') ?></p>

      <h2 style="margin-top:34px">Yang Anda Dapatkan</h2>
      <ul class="check-list">
        <li>Analisis kelayakan &amp; pemilihan jalur pengurusan yang tepat</li>
        <li>Pengurusan dokumen lengkap oleh konsultan berpengalaman</li>
        <li>Update progres tiap tahap via WhatsApp &amp; email</li>
        <li>Garansi terbit — uang kembali 100% bila gagal karena kelalaian kami</li>
        <li>Pendampingan pasca-terbit (kewajiban LKPM, perpanjangan, dll.)</li>
      </ul>

      <h2 style="margin-top:34px">Layanan Terkait</h2>
      <div class="cards cards-4" style="margin-top:18px">
        <?php foreach ($related as $r): ?>
        <article class="card svc-item">
          <h3><a href="<?= e(service_url($r)) ?>"><?= e($r['name']) ?></a></h3>
          <div class="meta"><span class="price"><?= fmt_rp($r['discountPrice']) ?></span></div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>

    <aside class="detail-side">
      <div class="card">
        <span class="badge"><?= e(catalog_tier($item['discountPrice'])) ?></span>
        <h3 style="margin-top:10px"><?= e($item['name']) ?></h3>
        <div style="margin:12px 0">
          <span class="big" style="font-size:1.6rem"><?= fmt_rp($item['discountPrice']) ?></span>
          <span class="strike"><?= fmt_rp($item['normalPrice']) ?></span>
        </div>
        <p class="text-muted" style="font-size:.86rem">Hemat <?= fmt_rp($item['savings']) ?> (<?= e((string)($item['discountPct'] ?? '')) ?>% promo aktif). <?= e(PRICE_POLICY) ?></p>
        <a class="btn btn-primary btn-block" style="margin-top:16px" href="<?= e(pesan_url('', $item['name'])) ?>">Pesan Layanan Ini</a>
        <a class="btn btn-outline btn-block" style="margin-top:10px" href="<?= e(wa_link('Halo Argolink, saya mau tanya layanan "' . $item['name'] . '" (' . $item['code'] . ').')) ?>">Tanya via WhatsApp</a>
      </div>
    </aside>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
