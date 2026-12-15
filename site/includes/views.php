<?php
/* Halaman spesial & statis generik + sitemap */
function view_glos_one(string $slug): void {
    $g = data_one('glossary', $slug);
    if (!$g) http404('Istilah tidak ditemukan.');
    page_start($g['term'] . ' adalah… | Glosarium Argolink', 'Pengertian ' . $g['term'] . ': ' . mb_substr($g['definition'], 0, 140));
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><a href="/glosarium">Glosarium</a><span class="sep">/</span><b>' . e($g['term']) . '</b></div>' .
        '<h1>Apa itu <em class="acc">' . e($g['term']) . '</em>?</h1><p class="lead">' . e($g['definition']) . '</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell">' . render_sections($g['content'] ?? '') .
        '<div class="cross-links" style="display:flex;gap:14px;flex-wrap:wrap"><a class="btn btn-ghost" href="/glosarium">← Semua istilah</a><a class="btn btn-primary" href="/konsultasi">Tanya Konsultan</a></div></div></div></section>';
}
function view_job_one(string $slug): void {
    $j = data_one('jobs', $slug);
    if (!$j) http404('Lowongan tidak ditemukan.');
    page_start('Lowongan: ' . $j['title'] . ' | Argolink', 'Posisi ' . $j['title'] . ' di Argolink — ' . ($j['kind'] ?? 'full-time') . '. Cara melamar & kualifikasi.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><a href="/lowongan-kerja">Karier</a><span class="sep">/</span><b>' . e($j['title']) . '</b></div><h1>' . e($j['title']) . '</h1></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell">' . render_sections($j['content']) .
        '<a class="btn btn-primary" target="_blank" rel="noopener" href="' . e(wa_link('Halo, saya mau lamar posisi ' . $j['title'])) . '">Lamar via WhatsApp</a></div></div></section>';
}

/* ---------- halaman spesial ---------- */
function special_page(string $path, array $seg): void {
    switch ($path) {
        case '/kalkulator': calc_page(); return;
        case '/kalkulator-pajak': tax_page(); return;
        case '/cek-izin': cek_izin_page(); return;
        case '/cek-dokumen': cek_dokumen_page(); return;
        case '/konsultasi': konsultasi_page(); return;
        case '/kalender-kepatuhan': kalender_page(); return;
        case '/biaya': biaya_page(); return;
        case '/katalog': katalog_page(); return;
        case '/industri': industri_page(); return;
        case '/faq': faq_page(); return;
        case '/tentang': tentang_page(); return;
        case '/kontak': kontak_page(); return;
        case '/sitemap.xml': sitemap_xml(); return;
        case '/robots.txt':
            /* FIX: router kini menguasai robots.txt juga — bila .htaccess/Nginx
               tidak memetakan robots.txt → robots.php, SEO tidak pincang */
            require_once __DIR__ . '/../robots.php';
            return;
        case '/llms.txt': llms_txt(); return;
        case '/roadmap': roadmap_page(); return;
    }
    /* fallback generik: tabel pages (semua halaman statis hasil scrape) */
    $slug = trim($path, '/');
    /* FIX: alias URL lama → 301 redirect ke slug aktual di tabel pages
       (sebelumnya /syarat-ketentuan selalu 404 karena slug aktualnya 'syarat') */
    $aliases = ['syarat-ketentuan' => 'syarat', 'panduan-harga' => 'paket', 'paket-harga' => 'paket', 'layanan-paket' => 'paket-usaha'];
    if (isset($aliases[$slug])) {
        header('Location: /' . $aliases[$slug], true, 301);
        exit;
    }
    $p = data_one('pages', $slug);
    if (!$p) http404('Halaman tidak ditemukan: ' . $slug);
    page_start(($p['title'] ?: $p['h1']) . ' | Argolink', mb_substr($p['meta_desc'] ?? '', 0, 155));
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>' . e($p['h1'] ?: $p['title']) . '</b></div>' .
        '<h1>' . e($p['h1'] ?: $p['title']) . '</h1>' . ($p['meta_desc'] ? '<p class="lead">' . e($p['meta_desc']) . '</p>' : '') . '</div></section>' .
        '<section class="section"><div class="container"><div class="content-shell">' . render_sections($p['sections']) .
        '<div class="infobox">💬 <b>Butuh bantuan langsung?</b> <a target="_blank" rel="noopener" href="' . e(wa_link('Halo Argolink, saya baca halaman ' . ($p['h1'] ?: $p['title']))) . '">Chat konsultan kami</a> — gratis 15 menit.</div>' .
        '<div class="cross-links" style="display:flex;gap:14px;flex-wrap:wrap"><a class="btn btn-ghost" href="/layanan">Katalog Layanan</a><a class="btn btn-ghost" href="/kbli">Database KBLI</a><a class="btn btn-primary" href="/konsultasi">Konsultasi Gratis</a></div></div></div></section>';
}

function calc_page(): void {
    page_start('Kalkulator Biaya Usaha — Hitung Estimasi Perizinan & Pajak | Argolink',
        'Hitung estimasi biaya pendirian usaha, NIB, dan pajak (PPh Final UMKM 0,5%) langsung di sini — gratis.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Kalkulator</b></div>' .
        '<h1>Kalkulator <em class="acc">Biaya Usaha</em></h1><p class="lead">Estimasi biaya perizinan + pajak tahun pertama. Transparan, langsung, tanpa biaya.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell"><h2 style="margin-top:0">Simulasi biaya legalitas tahun pertama</h2>' .
        '<form id="calc"><div class="f-grid">' .
        '<div><label for="ck">Kode KBLI utama *</label><input id="ck" name="kbli" required placeholder="cth: 56101"></div>' .
        '<div><label for="co">Omzet tahunan (Rp) *</label><input id="co" name="omzet" required placeholder="cth: 240000000"></div>' .
        '<div><label for="cb">Bentuk usaha</label><select id="cb" name="badan"><option value="umkm">Perorangan / UMKM</option><option value="cv">CV</option><option value="pt">PT / PMA</option></select></div>' .
        '<div class="full"><button class="btn btn-primary">Hitung Estimasi →</button></div></div></form>' .
        '<div id="calc-out" style="margin-top:20px"></div>' .
        '<div class="infobox amber">ℹ️ Angka = estimasi indikatif komponen umum. Biaya resmi instansi & kebutuhan khusus lokasi bisa berbeda — <b>konsultasi gratis</b> untuk angka pasti.</div></div></div></section>';
}
function tax_page(): void {
    page_start('Kalkulator PPh 21 — Simulasi Pajak Gaji Pegawai | Argolink',
        'Simulasi PPh 21 pegawai: tarif progresif UU HPP, PTKP, biaya jabatan. Gratis & instan.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Kalkulator Pajak</b></div>' .
        '<h1>Kalkulator <em class="acc">PPh 21 Pegawai</em></h1><p class="lead">Simulasi tarif progresif UU HPP (Pasal 17) — bruto, biaya jabatan, PTKP, hingga pajak terutang.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell"><h2 style="margin-top:0">Masukkan data gaji</h2>' .
        '<form id="tax-calc"><div class="f-grid">' .
        '<div><label for="tg">Gaji bruto / bulan (Rp) *</label><input id="tg" name="gaji" required placeholder="cth: 8500000"></div>' .
        '<div><label for="ts">Status PTKP *</label><select id="ts" name="status"><option value="TK0">TK/0 — belum kawin</option><option value="TK1">TK/1</option><option value="TK2">TK/2</option><option value="TK3">TK/3</option><option value="K0">K/0 — kawin</option><option value="K1">K/1</option><option value="K2">K/2</option><option value="K3">K/3</option></select></div>' .
        '<div class="full"><button class="btn btn-primary">Hitung PPh 21 →</button></div></div></form>' .
        '<div id="tax-out" style="margin-top:20px"></div></div></div></section>';
}
function cek_izin_page(): void {
    page_start('Cek Izin Usaha dengan AI — 60 Detik | Argolink', 'Jawab 4 pertanyaan, dapatkan rekomendasi izin & badan usaha yang cocok untuk bisnis Anda — hasilnya langsung ke WhatsApp.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Cek Izin</b></div>' .
        '<h1>Cek Izin dengan <em class="acc">AI Argolink</em> — 60 Detik</h1><p class="lead">Jawab 4 pertanyaan singkat. Rekomendasi izin + KBLI + badan usaha yang tepat, langsung dikirim ke WhatsApp Anda.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell"><h2 style="margin-top:0">Mulai pemeriksaan</h2>' .
        '<form id="cek"><div class="f-grid">' .
        '<div><label for="c1">Bidang usaha *</label><select id="c1" name="bidang"><option>Kuliner / F&B</option><option>Perdagangan / Retail</option><option>Travel / Umrah-Haji</option><option>Jasa / Konsultasi</option><option>Konstruksi / Properti</option><option>Manufaktur</option><option>Kesehatan / Klinik</option><option>Tambang / Energi</option><option>Pendidikan</option><option>Lainnya</option></select></div>' .
        '<div><label for="c2">Sudah punya badan usaha?</label><select id="c2" name="badan"><option>Belum sama sekali</option><option>Sudah perorangan (NIB)</option><option>Sudah CV</option><option>Sudah PT</option></select></div>' .
        '<div><label for="c3">Target pasar</label><select id="c3" name="pasar"><option>Lokal / satu kota</option><option>Multi kota / nasional</option><option>Ekspor / luar negeri</option></select></div>' .
        '<div><label for="c4">Nomor WhatsApp *</label><input id="c4" name="wa" required placeholder="0812…"></div>' .
        '<div class="full"><button class="btn btn-primary">Kirim & Lihat Rekomendasi →</button></div></div></form>' .
        '<div id="cek-out" style="margin-top:18px"></div>' .
        '<script>(function(){var f=document.getElementById("cek");f.addEventListener("submit",function(e){e.preventDefault();' .
        'var d=new FormData(f);var msg="Halo Argolink! Hasil Cek Izin AI:\\n• Bidang: "+d.get("bidang")+"\\n• Badan usaha: "+d.get("badan")+"\\n• Pasar: "+d.get("pasar")+"\\n• Kontak: "+d.get("wa")+"\\n\\nMohon rekomendasi izin & KBLI yang tepat ya.";'.
        'document.getElementById("cek-out").innerHTML="<div class=\'form-ok\'>✅ Jawaban tersimpan. Lanjutkan ke WhatsApp untuk menerima rekomendasi izin dari konsultan kami (gratis 15 menit).</div><div style=\'margin-top:14px\'><a class=\'btn btn-wa\' target=\'_blank\' rel=\'noopener\' href=\'https://wa.me/' . CONTACT_WA . '?text="+encodeURIComponent(msg)+"\'>Buka WhatsApp dengan Jawaban Saya →</a></div>";});})();</script>' .
        '</div></div></section>';
}
function cek_dokumen_page(): void {
    page_start('AI Cek Dokumen — Foto Langsung Diperiksa | Argolink', 'Kirim foto dokumen perizinan Anda via WhatsApp — tim Argolink periksa kelengkapan & validitasnya gratis.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Cek Dokumen</b></div>' .
        '<h1>AI Cek <em class="acc">Dokumen</em> — Foto Langsung Diperiksa</h1><p class="lead">Tidak yakin dokumen perizinan Anda lengkap & masih berlaku? Foto saja — kami periksa gratis.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell"><h2 style="margin-top:0">Cara pakai</h2><ol class="timeline"><li>Foto dokumen (NIB, sertifikat standar, izin, akta — satu atau semuanya).</li><li>Kirim via WhatsApp ke ' . e(CONTACT_PHONE) . '.</li><li>Tim kami periksa kelengkapan, masa berlaku & potensi masalah.</li><li>Hasil pemeriksaan + rekomendasi dikirim balik, gratis.</li></ol>' .
        '<a class="btn btn-wa" target="_blank" rel="noopener" href="' . e(wa_link('Halo Argolink, saya mau cek dokumen perizinan saya.')) . '">Kirim Dokumen via WhatsApp →</a></div></div></section>';
}
function konsultasi_page(): void {
    $sent = isset($_GET['ok']);
    page_start('Konsultasi Gratis 15 Menit — Balas Cepat | Argolink', 'Konsultasi perizinan gratis 15 menit dengan konsultan senior Argolink. Via WhatsApp — tanpa biaya, tanpa komitmen.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Konsultasi</b></div>' .
        '<h1>Konsultasi <em class="acc">Gratis</em> — Balas Cepat</h1><p class="lead">15 menit langsung dengan konsultan senior: pilih KBLI, badan usaha, estimasi biaya & waktu. Tanpa biaya, tanpa komitmen.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell" style="max-width:720px;margin:0 auto">';
    if ($sent) {
        echo '<div class="form-ok">✅ Data tersimpan! Satu langkah lagi — kirim ke WhatsApp agar konsultan kami segera merespons (biasanya &lt; 5 menit di jam kerja).</div>' .
            '<div class="center" style="margin-top:16px"><a class="btn btn-wa" id="wa-continue" target="_blank" rel="noopener" href="#">Buka WhatsApp Sekarang →</a></div>' .
            '<script>(function(){var p=new URLSearchParams(location.search);var msg="Halo Argolink! Saya mendaftar konsultasi gratis:\\n• Nama: "+(p.get("nama")||"-")+"\\n• WA: "+(p.get("wa")||"-")+"\\n• Bidang: "+(p.get("bidang")||"-")+"\\n• Kebutuhan: "+(p.get("kebutuhan")||"-")+"\\n• Catatan: "+(p.get("pesan")||"-");document.getElementById("wa-continue").href="https://wa.me/' . CONTACT_WA . '?text="+encodeURIComponent(msg);})();</script>';
    } else {
        echo '<h2 style="margin-top:0">Form Pendaftaran</h2>' .
            '<form action="/konsultasi" method="get"><div class="f-grid">' .
            '<div><label for="kn">Nama Lengkap *</label><input id="kn" name="nama" required></div>' .
            '<div><label for="kw">Nomor WhatsApp *</label><input id="kw" name="wa" required placeholder="0812…"></div>' .
            '<div><label for="kb">Bidang usaha</label><select id="kb" name="bidang"><option>Kuliner & F&B</option><option>Perdagangan & Retail</option><option>Travel & Umrah-Haji</option><option>Konstruksi & Properti</option><option>Manufaktur</option><option>Kesehatan & Klinik</option><option>Tambang & Energi</option><option>Jasa & Lainnya</option></select></div>' .
            '<div><label for="kk">Kebutuhan utama</label><select id="kk" name="kebutuhan"><option>Belum yakin / konsultasi dulu</option><option>NIB & KBLI</option><option>Pendirian badan usaha (PT/CV/PMA)</option><option>Sertifikasi Halal / BPOM / SNI</option><option>PPIU / PIHK</option><option>Perpajakan (NPWP, PKP, Coretax)</option><option>Izin lokasi / PBG / lingkungan</option></select></div>' .
            '<div class="full"><label for="kp">Ceritakan usaha Anda <small>(opsional)</small></label><textarea id="kp" name="pesan" rows="4"></textarea></div>' .
            '<div class="full"><button class="btn btn-primary" style="width:100%;justify-content:center">Daftar Konsultasi Gratis →</button></div>' .
            '</div></form>' .
            '<p class="safe" style="text-align:center;font-size:12px;color:#6b7f74;margin-top:14px">🔒 Data aman. Form ini membuka WhatsApp — Anda penuh kendali sebelum pesan terkirim. Lebih suka email? ✉ <a href="mailto:' . CONTACT_EMAIL . '">' . e(CONTACT_EMAIL) . '</a></p>';
    }
    echo '</div></div></section>';
}
function kalender_page(): void {
    page_start('Kalender Kepatuhan — Deadline Pajak & Laporan | Argolink', 'Deadline kepatuhan bulanan & tahunan usaha Indonesia: PPh 21, PPN, PPh Final UMKM, SPT tahunan — plus tips tidak kena sanksi.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Kalender Kepatuhan</b></div>' .
        '<h1>Kalender <em class="acc">Kepatuhan</em> Usaha</h1><p class="lead">Deadline pajak & laporan yang wajib Anda patuhi setiap bulan/tahun — rapi di satu halaman.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell"><h2 style="margin-top:0">Bulanan (masa berikutnya)</h2><table><thead><tr><th>Kewajiban</th><th>Deadline</th><th>Berlaku untuk</th></tr></thead><tbody>' .
        '<tr><td>PPh 21 (setor)</td><td><b>Tanggal 15</b> bulan berikutnya</td><td>Pemotong gaji pegawai</td></tr>' .
        '<tr><td>PPh Final UMKM 0,5% (setor)</td><td><b>Tanggal 15</b> bulan berikutnya</td><td>Usaha omzet &lt; 4,8 M/tahun</td></tr>' .
        '<tr><td>PPh 22 / 23 / 4(2) (setor)</td><td><b>Tanggal 10</b> bulan berikutnya</td><td>Sesuai jenis transaksi</td></tr>' .
        '<tr><td>PPN (setor)</td><td><b>Akhir bulan</b> berikutnya</td><td>PKP</td></tr>' .
        '<tr><td>SPT Masa PPN (lapor)</td><td><b>Akhir bulan</b> berikutnya</td><td>PKP</td></tr></tbody></table>' .
        '<h2>Tahunan</h2><table><thead><tr><th>Kewajiban</th><th>Deadline</th><th>Berlaku untuk</th></tr></thead><tbody>' .
        '<tr><td>SPT Tahunan PPh Orang Pribadi</td><td><b>31 Maret</b></td><td>OP & pegawai</td></tr>' .
        '<tr><td>SPT Tahunan PPh Badan</td><td><b>30 April</b></td><td>PT, CV, dll.</td></tr>' .
        '<tr><td>Laporan tahunan OSS-RBA & KBLI</td><td><b>Sebelum 31 Desember</b> (perizinan berusaha)</td><td>Badan usaha</td></tr></tbody></table>' .
        '<div class="infobox amber">⚠️ Sanksi keterlambatan: denda administratif (mis. PPh Rp 100.000/masa, PPN Rp 100.000/masa) + bunga per bulan. Tanggal dapat berubah lewat kanal resmi DJP — selalu konfirmasi ke <a href="/kanal-resmi">kanal resmi</a>.</div>' .
        '<div class="infobox">🗓️ Ingin deadline ini diingatkan? <a target="_blank" rel="noopener" href="' . e(wa_link('Halo Argolink, saya mau ikut program pengingat deadline kepatuhan (Kepatuhan Pro).')) . '">Tanya Kepatuhan Pro via WhatsApp</a>.</div></div></div></section>';
}
function biaya_page(): void {
    $priced = svc_priced(); /* FIX: query slim + urut harga di SQL, bukan load semua kolom */
    $cats = [];
    foreach ($priced as $s) $cats[$s['category'] ?: 'Layanan'][] = $s;
    page_start('Daftar Biaya Layanan — Harga Transparan | Argolink', 'Daftar harga jasa pengurusan perizinan & sertifikasi Argolink — transparan, mulai dari ratusan ribu rupiah, garansi uang kembali.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Daftar Biaya</b></div>' .
        '<h1>Daftar Biaya <em class="acc">Transparan</em></h1><p class="lead">' . number_format(count($priced),0,',','.') . ' layanan dengan harga jelas — tanpa biaya tersembunyi. Urut dari termurah.</p></div></section>' .
        '<section class="section"><div class="container">';
    foreach ($cats as $cat => $items) {
        echo '<h2 style="margin:26px 0 14px">' . e($cat) . '</h2><div class="kbli-grid">';
        foreach ($items as $s) echo '<a class="kbli-card" href="/layanan/' . e($s['slug']) . '"><span class="kode">' . e($s['price_text']) . '</span><b>' . e($s['title']) . '</b><span>' . e($s['duration'] ?: 'estimasi cepat') . ' → detail</span></a>';
        echo '</div>';
    }
    echo '<div class="infobox" style="margin-top:26px">💰 Harga = biaya jasa Argolink (biaya resmi instansi/penyewaan alamat dihitung terpisah bila ada). Belum tercantum? <a target="_blank" rel="noopener" href="' . e(wa_link('Halo, mau tanya biaya layanan.')) . '">Tanya via WhatsApp</a>.</div>';
    echo '</div></section>';
}
function katalog_page(): void {
    $cats = service_categories();
    page_start('Kategori Layanan — ' . count($cats) . ' Jalur Perizinan | Argolink', 'Semua kategori layanan Argolink: perizinan, badan usaha, sertifikasi, perpajakan, kerja luar negeri, dan lainnya.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Katalog</b></div>' .
        '<h1>Katalog <em class="acc">' . count($cats) . ' Kategori</em></h1><p class="lead">Jelajahi layanan per kategori — dari pendirian badan usaha sampai sertifikasi internasional.</p></div></section>' .
        '<section class="section"><div class="container"><div class="grid g3">';
    foreach ($cats as $c) echo '<a class="card link" href="/layanan?kategori=' . urlencode($c['name']) . '"><div class="ico">🗂️</div><h3>' . e($c['name']) . '</h3><p>' . number_format($c['n'],0,',','.') . ' layanan</p></a>';
    echo '</div></div></section>';
}
function industri_page(): void {
    $inds = svc_industri(); /* FIX: query LIKE di SQL, bukan load seluruh tabel */
    page_start('Perizinan Per Industri — Kuliner, Tambang, Kesehatan | Argolink', 'Peta izin per industri: kuliner F&B, tambang & energi, kesehatan, konstruksi, logistik, pendidikan, dan lainnya.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Industri</b></div>' .
        '<h1>Perizinan per <em class="acc">Industri</em></h1><p class="lead">Setiap industri punya kombinasi izin berbeda — kami petakan yang paling sering dicari.</p></div></section>' .
        '<section class="section"><div class="container"><div class="grid g3">';
    foreach ($inds as $s) echo '<a class="card link" href="/layanan/' . e($s['slug']) . '"><h3>' . e($s['title']) . '</h3><p>' . e(mb_substr($s['summary'] ?? '', 0, 110)) . '…</p></a>';
    echo '</div></div></section>';
}
function faq_page(): void {
    $faqs = data_all('faqs');
    $cats = [];
    foreach ($faqs as $f) $cats[$f['category'] ?: 'Umum'][] = $f;
    page_start('FAQ — Pertanyaan Seputar Perizinan | Argolink', 'Jawaban atas pertanyaan paling sering: biaya, waktu, garansi, proses, dokumen — seputar perizinan & sertifikasi usaha di Argolink.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>FAQ</b></div>' .
        '<h1>Pertanyaan yang <em class="acc">Sering Diajukan</em></h1><p class="lead">' . count($faqs) . ' jawaban ringkas. Tidak ketemu? Tanya langsung — gratis.</p></div></section>' .
        '<section class="section"><div class="container" style="max-width:860px">';
    foreach ($cats as $cat => $items) {
        echo '<h2 style="margin:22px 0 14px">' . e($cat) . '</h2>';
        foreach ($items as $f) echo '<details class="acc"><summary>' . e($f['question']) . '</summary><div class="acc-body">' . e($f['answer']) . '</div></details>';
    }
    echo '<div class="infobox" style="margin-top:24px">💬 Masih ada yang mengganjal? <a target="_blank" rel="noopener" href="' . e(wa_link()) . '">Chat konsultan kami</a> — gratis 15 menit.</div></div></section>';
}
function tentang_page(): void {
    $p = data_one('pages', 'tentang-kami');
    page_start('Tentang Argolink — PT Arofah Global Sistem Link | Argolink', 'Kenali Argolink (PT Arofah Global Sistem Link): misi, tim, angka, dan komitmen — platform perizinan terlengkap Indonesia.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Tentang Kami</b></div>' .
        '<h1>Tentang <em class="acc">Argolink</em></h1><p class="lead">PT Arofah Global Sistem Link — NIB 2503250053856 · KBLI 79121 &amp; 79122. Platform perizinan terlengkap Indonesia.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell">' .
        ($p ? render_sections($p['sections']) : '') .
        '<h2>Argolink dalam angka</h2><div class="stats" style="margin-top:16px">' .
        '<div><b>3.899+</b><span>perizinan selesai</span></div><div><b>1.247+</b><span>klien dilayani</span></div><div><b>4.9/5</b><span>rating 880+ ulasan</span></div><div><b>38</b><span>provinsi terjangkau</span></div><div><b>17</b><span>negara tujuan PMI/travel</span></div></div>' .
        '<h2>Komitmen kami</h2><ul><li><b>Garansi uang kembali</b> — izin gagal terbit karena proses kami? Uang jasa kembali penuh.</li><li><b>Kanal resmi</b> — semua dokumen diterbitkan lewat sistem pemerintah (OSS-RBA, Kemenkumham, BPOM, Kemenag, dsb.), valid & terverifikasi.</li><li><b>Transparansi harga</b> — daftar biaya terbuka di <a href="/biaya">halaman biaya</a>, tanpa biaya tersembunyi.</li><li><b>Dampingan hulu-hilir</b> — dari konsultasi awal, pendirian, perizinan, sampai kepatuhan bulanan.</li></ul>' .
        '<div class="cross-links" style="display:flex;gap:14px;flex-wrap:wrap"><a class="btn btn-primary" href="/konsultasi">Konsultasi Gratis</a><a class="btn btn-ghost" href="/kontak">Hubungi Kami</a></div></div></div></section>';
}
function kontak_page(): void {
    page_start('Kontak Argolink — WhatsApp ' . CONTACT_PHONE . ' | Argolink', 'Hubungi Argolink: WhatsApp ' . CONTACT_PHONE . ', email ' . CONTACT_EMAIL . '. Konsultan siaga 24/7.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Kontak</b></div>' .
        '<h1>Hubungi <em class="acc">Kami</em></h1><p class="lead">' . e(CONTACT_JAM) . '</p></div></section>' .
        '<section class="section"><div class="container"><div class="grid g2">' .
        '<div class="card"><h3>💬 WhatsApp — tercepat</h3><p>Respon rata-rata di bawah 5 menit di jam kerja.</p><a class="btn btn-wa" style="margin-top:12px" target="_blank" rel="noopener" href="' . e(wa_link()) . '">' . e(CONTACT_PHONE) . '</a></div>' .
        '<div class="card"><h3>✉ Email</h3><p>Untuk proposal, kerja sama & kebutuhan korporat.</p><a class="btn btn-ghost" style="margin-top:12px" href="mailto:' . CONTACT_EMAIL . '">' . e(CONTACT_EMAIL) . '</a></div>' .
        '<div class="card"><h3>🏢 Legalitas & Alamat</h3><p>' . e(CONTACT_ADDR) . '<br>' . e(CONTACT_JAM) . '</p></div>' .
        '<div class="card"><h3>📱 Sosial media</h3><p style="display:flex;gap:14px;flex-wrap:wrap"><a href="' . e(SOC_IG) . '">Instagram</a> · <a href="' . e(SOC_TT) . '">TikTok</a> · <a href="' . e(SOC_LI) . '">LinkedIn</a> · <a href="' . e(SOC_YT) . '">YouTube</a></p></div>' .
        '</div><div class="content-shell" style="margin-top:26px"><h2 style="margin-top:0">Form cepat</h2>' .
        '<form action="/konsultasi" method="get"><div class="f-grid">' .
        '<div><label for="kn2">Nama</label><input id="kn2" name="nama" required></div>' .
        '<div><label for="kw2">WhatsApp</label><input id="kw2" name="wa" required></div>' .
        '<div class="full"><label for="kp2">Pesan</label><textarea id="kp2" name="pesan" rows="3"></textarea></div>' .
        '<div class="full"><button class="btn btn-primary">Kirim →</button></div></div></form></div></div></section>';
}
function llms_txt(): void {
    /* llms.txt — ringkasan situs untuk agen AI (janji fitur README v3.2.0,
       sebelumnya hilang saat pembersihan repo) */
    header('Content-Type: text/plain; charset=utf-8');
    $nSvc = data_count('services'); $nKbli = data_count('kbli');
    echo '# Argolink — PT Arofah Global Sistem Link' . "\n\n";
    echo '> Pusat akreditasi & sertifikasi PPIU PIHK Indonesia (PASTI): perizinan usaha, ' .
        number_format($nSvc,0,',','.') . '+ layanan orderable, database ' . number_format($nKbli,0,',','.') .
        ' kode KBLI 2025, kalkulator biaya & pajak, roadmap legalitas 12 bulan. Konsultasi gratis via WhatsApp ' .
        CONTACT_PHONE . ' (respon cepat 24 jam).' . "\n\n";
    echo '## Halaman utama' . "\n";
    $pages = [
        ['/', 'Beranda & layanan utama PPIU/PIHK'],
        ['/layanan', 'Katalog semua layanan + pencarian instan'],
        ['/kbli', 'Database KBLI 2025 lengkap per kode'],
        ['/roadmap', 'AI Roadmap Perizinan 12 Bulan (generator interaktif, gratis)'],
        ['/kalkulator', 'Kalkulator biaya legalitas tahun pertama'],
        ['/kalkulator-pajak', 'Simulasi PPh 21 tarif progresif UU HPP'],
        ['/cek-izin', 'Cek izin 60 detik + rekomendasi via WhatsApp'],
        ['/biaya', 'Daftar biaya transparan semua layanan'],
        ['/faq', 'FAQ perizinan & sertifikasi'],
        ['/testimoni', 'Testimoni klien'],
        ['/tentang', 'Profil PT Arofah Global Sistem Link'],
        ['/kontak', 'Kontak & jam kerja'],
    ];
    foreach ($pages as $pg) echo '- [' . $pg[1] . '](' . SITE_URL . $pg[0] . ")\n";
    echo "\n## Kebijakan\n";
    echo '- Semua pengurusan lewat kanal resmi pemerintah (OSS-RBA, Kemenkum, BPOM, Kemenag, Halal MUI).' . "\n";
    echo '- Garansi uang kembali bila izin gagal terbit. Detail: ' . SITE_URL . "/garansi\n";
    echo "- Syarat & ketentuan: " . SITE_URL . "/syarat · Privasi: " . SITE_URL . "/kebijakan-privasi\n";
}


function roadmap_page(): void {
    /* AI Roadmap Perizinan 12 Bulan — generator interaktif (client-side, tanpa
       dependensi server) + konten SEO dari tabel pages tetap dirender di bawah.
       JS ditulis via nowdoc agar bebas dari drama escaping PHP/JS. */
    $p = data_one('pages', 'roadmap');
    page_start('AI Roadmap Perizinan 12 Bulan — Gratis, Instan, Personal | Argolink',
        'Susun roadmap legalitas usaha Anda 12 bulan: NIB, badan usaha, PPIU/PIHK, halal, pajak — instan, personal, gratis, langsung kirim ke WhatsApp.');
    echo '<section class="page-hero"><div class="container"><div class="breadcrumb"><a href="/">Beranda</a><span class="sep">/</span><b>Roadmap 12 Bulan</b></div>' .
        '<h1>AI Roadmap Perizinan <em class="acc">12 Bulan</em></h1>' .
        '<p class="lead">Jawab 3 pertanyaan — generator menyusun peta jalan legalitas bisnis Anda bulan demi bulan: apa yang diurus, kapan, dan apa prioritasnya. Gratis, instan, tanpa daftar akun.</p></div></section>' .
        '<section class="section"><div class="container"><div class="content-shell" style="max-width:860px">' .
        '<form id="rm-form"><div class="f-grid">' .
        '<div><label for="r1">Bidang usaha *</label><select id="r1" name="bidang">' .
        '<option>Travel / Umrah-Haji</option><option>Kuliner / F&amp;B</option><option>Perdagangan / Retail</option>' .
        '<option>Jasa / Konsultasi</option><option>Konstruksi / Properti</option><option>Manufaktur</option>' .
        '<option>Kesehatan / Klinik</option><option>Pendidikan</option><option>Lainnya</option></select></div>' .
        '<div><label for="r2">Status badan usaha saat ini *</label><select id="r2" name="badan">' .
        '<option>Belum punya sama sekali</option><option>Perorangan (baru NIB)</option><option>Sudah CV</option><option>Sudah PT</option></select></div>' .
        '<div class="full"><label for="r3">Target utama 12 bulan ke depan *</label><select id="r3" name="target">' .
        '<option>Buka travel umrah resmi (PPIU)</option><option>Dapat izin haji khusus (PIHK)</option>' .
        '<option>Perizinan &amp; sertifikasi usaha umum</option><option>Sertifikasi halal / BPOM produk</option>' .
        '<option>Siap ekspor / kerja sama luar negeri</option></select></div>' .
        '<div class="full"><button class="btn btn-gold" style="width:100%;justify-content:center">🗺️ Susun Roadmap Saya Sekarang →</button></div>' .
        '</div></form><div id="rm-out" class="rm-out"></div>' .
        '<script>' . str_replace('__WA__', CONTACT_WA, <<<'JS'
(function () {
  'use strict';
  var f = document.getElementById('rm-form'), out = document.getElementById('rm-out');
  if (!f || !out) return;
  f.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var d = new FormData(f), bid = d.get('bidang'), bad = d.get('badan'), tgt = d.get('target');
    var M = [], bln = 0;
    function push(t, dsc, g) { M.push({ m: ++bln, t: t, d: dsc, g: g }); }

    /* Fase 1 — fondasi sesuai status badan usaha */
    if (bad === 'Belum punya sama sekali') {
      push('NIB & KBLI via OSS-RBA', 'Daftar NIB online dengan KBLI yang tepat untuk bidang ' + bid.toLowerCase() + ' — fondasi semua perizinan berikutnya, selesai cepat.', 'Fondasi');
    }
    if (bad === 'Belum punya sama sekali' || bad === 'Perorangan (baru NIB)') {
      push('Pendirian badan usaha (PT/CV sesuai kebutuhan)', 'PT/CV membuka akses izin khusus, tender, dan kemitraan resmi. Termasuk akta notaris & pengesahan.', 'Badan usaha');
    }
    if (bln === 0) {
      push('Audit legalitas & kesiapan', 'Tim kami memetakan izin yang sudah Anda miliki, yang kedaluwarsa, dan yang belum ada — supaya roadmap ini presisi.', 'Audit');
    }
    push('NPWP badan & aturan pajak awal', 'Aktifkan NPWP badan usaha, atur skema PPh final/UMKM (PP 55/2022) dan kewajiban bulanan sejak awal.', 'Pajak');

    /* Fase 2 — jalur khusus per target */
    var umrah = tgt === 'Buka travel umrah resmi (PPIU)', haji = tgt === 'Dapat izin haji khusus (PIHK)';
    if (umrah || haji) {
      var kb = umrah ? '79121' : '79122';
      push('Kesiapan izin Kemenag (KBLI ' + kb + ')', 'Kumpulkan syarat struktur organisasi, SOP operasional, bukti modal & sarana — kami pandu checklist-nya.', 'Kemenag');
      push('Pengajuan izin ' + (umrah ? 'PPIU' : 'PIHK') + ' ke kanal resmi', 'Pengajuan terdokumentasi lengkap + pendampingan saat verifikasi & jawaban atas temuan.', 'Izin inti');
      push('Pemenuhan temuan & terbit izin', 'Koreksi dokumen bila ada temuan, lalu terbit izin resmi. Kami pastikan tidak ada langkah menggantung.', 'Penyelesaian');
    }
    if (tgt === 'Sertifikasi halal / BPOM produk' || bid === 'Kuliner / F&B') {
      push('Sertifikasi Halal produk/proses', 'Selenggarakan proses halal (THM), dokumen bahan & SJPH — wajib sebelum produk boleh diklaim halal.', 'Halal');
    }
    if (tgt === 'Sertifikasi halal / BPOM produk' || bid === 'Manufaktur') {
      push('Izin edar BPOM / SNI produk', 'MD/CPOTB untuk pangan-obat, atau standar SNI yang relevan dengan produk Anda.', 'BPOM/SNI');
    }
    if (tgt === 'Siap ekspor / kerja sama luar negeri') {
      push('Kepabeanan & API (API-U/API-P)', 'Aktifkan status impor-ekspor di OSS, pahami HS code produk, dan siapkan dokumen perdagangan.', 'Ekspor');
    }
    if (bid === 'Kesehatan / Klinik') {
      push('Izin klinik / fasilitas kesehatan', 'Standar profesi, sarana & STR sesuai regulasi kesehatan terkini.', 'Kesehatan');
    }
    if (bid === 'Pendidikan') {
      push('Izin lembaga & akreditasi', 'Izin operasional lembaga, lalu siapkan akreditasi BAN sesuai jenjang.', 'Pendidikan');
    }

    /* Fase 3 — kepatuhan & pertumbuhan sampai bulan 12 (pengisi bervariasi) */
    var fills = [
      ['Rapikan kewajiban pajak berjalan', 'Pastikan laporan bulanan (PPh, dan PPN bila PKP) tepat waktu — hindari denda yang menumpuk.', 'Pajak'],
      ['Perlindungan merek (KIHK)', 'Daftarkan merek usaha Anda di DJKI — aset hukum yang sering dilupakan, padahal menentukan nilai bisnis.', 'Merek'],
      ['Dokumen SDM & kontrak kerja', 'Kontrak kerja, BPJS ketenagakerjaan & kesehatan untuk karyawan inti agar operasional aman.', 'SDM'],
      ['Asuransi usaha & mitigasi risiko', 'Kaji perlindungan aset, armada, dan operasional sesuai profil risiko bisnis Anda.', 'Risiko']
    ];
    while (bln < 10) {
      var F = fills[(bln - 3) % fills.length];
      push(F[0], F[1], F[2]);
    }
    push('Evaluasi roadmap & prioritas lanjutan', 'Bandingkan target vs realisasi — atur urutan 12 bulan berikutnya bersama konsultan.', 'Evaluasi');
    push('Siap berkembang: kemitraan & pembiayaan', 'Dengan legalitas rapi, buka akses kemitraan BUMN/swasta, pembiayaan, dan tender.', 'Pertumbuhan');

    var wa = 'Halo Argolink! Roadmap 12 bulan saya:\n• Bidang: ' + bid + '\n• Status badan: ' + bad + '\n• Target: ' + tgt + '\n\nTolong bantu rincikan langkahnya ya.';
    var html = M.map(function (x) {
      return '<div class="rm-month" style="--i:' + (x.m - 1) + '"><div class="rm-num">' + x.m + '</div><div><b>' + x.t + '</b><p>' + x.d + '</p><span class="rm-tag">' + x.g + '</span></div></div>';
    }).join('');
    html += '<div class="rm-summary">📋 Roadmap ini <b>indikatif & personal</b> dari jawaban Anda — rincian final menyesuaikan regulasi terkini & kondisi usaha. Konsultasi pasti: gratis 15 menit dengan konsultan senior.</div>';
    html += '<div class="rm-actions"><a class="btn btn-wa" target="_blank" rel="noopener" href="https://wa.me/__WA__?text=' + encodeURIComponent(wa) + '">💬 Kirim Roadmap ke WhatsApp →</a><button type="button" class="btn btn-ghost" onclick="window.print()">🖨️ Cetak / Simpan PDF</button></div>';
    out.innerHTML = html;
    out.scrollIntoView({ behavior: 'smooth' });
  });
})();
JS) . '</script>' .
        '</div></div></section>';
    if ($p) {
        echo '<section class="section alt"><div class="container"><div class="content-shell">' .
            '<h2 style="margin-top:0">Panduan lengkap roadmap 12 bulan</h2>' . render_sections($p['sections']) .
            '<div class="infobox">💬 <b>Mau roadmap ini ditinjau ahlinya?</b> <a target="_blank" rel="noopener" href="' . e(wa_link('Halo Argolink, saya sudah menyusun roadmap 12 bulan — mohon ditinjau.')) . '">Chat konsultan kami</a> — gratis 15 menit.</div>' .
            '<div class="cross-links"><a class="btn btn-ghost" href="/kalkulator">Kalkulator Biaya</a><a class="btn btn-ghost" href="/cek-izin">Cek Izin 60 Detik</a><a class="btn btn-ghost" href="/kbli">Database KBLI</a><a class="btn btn-primary" href="/konsultasi">Konsultasi Gratis</a></div>' .
            '</div></div></section>';
    }
}

function sitemap_xml(): void {
    header('Content-Type: application/xml; charset=utf-8');
    /* FIX: '/syarat-ketentuan' dihapus dari daftar statis (slug aktual: 'syarat',
       ikut lewat loop pages di bawah) — daftar statis hanya route yang benar-benar ada */
    $urls = ['/', '/layanan', '/kbli', '/blog', '/panduan', '/glosarium', '/bandingkan', '/testimoni', '/wilayah',
        '/kalkulator', '/kalkulator-pajak', '/cek-izin', '/cek-dokumen', '/konsultasi', '/kalender-kepatuhan',
        '/biaya', '/katalog', '/industri', '/faq', '/tentang', '/kontak', '/garansi', '/mitra', '/lowongan-kerja',
        '/kepatuhan-pro', '/solusi-korporat', '/bumdes', '/virtual-office', '/kanal-resmi', '/kebijakan-privasi'];
    $today = date('Y-m-d');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) echo "<url><loc>" . e(SITE_URL . $u) . "</loc><lastmod>$today</lastmod></url>\n";
    /* FIX: sitemap kini hanya SELECT slug (bukan SELECT * — hemat ±80 MB memori di shared hosting) */
    foreach (sitemap_slugs('services') as $s) echo "<url><loc>" . e(SITE_URL . '/layanan/' . $s['slug']) . "</loc></url>\n";
    foreach (sitemap_slugs('kbli') as $k) echo "<url><loc>" . e(SITE_URL . '/kbli/' . $k['slug']) . "</loc></url>\n";
    foreach (sitemap_slugs('posts') as $p) echo "<url><loc>" . e(SITE_URL . '/' . $p['type'] . '/' . $p['slug']) . "</loc></url>\n";
    foreach (sitemap_slugs('hubs') as $h) echo "<url><loc>" . e(SITE_URL . '/wilayah/' . $h['slug']) . "</loc></url>\n";
    foreach (sitemap_slugs('glossary') as $g) echo "<url><loc>" . e(SITE_URL . '/glosarium/' . $g['slug']) . "</loc></url>\n";
    foreach (sitemap_slugs('comparisons') as $c) echo "<url><loc>" . e(SITE_URL . '/bandingkan/' . $c['slug']) . "</loc></url>\n";
    foreach (sitemap_slugs('jobs') as $j) echo "<url><loc>" . e(SITE_URL . '/lowongan-kerja/' . $j['slug']) . "</loc></url>\n";
    foreach (sitemap_slugs('pages') as $p) if ($p['slug'] && strpos($p['slug'], '/') === false) echo "<url><loc>" . e(SITE_URL . '/' . $p['slug']) . "</loc></url>\n";
    echo '</urlset>';
}
