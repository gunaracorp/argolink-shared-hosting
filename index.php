<?php
// ============================================================
// ARGOLINK — BERANDA
// ============================================================
require_once __DIR__ . '/includes/helpers.php';

$packages   = data_load('packages') ?? [];
$flagship   = data_load('flagship') ?? [];
$services   = data_load('services') ?? [];
$testis     = data_load('testimonials') ?? [];
$faqCats    = data_load('faq_categories') ?? [];
$vo         = data_load('virtual_office') ?? [];

// harga mulai termurah dari paket checkout
$minPrice = PHP_INT_MAX;
foreach ($packages as $p) { if ($p['price'] < $minPrice) $minPrice = $p['price']; }

// layanan landing populer (maks 8)
$popular = array_slice(array_values(array_filter($services, fn($s) => !empty($s['popular']))), 0, 8);
if (count($popular) < 8) $popular = array_slice($services, 0, 8);

// testimoni rating tertinggi (6)
usort($testis, fn($a, $b) => $b['rating'] <=> $a['rating']);
$topTesti = array_slice($testis, 0, 6);

// FAQ universal teratas (kategori pertama, 5 item)
$topFaq = array_slice($faqCats[0]['items'] ?? [], 0, 5);

$pageTitle = SITE_NAME . ' — ' . TAGLINE . ' | Pendiriangan PT, Izin Usaha, Sertifikasi';
$pageDesc  = 'Konsultan perizinan terlengkap: NIB OSS, pendirian PT & CV, sertifikasi halal & BPOM, virtual office SCBD, IATA GoLite, PPIU & PIHK. Jasa mulai ' . fmt_rp(195000) . '. Garansi 100% uang kembali.';
$pageJsonld = '<script type="application/ld+json">' . json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => SITE_NAME,
    'legalName' => LEGAL_ENTITY,
    'url' => SITE_URL,
    'telephone' => '+' . WA_NUMBER,
    'priceRange' => fmt_rp($minPrice) . ' - Rp 130.500.000',
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Andalusia Garden Cluster Granada No.11, Jl. Abdi Negara II, Mangkubumi', 'addressLocality' => 'Kota Tasikmalaya', 'addressRegion' => 'Jawa Barat', 'postalCode' => '46181', 'addressCountry' => 'ID'],
    'aggregateRating' => ['@type' => 'AggregateRating', 'ratingValue' => TRUST_RATING, 'reviewCount' => TRUST_REVIEWS],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Konsultan Perizinan &amp; Legalitas Bisnis</span>
      <h1>Semua <span class="accent">Legalitas Usaha</span> Anda, Diselesaikan Sekali Jalan</h1>
      <p class="lede">Dari NIB gratis-in-1-hari sampai izin kelas dunia seperti IATA, PPIU &amp; PIHK — 1.000+ jenis layanan, digaransi terbit atau uang kembali 100%, diproses 100% daring.</p>
      <div class="price-from">
        <small>Paket legalitas mulai</small>
        <b><?= fmt_rp($minPrice) ?></b>
      </div>
      <div class="cta-actions">
        <a class="btn btn-primary" href="<?= e(BASE_URL_PATH) ?>/layanan">Jelajahi Katalog</a>
        <a class="btn btn-outline" href="<?= e(wa_link('Halo Argolink, saya mau konsultasi gratis.')) ?>">Konsultasi Gratis</a>
      </div>
      <div class="hero-stats">
        <div class="stat"><b><?= e(TRUST_RATING) ?>/5</b><span><?= e(TRUST_REVIEWS) ?> ulasan</span></div>
        <div class="stat"><b><?= e(TRUST_CLIENTS) ?></b><span>klien terlayani</span></div>
        <div class="stat"><b><?= e(TRUST_PERMITS) ?></b><span>izin diproses</span></div>
        <div class="stat"><b><?= e(TRUST_PROVINCES) ?></b><span>provinsi</span></div>
        <div class="stat"><b><?= e(TRUST_CITIES) ?></b><span>kab/kota</span></div>
        <div class="stat"><b>100%</b><span>garansi uang kembali</span></div>
      </div>
    </div>
    <div class="hero-card">
      <h3>Kenapa bisnis memilih Argolink?</h3>
      <ul>
        <li>Konsultan senior — bukan robot form: Anda dibantu dari pemilihan KBLI sampai dokumen terbit.</li>
        <li>Garansi tertulis: gagal terbit karena kelalaian kami = uang kembali 100%.</li>
        <li>Update status tiap tahap via WhatsApp, tanpa perlu Anda menyusuri kantor instansi.</li>
        <li>1.000+ layanan: badan usaha, izin sektoral, sertifikasi, pajak, sampai virtual office.</li>
        <li>Harga jasa transparan — biaya resmi negara selalu ditagih terpisah.</li>
      </ul>
      <a class="btn btn-gold btn-block" href="<?= e(BASE_URL_PATH) ?>/pesan">Pesan Paket Sekarang</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Produk Unggulan</span>
      <h2>Tiga Rute Legalitas Kelas Dunia</h2>
      <p>Spesialisasi travel ibadah &amp; agen tiket — dari akreditasi IATA sampai izin haji plus.</p>
    </div>
    <div class="cards cards-3">
      <?php foreach ($flagship as $f): ?>
      <article class="card">
        <div class="tagline-wrap"><span class="badge gold">Unggulan #<?= (int)$f['rank'] ?></span></div>
        <h3><?= e($f['shortName']) ?></h3>
        <p><?= e(excerpt($f['heroRest'], 130)) ?></p>
        <div class="meta">
          <span class="price"><?= fmt_rp($f['priceFrom']) ?><small>mulai, jasa inti</small></span>
          <span class="dur"><?= e($f['timeline']) ?></span>
        </div>
        <div class="links">
          <a class="btn btn-primary btn-sm" href="<?= e(BASE_URL_PATH) ?>/layanan/<?= e($f['slug']) ?>">Detail</a>
          <a class="btn btn-outline btn-sm" href="<?= e(pesan_url('', $f['shortName'])) ?>">Pesan</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Layanan Populer</span>
      <h2>Paling Banyak Dipesan Bulan Ini</h2>
      <p>Harga jasa konsultan — biaya resmi negara/notaris ditagih terpisah.</p>
    </div>
    <div class="cards cards-4">
      <?php foreach ($popular as $s): ?>
      <article class="card">
        <div class="icon">🗂️</div>
        <h3><?= e($s['title']) ?></h3>
        <p><?= e(excerpt($s['desc'], 110)) ?></p>
        <div class="meta">
          <span class="price"><?= e(fmt_price_str($s['price'] ?? null)) ?></span>
          <span class="dur"><?= e($s['duration'] ?? '') ?></span>
        </div>
        <div class="links"><a class="btn btn-outline btn-sm" href="<?= e(pesan_url('', $s['title'])) ?>">Pesan</a></div>
      </article>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;margin-top:34px">
      <a class="btn btn-primary" href="<?= e(BASE_URL_PATH) ?>/layanan">Lihat Semua 1.000 Layanan →</a>
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Langganan KepatuhanPRO</span>
      <h2>Nol Denda, Nol Panik Laporan Bulanan</h2>
      <p>LKPM, SPT Masa, izin jatuh tempo — dijaga tim kami tiap bulan mulai <?= fmt_rp(1267500) ?>/bulan.</p>
    </div>
    <div class="cards cards-3">
      <?php foreach (array_slice(array_filter($packages, fn($p) => $p['category'] === 'kepatuhan' && strpos($p['id'], 'tahunan') === false), 0, 3) as $p): ?>
      <article class="card price-card">
        <?php if (!empty($p['popular'])): ?><span class="badge pop">Paling Dipilih</span><?php endif; ?>
        <h3><?= e($p['name']) ?></h3>
        <p class="text-muted" style="font-size:.9rem"><?= e($p['tagline']) ?></p>
        <div style="margin:14px 0 4px"><span class="big"><?= fmt_rp($p['price']) ?></span><span class="strike"><?= isset($p['strike']) ? fmt_rp($p['strike']) : '' ?></span><span class="text-muted" style="font-size:.82rem"> /bulan</span></div>
        <ul>
          <?php foreach (array_slice($p['features'], 0, 4) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
        </ul>
        <a class="btn <?= !empty($p['popular']) ? 'btn-primary' : 'btn-outline' ?>" href="<?= e(pesan_url($p['id'])) ?>">Berlangganan</a>
      </article>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;margin-top:30px"><a href="<?= e(BASE_URL_PATH) ?>/harga">Bandingkan semua paket &amp; harga →</a></p>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Virtual Office</span>
      <h2>Alamat Bisnis Premium, <?= fmt_rp(975000) ?>/Bulan</h2>
      <p>Alamat SCBD &amp; 48 lokasi di Indonesia — untuk NIB, PKP, rekening bank &amp; marketplace. Aktif 1–2 hari kerja.</p>
    </div>
    <div class="cards cards-3">
      <?php foreach (array_slice($vo, 0, 3) as $v): ?>
      <article class="card">
        <h3><?= e($v['name'] ?? $v['title'] ?? 'Paket Virtual Office') ?></h3>
        <p><?= e(excerpt($v['desc'] ?? $v['description'] ?? '', 120)) ?></p>
        <div class="meta"><span class="price"><?= e($v['priceMonthly'] ?? 'Mulai ' . fmt_rp(975000)) ?></span><span class="dur"><?= e($v['duration'] ?? '') ?></span></div>
      </article>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;margin-top:30px"><a class="btn btn-outline" href="<?= e(BASE_URL_PATH) ?>/virtual-office">Lihat Paket Virtual Office →</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Testimoni Terverifikasi</span>
      <h2><?= e(TRUST_REVIEWS) ?>+ Ulasan, Rating <?= e(TRUST_RATING) ?>/5</h2>
    </div>
    <div class="cards cards-3">
      <?php foreach ($topTesti as $t): ?>
      <article class="card t-card">
        <div class="stars"><?= str_repeat('★', (int)$t['rating']) . str_repeat('☆', 5 - (int)$t['rating']) ?></div>
        <blockquote>“<?= e(excerpt($t['content'], 190)) ?>”</blockquote>
        <div class="who"><b><?= e($t['name']) ?></b><?= e($t['role'] . ($t['company'] ? ' — ' . $t['company'] : '')) ?> · <?= e($t['city']) ?><br>Layanan: <?= e($t['service']) ?></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Pertanyaan Umum</span>
      <h2>Yang Paling Sering Ditanyakan</h2>
    </div>
    <?php foreach ($topFaq as $f): ?>
    <details class="faq-item">
      <summary><?= e($f['q']) ?></summary>
      <div class="ans"><?= e($f['a']) ?></div>
    </details>
    <?php endforeach; ?>
    <p style="text-align:center;margin-top:26px"><a class="btn btn-outline" href="<?= e(BASE_URL_PATH) ?>/faq">Lihat 51 Tanya-Jawab Lengkap →</a></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
