<?php
/* dev server bawaan PHP (php -S): layani file statis langsung
   (guard $f !== __FILE__ mencegah double-include saat /index.php diminta langsung) */
if (PHP_SAPI === 'cli-server') {
    $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($f) && $f !== __FILE__) return false;
}
/* ============================================================
   ARGOLINK — Router utama (shared hosting, PHP 7.4+)
   Semua request diarahkan ke file ini lewat .htaccess.
   Data dari MySQL (database/argolink.sql) atau fallback JSON.
   ============================================================ */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/views.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$path = preg_replace('#^/index\.php#', '', $path);
$path = rtrim($path, '/');
if ($path === '') $path = '/';
$segments = $path === '/' ? [] : explode('/', trim($path, '/'));

function page_start(string $title, string $desc, string $canonical = '') {
    echo '<!DOCTYPE html><html lang="id"><head>', argo_head($title, $desc, $canonical), '</head><body>', argo_nav();
    register_shutdown_function(function () { echo argo_footer(); });
}
function http404(string $msg = 'Halaman tidak ditemukan'): void {
    http_response_code(404);
    page_start('404 — ' . $msg, 'Halaman yang Anda cari tidak tersedia.');
    echo '<section class="section"><div class="container center" style="padding:60px 0"><span class="badge badge-amber">404</span>' .
        '<h1 style="margin:18px 0">Yah, halamannya tidak ketemu</h1>' .
        '<p style="color:#3f5a4e;max-width:60ch;margin:0 auto 26px">' . e($msg) . ' — coba mulai dari beranda, indeks KBLI 2025, atau tanya tim kami langsung via WhatsApp.</p>' .
        '<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap"><a class="btn btn-primary" href="/">Beranda</a>' .
        '<a class="btn btn-ghost" href="/kbli">Database KBLI</a><a class="btn btn-wa" target="_blank" rel="noopener" href="' . e(wa_link()) . '">Chat WhatsApp</a></div></div></section>';
    exit;
}

