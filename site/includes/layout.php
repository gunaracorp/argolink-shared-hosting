<?php
/* Layout: <head>, header navigasi, footer — satu sumber untuk semua halaman */
function argo_head(string $title, string $desc, string $canonical = ''): string {
    /* FIX: canonical tanpa query string (?kategori=…, ?q=… memicu URL duplikat di Google) */
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $u = $canonical ?: (SITE_URL . $reqPath);
    return '<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">' .
        '<title>' . e($title) . '</title>' .
        '<meta name="description" content="' . e($desc) . '">' .
        '<link rel="canonical" href="' . e($u) . '">' .
        '<meta property="og:url" content="' . e($u) . '">' .
        '<link rel="icon" href="/assets/img/logo-icon.png">' .
        '<meta property="og:title" content="' . e($title) . '"><meta property="og:description" content="' . e($desc) . '">' .
        '<meta property="og:type" content="website"><meta property="og:site_name" content="Argolink">' .
        '<meta property="og:image" content="' . e(SITE_URL . '/assets/img/hero-kaaba.png') . '"><meta name="twitter:card" content="summary_large_image">' .
        '<link rel="stylesheet" href="/assets/style.css">' .
        '<noscript><style>.rv{opacity:1!important}.am-progress{display:none}</style></noscript>';
}
function argo_nav(array $active = []): string {
    $menu = [
        'Beranda' => [
            ['Layanan Utama PPIU & PIHK', 'Perizinan, akreditasi, sertifikasi', '/layanan'],
            ['Database KBLI 2025', 'Kode usaha lengkap + halaman detail', '/kbli'],
            ['Alur & Proses', 'Langkah pengurusan dari awal sampai terbit', '/panduan'],
        ],
        'Layanan' => [
            ['Perizinan PPIU', 'Penyelenggaraan perjalanan ibadah umrah', '/layanan/izin-usaha-ppiu-umrah'],
            ['Perizinan PIHK', 'Penyelenggaraan ibadah haji khusus', '/layanan/sertifikasi-pihk'],
            ['Sertifikasi Halal & BPOM', 'Halal MUI, izin edar BPOM', '/layanan/bpom'],
            ['Badan Usaha & NIB', 'PT, CV, PMA, NIB/OSS-RBA', '/layanan?kategori=' . rawurlencode('Pendirian Badan Usaha')],
        ],
        'Paket & Harga' => [
            ['Daftar Biaya', 'Daftar harga transparan semua layanan', '/biaya'],
            ['Paket Usaha', 'Bundling hemat dari NIB sampai operasional', '/paket-usaha'],
            ['Kalkulator', 'Hitung biaya & pajak usaha Anda', '/kalkulator'],
            ['Kepatuhan Pro', 'Langganan kepatuhan bulanan', '/kepatuhan-pro'],
        ],
        'Tentang Kami' => [
            ['Profil Perusahaan', 'PT Arofah Global Sistem Link', '/tentang'],
            ['Testimoni Klien', 'Kisah nyata 880+ ulasan, rating 4.9', '/testimoni'],
            ['Kontak', 'WhatsApp, telepon, email, jam kerja', '/kontak'],
            ['Garansi', 'Jaminan uang kembali bila gagal terbit', '/garansi'],
        ],
    ];
    $h = '<header class="site"><div class="topbar"><div class="container"><span>🏆 <b class="hl">PUSAT AKREDITASI &amp; SERTIFIKASI PPIU PIHK INDONESIA (PASTI)</b> — respon cepat 24 jam</span><span>📞 <a href="tel:' . e(str_replace(' ', '', CONTACT_PHONE)) . '">' . e(CONTACT_PHONE) . '</a> · ✉ <a href="mailto:' . CONTACT_EMAIL . '">' . e(CONTACT_EMAIL) . '</a></span></div></div>' .
        '<div class="container"><nav class="nav">' .
        '<a class="brand" href="/"><img src="/assets/img/logo-icon.png" alt="Logo Argolink" width="46" height="46"><span><span class="name">Argo<i>link</i></span><small>PT Arofah Global Sistem Link</small></span></a>' .
        '<div class="menu" id="menu">';
    foreach ($menu as $m => $items) {
        $first = $items[0][2];
        $h .= '<div><a href="' . e($first) . '">' . e($m) . '</a><div class="drop">';
        foreach ($items as $it) $h .= '<a href="' . e($it[2]) . '">' . e($it[0]) . '<span>' . e($it[1]) . '</span></a>';
        $h .= '</div></div>';
    }
    $h .= '</div><div class="nav-cta">' .
        '<span class="lang">🌐 ID</span>' .
        '<a class="btn btn-gold btn-sm" href="/kontak">📞 Hubungi Kami</a></div>' .
        '<button class="burger" aria-label="Buka menu" aria-expanded="false">☰</button>' .
        '</nav></div></header>';
    return $h;
}
function argo_footer(): string {
    $cols = [
        'Layanan Utama' => [['Perizinan PPIU', '/layanan/izin-usaha-ppiu-umrah'], ['Perizinan PIHK', '/layanan/sertifikasi-pihk'], ['Sertifikasi PPIU', '/layanan/sertifikasi-ppiu'], ['Sertifikasi Halal MUI', '/layanan/sertifikasi-halal-mui-produk-pangan-kecil-pp-bu-042'], ['Izin Edar BPOM', '/layanan/bpom'], ['Pendirian PT', '/layanan/jasa-pendirian-pt-lokal']],
        'Database' => [['KBLI 2025', '/kbli'], ['Glosarium', '/glosarium'], ['Perbandingan Izin', '/bandingkan'], ['Wilayah Layanan', '/wilayah'], ['Daftar Biaya', '/biaya'], ['Roadmap 12 Bulan', '/roadmap']],
        'Perusahaan' => [['Tentang Kami', '/tentang'], ['Kontak', '/kontak'], ['Mitra', '/mitra'], ['Karier', '/lowongan-kerja'], ['Garansi', '/garansi'], ['Syarat & Ketentuan', '/syarat']],
    ];
    $h = '<footer class="site"><div class="container"><div class="cols">' .
        '<div><div class="brandline"><img src="/assets/img/logo-icon.png" alt="Logo Argolink"><span class="name">Argolink</span></div>' .
        '<p style="margin-bottom:14px">' . e(SITE_TAGLINE) . '. ' . e(CONTACT_ADDR) . '.</p>' .
        '<p>📞 ' . e(CONTACT_PHONE) . '<br>✉ ' . e(CONTACT_EMAIL) . '<br>🕘 ' . e(CONTACT_JAM) . '</p></div>';
    foreach ($cols as $t => $links) {
        $h .= '<div><h4>' . e($t) . '</h4>';
        foreach ($links as $l) $h .= '<a href="' . e($l[1]) . '">' . e($l[0]) . '</a>';
        $h .= '</div>';
    }
    $h .= '</div><div class="legal"><span>© <span data-year>2026</span> Argolink — PT Arofah Global Sistem Link. Seluruh hak dilindungi.</span>' .
        '<span><a href="/syarat">Syarat &amp; Ketentuan</a> · <a href="/kebijakan-privasi">Kebijakan Privasi</a> · <a href="/sitemap.xml">Sitemap</a></span></div>' .
        '</div></footer>' .
        '<a class="wa-float" href="' . e(wa_link()) . '" target="_blank" rel="noopener" aria-label="Chat WhatsApp">' .
        '<svg viewBox="0 0 32 32"><path d="M16 3C9.4 3 4 8.3 4 14.9c0 2.1.6 4 1.6 5.7L4 29l8.6-1.6c1.6.8 3.4 1.2 5.4 1.2 6.6 0 12-5.3 12-11.9S22.6 3 16 3zm0 21.5c-1.8 0-3.4-.4-4.9-1.2l-.4-.2-4.4.8.9-4.2-.3-.4a9.4 9.4 0 0 1-1.6-5.2c0-5.3 4.4-9.6 9.7-9.6s9.7 4.3 9.7 9.6-4.4 9.6-9.7 9.6zm5.4-7.2c-.3-.2-1.8-.9-2-1s-.5-.2-.7.1-.8 1-.9 1.2-.3.2-.6.1c-.3-.2-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1s-.2-.5.1-.7c.2-.2.5-.5.7-.7s.3-.3.4-.5v-.6c-.1-.2-.7-1.7-1-2.3-.2-.5-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.8s1.2 3.2 1.4 3.4c.2.2 2.4 3.7 5.8 5.2.8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 1.8-.7 2.1-1.5.3-.7.3-1.3.2-1.5-.1-.1-.3-.2-.6-.4z"/></svg></a>' .
        '<button class="totop" aria-label="Kembali ke atas">↑</button>' .
        '<script src="/assets/app.js"></script>';
    return $h;
}