/* ============ BERANDA ============ */
function view_home(): void {
    $nSvc = data_count('services'); $nKbli = data_count('kbli');
    $nPost = data_count('posts'); $nHubs = data_count('hubs');
    $featured = svc_featured(['nib', 'jasa-pendirian-pt-lokal', 'jasa-pendirian-cv', 'bpom', 'sertifikasi-ppiu', 'sertifikasi-pihk', 'jasa-pendirian-pt-pma', 'sertifikasi-halal-mui-produk-pangan-kecil-pp-bu-042']);
    if (count($featured) < 4) $featured = array_slice(data_all('services'), 0, 8);
    $cats = array_slice(service_categories(), 0, 8);
    $testi = array_slice(data_all('testimonials'), 0, 3);
    page_start('Argolink — Pusat Akreditasi & Sertifikasi PPIU PIHK Indonesia (PASTI)',
        'PT Arofah Global Sistem Link: pusat lengkap & terpercaya untuk perizinan, akreditasi, dan sertifikasi PPIU/PIHK — NIB, PT, Halal, BPOM. ' . number_format($nSvc,0,',','.') . '+ layanan, konsultasi gratis, respon cepat 24 jam.');

    /* HERO — komposisi hijau-emas sesuai desain brand */
    echo '<section class="hero-v2"><div class="container">';
    echo '<div class="hero-grid">';
    echo '<div><span class="eyebrow">Argolink · PT Arofah Global Sistem Link</span>' .
        '<h1>Pusat Lengkap &amp;<br><em class="acc">Terpercaya</em></h1>' .
        '<div class="hero-sub">Perizinan • Akreditasi • Sertifikasi <b>PPIU &amp; PIHK</b></div>' .
        '<p class="lead">Dari NIB, PT, Halal, sampai BPOM dan sertifikasi travel umrah-haji — dikerjakan ahlinya lewat kanal resmi pemerintah, 100% legal, <b>garansi uang kembali</b> bila izin gagal terbit.</p>' .
        '<div class="hero-cta">' .
        '<a class="btn btn-gold" href="/konsultasi"><span class="stack"><span class="big">📝 KONSULTASI GRATIS Sekarang!</span><small>Tanpa biaya · Tanpa komitmen</small></span></a>' .
        '<a class="btn btn-wa" target="_blank" rel="noopener" href="' . e(wa_link()) . '"><span class="stack"><span class="big">💬 Chat WhatsApp</span><small>Respon Cepat 24 Jam</small></span></a>' .
        '</div><p class="cta-note">⭐ 4.9/5 dari 880+ ulasan · <b><span class="am-count" data-to="3899" data-suffix="+">3.899+</span></b> perizinan selesai · <b><span class="am-count" data-to="' . $nSvc . '" data-suffix="+">' . number_format($nSvc,0,',','.') . '+</span></b> layanan orderable</p></div>';
    echo '<div class="hero-media rv in" style="--i:6">' .
        '<img class="photo" src="/assets/img/hero-kaaba.png" alt="Ka\'bah Masjidil Haram — Argolink Pusat Sertifikasi PPIU &amp; PIHK" width="1344" height="768">' .
        '<div class="flag"><span class="crown">👑</span>SOLUSI TERCEPAT<br>TERLENGKAP<br>TERJAMIN RESMI</div></div>';
    echo '</div>';
    /* badge laurel */
    echo '<div class="laurel-wrap"><div class="laurel-badge rv in" style="--i:7">' .
        '<img class="laurel" src="/assets/img/laurel.svg" alt="" aria-hidden="true">' .
        '<div class="lb-text"><div class="lb-top">PUSAT AKREDITASI DAN SERTIFIKASI</div><div class="lb-main">PPIU PIHK INDONESIA (PASTI)</div></div>' .
        '<img class="laurel flip" src="/assets/img/laurel.svg" alt="" aria-hidden="true"></div></div>';
    /* strip 5 keunggulan */
    echo '<div class="feature-strip rv in" style="--i:8">';
    $feats = [
        ['🛡️', 'Resmi &amp; Legal', 'NIB, PT, Halal, BPOM'],
        ['⚡', 'Proses Cepat &amp; Efisien', '± 7–14 Hari'],
        ['👥', 'Didampingi Tim Ahli', 'Berpengalaman'],
        ['✅', 'Jaminan 100% Aman', '&amp; Sesuai Regulasi'],
        ['🎧', 'Pendampingan Penuh', 'hingga Terbit'],
    ];
    foreach ($feats as $f) echo '<div class="fs-item"><div class="fs-ico">' . $f[0] . '</div><b>' . $f[1] . '</b><small>' . $f[2] . '</small></div>';
    echo '</div></div></section>';

    /* LAYANAN UTAMA — 4 kartu inti + promo */
    echo '<section class="section"><div class="container">', section_head('Layanan Utama', 'Layanan Utama <em class="acc">Argolink (PASTI)</em>', 'Empat pintu utama legalitas bisnis ibadah — plus semua perizinan umum usaha di bawah satu atap.');
    echo '<div class="svc-main">';
    $svcMain = [
        ['🕋', 'Perizinan PPIU', 'Penyelenggaraan Perjalanan Ibadah Umrah', 'Proses Cepat &amp; Pasti Terbit', '/layanan/izin-usaha-ppiu-umrah'],
        ['🕌', 'Perizinan PIHK', 'Penyelenggaraan Ibadah Haji Khusus', 'Pendampingan Penuh &amp; Profesional', '/layanan/sertifikasi-pihk'],
        ['🏅', 'Akreditasi', 'Standar &amp; Kepatuhan Kemnag RI', 'Sesuai Regulasi Terbaru 2026', '/layanan?kategori=' . rawurlencode('Sertifikasi & Mutu')],
        ['📜', 'Sertifikasi', 'PPIU &amp; PIHK (Standar Nasional)', 'Legal, Diakui &amp; Terpercaya', '/layanan/sertifikasi-ppiu'],
    ];
    foreach ($svcMain as $s) echo '<a class="svc-card" href="' . e($s[4]) . '"><div class="ico">' . $s[0] . '</div><h3>' . $s[1] . '</h3><p>' . $s[2] . '</p><span class="tag">' . $s[3] . '</span></a>';
    echo '<div class="promo-card"><div class="p-head"><small>📣</small>PROMO SPESIAL<br>HARI INI!</div><div class="p-body">' .
        '<div class="p-ico">📢</div><div class="p-label">Diskon hingga</div><div class="p-big">20%*</div>' .
        '<div class="p-foot">*Syarat &amp; Ketentuan Berlaku</div></div>' .
        '<a class="btn btn-gold btn-sm" href="/konsultasi">Klaim Promo →</a></div>';
    echo '</div><div class="center" style="margin-top:26px"><a class="btn btn-ghost" href="/layanan">Lihat semua ' . number_format($nSvc,0,',','.') . '+ layanan →</a></div></div></section>';

    echo '<section class="section alt"><div class="container">', section_head('Kategori Layanan', 'Pilih jalur perizinan <em class="acc">Anda</em>', 'Dari legalitas dasar sampai sertifikasi global — semua dikerjakan tim ahli dengan kanal resmi pemerintah.');
    echo '<div class="grid g4">';
    foreach ($cats as $c) echo '<a class="card link" href="/layanan?kategori=' . urlencode($c['name']) . '"><div class="ico">🏛️</div><h3>' . e($c['name']) . '</h3><p>' . number_format($c['n'],0,',','.') . ' layanan tersedia</p></a>';
    echo '</div></div></section>';

    echo '<section class="section"><div class="container">', section_head('Layanan Terpopuler', 'Paling banyak <em class="acc">diurus klien</em>');
    echo '<div class="grid g4">';
    foreach ($featured as $s) echo '<a class="card link" href="/layanan/' . e($s['slug']) . '"><div class="ico">📋</div><h3>' . e($s['title']) . '</h3><p>' . e(mb_substr($s['summary'] ?? '', 0, 110)) . '…</p><div class="meta"><span class="price">' . e($s['price_text'] ?: 'Konsultasi') . '</span><span>·</span><span>' . e($s['duration'] ?: 'cepat') . '</span></div></a>';
    echo '</div></div></section>';

    /* MENGAPA MEMILIH — strip hijau dengan shield emas */
    echo '<section class="why-strip"><div class="container">';
    echo '<div class="why-title"><div class="shield">👍</div><div><b>Mengapa Memilih<br>Argolink?</b><small>Bukan janji — rekam jejak.</small></div></div>';
    $whyItems = [
        ['👥', 'Tim Ahli &amp;', 'Berpengalaman'],
        ['📈', 'Tingkat Keberhasilan', '100%'],
        ['🤝', 'Jaringan Resmi', 'Kemnag &amp; Lembaga Terkait'],
        ['📍', 'Layanan di', 'Seluruh Indonesia'],
        ['✅', 'Aman, Transparan', '&amp; Terpercaya'],
    ];
    echo '<div class="why-items">';
    foreach ($whyItems as $w) echo '<div class="why-item"><div class="wi-ico">' . $w[0] . '</div><div><b>' . $w[1] . '</b><small>' . $w[2] . '</small></div></div>';
    echo '</div></div></section>';

    /* ALUR LAYANAN — 5 langkah */
    echo '<section class="section"><div class="container">', section_head('Alur &amp; Proses', 'Alur Layanan <em class="acc">Mudah &amp; Cepat</em>', 'Lima langkah jelas dari konsultasi pertama sampai izin/sertifikat resmi di tangan Anda.');
    $steps = [
        ['🎧', 'Konsultasi', '&amp; Analisis Kebutuhan'],
        ['📄', 'Persiapan', 'Dokumen'],
        ['⚙️', 'Proses', 'Pengajuan'],
        ['🔍', 'Verifikasi &amp;', 'Pendampingan'],
        ['🏆', 'Terbit Izin /', 'Sertifikat'],
    ];
    echo '<div class="steps">';
    foreach ($steps as $i => $st) echo '<div class="step"><div class="s-badge">' . ($i + 1) . '</div><div class="s-ico">' . $st[0] . '</div><b>' . $st[1] . '</b><small>' . $st[2] . '</small></div>';
    echo '</div><div class="center" style="margin-top:30px"><a class="btn btn-gold" href="/konsultasi">Mulai Langkah 1 — Konsultasi Gratis →</a></div></div></section>';

    /* TOOLKIT GRATIS */
    echo '<section class="section alt"><div class="container">', section_head('Toolkit Gratis', 'Peralatan bisnis <em class="acc">tanpa biaya</em>', 'Gunakan langsung — semua berjalan di browser, tanpa daftar akun, hasilnya bisa dikirim ke WhatsApp.');
    $tools = [
        ['🗺️', 'AI Roadmap 12 Bulan', 'Peta jalan legalitas personal untuk usaha Anda', '/roadmap'],
        ['🧮', 'Kalkulator Biaya', 'Estimasi legalitas tahun pertama + pajak', '/kalkulator'],
        ['🤖', 'Cek Izin 60 Detik', 'Rekomendasi izin & KBLI yang cocok', '/cek-izin'],
        ['📚', 'Database KBLI 2025', 'Cari kode usaha Anda dari ribuan kode', '/kbli'],
    ];
    echo '<div class="tool-grid">';
    foreach ($tools as $t) echo '<a class="card link" href="' . e($t[3]) . '"><div class="ico">' . $t[0] . '</div><h3>' . $t[1] . '</h3><p>' . $t[2] . '</p></a>';
    echo '</div></div></section>';

    if ($testi) {
        echo '<section class="section alt"><div class="container">', section_head('Testimoni', 'Kisah nyata <em class="acc">klien kami</em>');
        echo '<div class="grid g3">';
        foreach ($testi as $t) echo '<div class="quote rv"><div class="stars">★★★★★</div><p>“' . e(mb_substr(strip_tags($t['quote'] ?? ''), 0, 220)) . '”</p><div class="who"><b>' . e($t['name'] ?? 'Klien Argolink') . '</b> · ' . e($t['source_page'] ?? '') . '</div></div>';
        echo '</div><div class="center" style="margin-top:26px"><a class="btn btn-ghost" href="/testimoni">Semua testimoni →</a></div></div></section>';
    }

    /* BANNER PENUTUP — siluet masjid */
    echo '<section class="cta-banner"><div class="container"><span class="badge badge-gold">✦ PPIU &amp; PIHK (PASTI) · RESPON CEPAT 24 JAM</span>' .
        '<h2 style="margin-top:16px">Wujudkan Bisnis Umrah &amp; Haji Anda<br><em>Secara Legal, Cepat, dan Profesional<br>bersama Argolink (PASTI)</em></h2>' .
        '<p class="sub"><span class="am-count" data-to="' . $nSvc . '" data-suffix="+">' . number_format($nSvc,0,',','.') . '+</span> layanan orderable · database <span class="am-count" data-to="' . $nKbli . '" data-suffix="+">' . number_format($nKbli,0,',','.') . '+</span> kode KBLI 2025 · tim konsultan siaga 24/7 di <span class="am-count" data-to="' . ($nHubs ?: 38) . '" data-suffix="+">' . number_format($nHubs ?: 38,0,',','.') . '+</span> kota dan 17 negara tujuan.</p>' .
        '<div class="row"><a class="btn btn-gold" href="/konsultasi">Konsultasi Gratis</a><a class="btn btn-wa" target="_blank" rel="noopener" href="' . e(wa_link()) . '">💬 Chat WhatsApp</a></div></div>' .
        '<img class="mosque" src="/assets/img/mosque.svg" alt="" aria-hidden="true" loading="lazy"></section>';
}

/* ============ LAYANAN ============ */
function view_services(): void {
    $all = data_all('services');
    usort($all, fn($a, $b) => strlen($a['slug'] ?? '') <=> strlen($b['slug'] ?? ''));
    $cats = service_categories();
    $sel = $_GET['kategori'] ?? '';
    $q = $_GET['q'] ?? '';
    $list = $all;
    if ($sel) $list = array_values(array_filter($list, fn($r) => ($r['category'] ?? '') === $sel));
    $list = array_slice($list, 0, 500);
    page_start('Katalog Layanan — ' . number_format(count($all),0,',','.') . '+ Perizinan & Sertifikasi | Argolink',
        'Semua layanan Argolink: pendirian badan usaha, perizinan, sertifikasi halal & BPOM, perpajakan, kerja luar negeri. Harga transparan per layanan.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Layanan</b></div>' .
        '<h1>Katalog <em class="acc">' . number_format(count($all),0,',','.') . '+ Layanan</em></h1>' .
        '<p class="lead">Setiap layanan punya halaman detail: biaya jasa, estimasi waktu, syarat dokumen, proses 5 langkah, dan dasar hukumnya — gratis dibaca, tanpa daftar.</p></div></section>';
    echo '<section class="section"><div class="container">' .
        '<div class="filter-bar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4-4"/></svg>' .
        '<input id="svc-q" placeholder="Cari layanan… (mis. PT, halal, NIB, PMA)" aria-label="Cari layanan"></div>' .
        '<div class="chips" id="svc-chips"><a class="chip-btn' . (!$sel ? ' active' : '') . '" href="/layanan">Semua</a>';
    foreach (array_slice($cats, 0, 18, true) as $name => $c) {
        echo '<a class="chip-btn' . ($sel === $name ? ' active' : '') . '" href="/layanan?kategori=' . urlencode($name) . '">' . e($name) . '</a>';
    }
    echo '</div><div class="result-bar" id="svc-count"></div></div><div class="kbli-grid" id="svc-grid">';
    foreach ($list as $s) echo '<a class="kbli-card" href="/layanan/' . e($s['slug']) . '"><span class="kode">' . e($s['category'] ?: 'Layanan') . '</span><b>' . e($s['title']) . '</b><span>' . ($s['price_text'] ? e($s['price_text']) : 'Harga via konsultasi') . ' · ' . e($s['duration'] ?: 'estimasi cepat') . '</span></a>';
    echo '</div>';
    $svcJson = array_map(fn($s) => ['slug' => $s['slug'], 't' => $s['title'], 'c' => $s['category'] ?: 'Layanan', 'p' => $s['price_text'], 'w' => $s['duration'], 'd' => mb_substr($s['summary'] ?? '', 0, 140)], array_slice($all, 0, 4000));
    echo '<script id="svc-data" type="application/json">' . json_encode($svcJson, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>';
    echo '<noscript><p class="infobox amber">Pencarian instan butuh JavaScript — daftar di atas tetap bisa diklik.</p></noscript>';
    echo '</div></section>';
}
function view_service(string $slug): void {
    $s = data_one('services', $slug);
    if (!$s) http404('Layanan tidak tersedia.');
    $cats = service_categories();
    $related = svc_related(($s['category'] ?? '') ?: 'Layanan', $slug, 8);
    page_start($s['title'] . ' — Biaya, Syarat & Proses | Argolink', mb_substr($s['summary'] ?? $s['meta_desc'] ?? '', 0, 155));
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><a href="/layanan">Layanan</a><span class="sep">/</span><b>' . e($s['title']) . '</b></div>' .
        '<h1>' . e($s['title']) . '</h1>' .
        '<p class="lead">' . e($s['summary'] ?: $s['meta_desc']) . '</p>' .
        '<div class="price-hero">' .
        '<div class="pill">Biaya jasa<b>' . e($s['price_text'] ?: 'Konsultasi gratis') . '</b></div>' .
        '<div class="pill">Estimasi waktu<b>' . e($s['duration'] ?: '1–14 hari kerja') . '</b></div>' .
        '<div class="pill">Instansi<b>' . e($s['instansi'] ?: 'Kanal resmi pemerintah') . '</b></div>' .
        '<div class="pill">Garansi<b>Uang kembali bila gagal</b></div></div>' .
        '<div style="display:flex;gap:12px;margin-top:26px;flex-wrap:wrap"><a class="btn btn-primary" target="_blank" rel="noopener" href="' . e(wa_link('Halo Argolink, saya mau urus: ' . $s['title'])) . '">Urus via WhatsApp</a><a class="btn btn-light" href="/kalkulator">Hitung Biaya →</a><a class="btn btn-light" href="/konsultasi">Form Konsultasi</a></div></div></section>';
    echo '<section class="section"><div class="container"><div class="content-shell">';
    $about = json_dec_field($s['about']);
    if ($about) { echo '<h2>Tentang Layanan Ini</h2>'; foreach ($about as $p) echo '<p>' . e($p) . '</p>'; }
    if ($s['legal']) echo '<div class="infobox">⚖️ <b>Dasar hukum:</b> ' . e($s['legal']) . '</div>';
    $ben = json_dec_field($s['benefits']);
    if ($ben) { echo '<h2>Yang Anda Dapatkan</h2><ul>'; foreach ($ben as $b) echo '<li>' . e($b) . '</li>'; echo '</ul>'; }
    $req = json_dec_field($s['requirements']);
    if ($req) { echo '<h2>Persyaratan Dokumen</h2><ul>'; foreach ($req as $b) echo '<li>' . e($b) . '</li>'; echo '</ul><div class="infobox amber">📄 Dokumen dapat difoto/scan — proses sepenuhnya online.</div>'; }
    $proc = json_dec_field($s['process']);
    if ($proc) { echo '<h2>Proses Pengurusan</h2><ol class="timeline" style="list-style:none;padding-left:34px;position:relative">'; foreach ($proc as $b) echo '<li><span>' . e($b) . '</span></li>'; echo '</ol>'; }
    echo render_sections($s['extra']);
    $faqs = json_dec_field($s['faqs']);
    if ($faqs) { echo '<h2>Pertanyaan yang Sering Diajukan</h2>'; echo faq_details($s['faqs']); }
    echo '</div>';
    /* FIX: sebelumnya label "Kode lain" (salah) — ini halaman layanan, bukan KBLI */
    if ($related) {
        echo '<div style="margin-top:30px"><h3 style="margin-bottom:16px">Layanan lain di kategori ' . e($s['category'] ?: 'Layanan') . '</h3><div class="chips">';
        foreach ($related as $r) echo '<a class="chip-btn" href="/layanan/' . e($r['slug']) . '">' . e(mb_substr($r['title'], 0, 46)) . '</a>';
        echo '</div></div>';
    }
    echo '<div class="cross-links" style="display:flex;gap:14px;margin-top:30px;flex-wrap:wrap"><a class="btn btn-ghost" href="/layanan">← Katalog ' . number_format(data_count('services'),0,',','.') . ' Layanan</a><a class="btn btn-ghost" href="/kbli">Database KBLI 2025</a><a class="btn btn-ghost" href="/katalog">Kategori Layanan</a></div>';
    echo '</div></section>';
}

/* ============ KBLI ============ */
function view_kbli(): void {
    $secs = kbli_sections(); $n = data_count('kbli');
    $initial = array_slice(data_all('kbli'), 0, 120);
    $slim = array_map(fn($r) => ['k' => $r['kode'], 'n' => $r['judul'], 's' => $r['section'], 'slug' => $r['slug'], 'd' => $r['keywords']], data_all('kbli'));
    page_start('Database KBLI 2025 — ' . $n . ' Kode Penuh + Halaman Detail | Argolink',
        'KBLI 2025 resmi (Perka BPS No. 7 Tahun 2025): ' . $n . ' kode lengkap dengan deskripsi mencakup/tidak termasuk, per halaman. Cari kode usaha Anda.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>KBLI 2025</b></div>' .
        '<h1>Database <em class="acc">KBLI 2025</em> — ' . $n . ' Kode Penuh</h1>' .
        '<p class="lead">Edisi resmi berlaku: <b>Peraturan Kepala BPS No. 7 Tahun 2025</b> — ' . count($secs) . ' seksi (A–U), 87 golongan pokok, 519 subgolongan. Setiap kode punya halaman detail dengan deskripsi resmi.</p>' .
        '<p style="color:#9dc2b2;font-size:12.5px;margin-top:10px">Per sektor: ' . e(implode(' · ', array_map(fn($k, $v) => "$k $v", array_keys($secs), $secs))) . '</p></div></section>';
    echo '<section class="section"><div class="container"><div class="filter-bar">' .
        '<div class="search-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4-4"/></svg>' .
        '<input id="q" type="search" placeholder="Cari kode atau nama usaha… (mis. 56101, restoran, halal)" aria-label="Cari KBLI"></div>' .
        '<div class="chips" id="chips" role="group" aria-label="Filter sektor"></div>' .
        '<noscript><p class="infobox amber">Pencarian instan & filter sektor butuh JavaScript — 120 kode pertama tetap tampil di bawah.</p></noscript></div>' .
        '<div class="result-bar" id="count"></div><div class="kbli-grid" id="grid">';
    foreach ($initial as $r) echo '<a class="kbli-card" href="/kbli/' . e($r['slug']) . '"><span class="kode">' . e($r['kode']) . '</span><b>' . e($r['judul']) . '</b><span>' . e($r['section']) . ' → halaman detail</span></a>';
    echo '</div><div class="center" style="margin-top:26px"><button class="btn btn-ghost" id="more" style="display:none">Tampilkan lebih banyak ↓</button></div>' .
        '<div class="empty-state" id="empty" style="display:none"><b>Kode tidak ditemukan</b>Coba kata kunci lain — atau konsultasi gratis, tim kami bantu cari kode KBLI 2025 yang tepat untuk bisnis Anda.</div>' .
        '<div class="cross-links" style="display:flex;gap:14px;margin-top:26px;flex-wrap:wrap"><a class="btn btn-ghost" href="/kalkulator">Hitung Biaya Usaha →</a><a class="btn btn-primary" href="/konsultasi">Tanya Kode KBLI yang Tepat</a></div>';
    echo '<script id="kbli-data" type="application/json">' . json_encode(['s' => array_keys($secs), 'k' => $slim], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>';
    echo '</div></section>';
}
function view_kbli_detail(string $slug): void {
    $r = kbli_one($slug);
    if (!$r) http404('Kode KBLI tidak ditemukan.');
    [$prev, $next] = kbli_neighbors($r['kode']);
    $sibs = kbli_sibs((string)($r['section'] ?? ''), (string)$r['kode'], 8);
    page_start('KBLI ' . $r['kode'] . ' — ' . $r['judul'] . ' | KBLI 2025 Argolink',
        'KBLI ' . $r['kode'] . ' (' . $r['judul'] . '): klasifikasi, deskripsi mencakup & tidak termasuk, dan layanan pendampingan pengurusannya.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><a href="/kbli">KBLI 2025</a><span class="sep">/</span><b>' . e($r['kode']) . '</b></div>' .
        '<h1>KBLI <em class="acc">' . e($r['kode']) . '</em></h1><p class="lead" style="font-size:22px;color:#fff;font-family:var(--serif);font-weight:700">' . e($r['judul']) . '</p>' .
        '<div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap"><span class="badge">' . e($r['section']) . '</span><span class="badge">Golongan Pokok ' . e(substr($r['kode'], 0, 2)) . '</span></div></div></section>';
    echo '<section class="section"><div class="container"><div class="content-shell">' .
        '<div class="infobox">📋 <b>KBLI 2025 · Peraturan Kepala BPS No. 7 Tahun 2025</b> — edisi resmi yang berlaku.</div>';
    if ($r['mencakup']) echo '<h2>Mencakup</h2><p>' . e($r['mencakup']) . '</p>';
    if ($r['tidak']) echo '<h2>Tidak Termasuk</h2><p>' . e($r['tidak']) . '</p>';
    if ($r['keywords']) echo '<div class="infobox amber">🔑 <b>Kata kunci pencarian:</b> ' . e($r['keywords']) . '</div>';
    echo '<h2>Butuh izin berdasarkan KBLI ini?</h2><p>NIB, sertifikat standar, dan izin operasional ditentukan oleh kode KBLI usaha Anda. Tim Argolink bantu menentukan KBLI yang tepat + mengurus seluruh perizinannya.</p>' .
        '<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:14px"><a class="btn btn-primary" target="_blank" rel="noopener" href="' . e(wa_link('Halo Argolink, usaha saya KBLI ' . $r['kode'] . ' — ' . $r['judul'] . '. Mau tanya izin yang dibutuhkan.')) . '">Konsultasi KBLI ' . e($r['kode']) . ' via WhatsApp</a><a class="btn btn-ghost" href="/kalkulator">Hitung Biaya →</a><a class="btn btn-ghost" href="/konsultasi">Form Konsultasi</a></div></div>';
    echo '<div style="display:flex;justify-content:space-between;margin-top:22px;gap:12px;flex-wrap:wrap">';
    echo $prev ? '<a class="btn btn-ghost" href="/kbli/' . e($prev['slug']) . '">← ' . e($prev['kode']) . '</a>' : '<span></span>';
    echo $next ? '<a class="btn btn-ghost" href="/kbli/' . e($next['slug']) . '">' . e($next['kode']) . ' →</a>' : '<span></span>';
    echo '</div>';
    if ($sibs) echo '<div style="margin-top:26px"><h3 style="margin-bottom:14px">Kode lain di sektor ' . e($r['section']) . '</h3><div class="chips">';
    foreach ($sibs as $s) echo '<a class="chip-btn" href="/kbli/' . e($s['slug']) . '">' . e($s['kode']) . ' · ' . e(mb_substr($s['judul'], 0, 42)) . '</a>';
    echo '</div></div>';
    echo '<div class="cross-links" style="display:flex;gap:14px;margin-top:28px;flex-wrap:wrap"><a class="btn btn-ghost" href="/kbli">← Indeks ' . data_count('kbli') . ' Kode</a><a class="btn btn-ghost" href="/katalog">Katalog Layanan</a></div>';
    echo '</div></section>';
}

/* ============ POSTS (blog + panduan) ============ */
function view_posts(string $type): void {
    $all = array_values(array_filter(data_all('posts'), fn($p) => ($p['type'] ?? '') === $type));
    $t = $type === 'panduan' ? 'Panduan Perizinan' : 'Blog Perizinan Usaha';
    $d = $type === 'panduan' ? 'Tutorial langkah-demi-langkah mengurus izin, badan usaha, dan sertifikasi di Indonesia — gratis.' : 'Artikel, analisis, dan studi kasus perizinan usaha Indonesia — NIB, PT, Halal, BPOM, PPIU, pajak.';
    page_start($t . ' | Argolink', $d);
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>' . e($t) . '</b></div><h1>' . e($t) . '</h1><p class="lead">' . e($d) . '</p></div></section>' .
        '<section class="section"><div class="container"><div class="grid g3">';
    foreach ($all as $p) echo '<a class="card link" href="/' . ($type === 'panduan' ? 'panduan' : 'blog') . '/' . e($p['slug']) . '"><span class="badge badge-green" style="margin-bottom:12px">' . e($p['type']) . '</span><h3>' . e($p['title']) . '</h3><p>' . e(mb_substr($p['excerpt'] ?? '', 0, 130)) . '…</p><div class="meta"><span>📖 ' . e($p['read_min'] ?? '4') . ' menit baca</span></div></a>';
    echo '</div></div></section>';
}
function view_post(string $type, string $slug): void {
    $p = data_one('posts', $slug);
    if (!$p || ($p['type'] ?? '') !== $type) http404('Artikel tidak ditemukan.');
    page_start($p['title'] . ' | Argolink', mb_substr($p['excerpt'] ?? '', 0, 155));
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><a href="/' . $type . '">' . ($type === 'panduan' ? 'Panduan' : 'Blog') . '</a><span class="sep">/</span><b>' . e($p['title']) . '</b></div>' .
        '<h1>' . e($p['title']) . '</h1><p class="lead">' . e($p['excerpt'] ?? '') . '</p>' .
        '<p style="color:#9dc2b2;font-size:13px;margin-top:14px">📖 ' . e($p['read_min'] ?? '4') . ' menit baca · diperbarui ' . e($p['updated'] ?? '2026') . '</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell">' . render_sections($p['content']) .
        '<div class="infobox">💬 <b>Punya pertanyaan seputar artikel ini?</b> <a target="_blank" rel="noopener" href="' . e(wa_link('Halo, saya baca artikel: ' . $p['title'])) . '">Tanya konsultan via WhatsApp</a> — gratis.</div></div></div></section>';
}

/* ============ GLOSARIUM / BANDINGKAN / TESTIMONI / WILAYAH / JOBS ============ */
function view_glos(): void {
    $all = data_all('glossary');
    page_start('Glosarium Perizinan — ' . count($all) . ' Istilah Dijelaskan | Argolink', 'Apa itu NIB, OSS-RBA, SRL, PKP, AMDAL? Glosarium istilah perizinan & legalitas usaha Indonesia, dijelaskan singkat dan jelas.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Glosarium</b></div><h1>Glosarium <em class="acc">Perizinan</em> — ' . count($all) . ' Istilah</h1><p class="lead">Semua singkatan dan istilah dunia perizinan usaha Indonesia, dijelaskan satu-paragraf yang bisa langsung dipahami.</p></div></section><section class="section"><div class="container"><div class="grid g2">';
    foreach ($all as $g) echo '<div class="card rv"><h3>' . e($g['term']) . '</h3><p>' . e($g['definition']) . '</p>' . ($g['category'] ? '<div class="meta"><span class="badge badge-green">' . e($g['category']) . '</span></div>' : '') . '</div>';
    echo '</div></div></section>';
}
function view_compare(): void {
    $all = data_all('comparisons');
    page_start('Perbandingan Izin — X vs Y | Argolink', 'Beda PT vs CV, UKL-UPL vs AMDAL, ITAS vs ITAP? Perbandingan jelas: dasar hukum, biaya, waktu, dan kapan memilih yang mana.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Perbandingan</b></div><h1>Perbandingan <em class="acc">X vs Y</em></h1><p class="lead">' . count($all) . ' perbandingan izin & badan usaha paling sering dicari — biaya, waktu, syarat, dan rekomendasi.</p></div></section><section class="section"><div class="container"><div class="grid g3">';
    foreach ($all as $c) echo '<a class="card link" href="/bandingkan/' . e($c['slug']) . '"><h3>' . e($c['title']) . '</h3><p>' . e(mb_substr($c['summary'] ?? '', 0, 120)) . '…</p></a>';
    echo '</div></div></section>';
}
function view_compare_one(string $slug): void {
    $c = data_one('comparisons', $slug);
    if (!$c) http404('Perbandingan tidak ditemukan.');
    page_start($c['title'] . ' | Argolink', mb_substr($c['summary'] ?? '', 0, 155));
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><a href="/bandingkan">Perbandingan</a><span class="sep">/</span><b>' . e($c['title']) . '</b></div><h1>' . e($c['title']) . '</h1><p class="lead">' . e($c['summary'] ?? '') . '</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell">' . render_sections($c['content']) . '</div></div></section>';
}
function view_testimoni(): void {
    $all = data_all('testimonials');
    page_start('Testimoni Klien — 880+ Ulasan, Rating 4.9 | Argolink', 'Kisah nyata klien Argolink: travel umroh, kafe, tambang, klinik, PMI — izin dan sertifikasi selesai dengan garansi.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Testimoni</b></div><h1>Testimoni <em class="acc">Klien Kami</em></h1><p class="lead">Rating 4.9/5 dari 880+ ulasan. Semua cerita asli dari pemilik usaha yang kami dampingi.</p></div></section><section class="section"><div class="container"><div class="grid g3">';
    foreach ($all as $t) echo '<div class="quote rv"><div class="stars">★★★★★</div><p>“' . e(strip_tags($t['quote'] ?? '')) . '”</p><div class="who"><b>' . e($t['name'] ?? 'Klien') . '</b> · ' . e($t['source_page'] ?? '') . '</div></div>';
    echo '</div></div></section>';
}
function view_hubs(): void {
    $all = data_all('hubs');
    page_start('Layanan Perizinan di 38 Provinsi & Kota | Argolink', 'Tim Argolink menangani perizinan di seluruh Indonesia — pilih kota Anda untuk melihat layanan lokal: NIB, PT, Halal, PBG, dan lainnya.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Wilayah</b></div><h1>Layanan di <em class="acc">38 Provinsi</em> &amp; Kota Besar</h1><p class="lead">' . count($all) . ' wilayah layanan — pendampingan online + kunjungan lokasi bila diperlukan.</p></div></section><section class="section"><div class="container"><div class="kbli-grid">';
    foreach ($all as $h) echo '<a class="kbli-card" href="/wilayah/' . e($h['slug']) . '"><span class="kode">' . e($h['province'] ?? 'Indonesia') . '</span><b>' . e($h['city'] ?: $h['title']) . '</b><span>→ layanan wilayah ini</span></a>';
    echo '</div></div></section>';
}
function view_hub(string $slug): void {
    $h = data_one('hubs', $slug);
    if (!$h) http404('Wilayah tidak ditemukan.');
    page_start('Layanan Perizinan di ' . ($h['city'] ?: $h['title']) . ' | Argolink', 'Pendirian PT, NIB, sertifikasi halal, PBG dan lainnya di ' . ($h['city'] ?: $h['title']) . ' — dikerjakan tim Argolink, garansi uang kembali.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><a href="/wilayah">Wilayah</a><span class="sep">/</span><b>' . e($h['city'] ?: $h['title']) . '</b></div><h1>Perizinan Usaha di <em class="acc">' . e($h['city'] ?: $h['title']) . '</em></h1><p class="lead">' . e($h['province'] ?? '') . ' — layanan penuh dengan garansi.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell">' . render_sections($h['content']) . '</div><div style="margin-top:26px"><a class="btn btn-primary" target="_blank" rel="noopener" href="' . e(wa_link('Halo Argolink, saya usaha di ' . ($h['city'] ?: $h['title']) . ', mau konsultasi perizinan.')) . '">Konsultasi Wilayah Ini via WhatsApp</a></div></div></section>';
}
function view_jobs(): void {
    $all = data_all('jobs');
    page_start('Lowongan Kerja di Argolink | Argolink', 'Gabung tim Argolink — posisi terbuka untuk konsultan perizinan, digital marketing, dan operasional.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Karier</b></div><h1>Berkarier di <em class="acc">Argolink</em></h1><p class="lead">' . count($all) . ' posisi terbuka — bantu ribuan usaha Indonesia jadi legal dan resmi.</p></div></section><section class="section"><div class="container"><div class="grid g2">';
    foreach ($all as $j) echo '<div class="card rv"><span class="badge badge-gold" style="margin-bottom:12px">' . e($j['kind'] ?? 'Full-time') . '</span><h3>' . e($j['title']) . '</h3>' . render_sections($j['content']) . '</div>';
    echo '</div></div></section>';
}

/* ============ ROUTER ============ */
$routes = [
    '/' => 'view_home',
    '/layanan' => 'view_services',
    '/kbli' => 'view_kbli',
    '/blog' => fn() => view_posts('blog'),
    '/panduan' => fn() => view_posts('panduan'),
    '/glosarium' => 'view_glos',
    '/bandingkan' => 'view_compare',
    '/testimoni' => 'view_testimoni',
    '/wilayah' => 'view_hubs',
    '/lowongan-kerja' => 'view_jobs',
];
if (isset($routes[$path])) {
    call_user_func($routes[$path]);
    exit;
}
if (count($segments) >= 2) {
    [$a, $b] = [$segments[0], implode('/', array_slice($segments, 1))];
    switch ($a) {
        case 'layanan': view_service($b); exit;
        case 'kbli': view_kbli_detail($b); exit;
        case 'blog': view_post('blog', $b); exit;
        case 'panduan': view_post('panduan', $b); exit;
        case 'glosarium': view_glos_one($b); exit;
        case 'bandingkan': view_compare_one($b); exit;
        case 'wilayah': view_hub($b); exit;
        case 'lowongan-kerja': view_job_one($b); exit;
    }
}
/* halaman statis & spesial */
/* FIX KRITIS: sebelumnya tanpa exit — special_page() hanya 'return', sehingga router
   lanjut ke http404() dan MENEMPEL halaman 404 + DOCTYPE + nav + footer ganda di
   akhir SETIAP halaman spesial/statis (kalkulator, faq, tentang, pages, dll.).
   Bila special_page selesai normal, halaman sudah selesai dirender → exit. */
special_page($path, $segments);
exit;
http404();
