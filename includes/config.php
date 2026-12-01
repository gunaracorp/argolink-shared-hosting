<?php
// ============================================================
// ARGOLINK — CONFIG SHARED HOSTING
// Satu file untuk semua identitas bisnis & kontak.
// Ubah angka WhatsApp / email / domain di sini saja.
// ============================================================

// --- Identitas ---
define('SITE_NAME', 'Argolink');
define('LEGAL_ENTITY', 'PT AROFAH GLOBAL SISTEM LINK');
define('SITE_URL', 'https://argolink.com'); // ganti ke domain hosting Anda bila beda
define('TAGLINE', 'Konsultan Perizinan & Legalitas Bisnis Terlengkap');

// --- Kontak (NAP) ---
define('WA_NUMBER', '6281222345856');            // format internasional tanpa +/spasi
define('PHONE_DISPLAY', '0812-2234-5856');
define('CONTACT_EMAIL', 'halo@argolink.com');
define('ADDRESS', 'Andalusia Garden Cluster Granada No.11, Jl. Abdi Negara II, Kel. Mangkubumi, Kota Tasikmalaya, Jawa Barat 46181');
define('HOURS', 'Senin–Sabtu, 08.00–20.00 WIB');

// --- Dokumen legal (NIB OSS) ---
define('LEGAL_NIB', '2503250053856');
define('LEGAL_SS', '25032500538560001');
define('LEGAL_KBLI', '79121 — Aktivitas Biro Perjalanan Wisata');
define('LEGAL_ISSUED_BY', 'DPMPTSP Kota Tasikmalaya, 25 Maret 2025');
define('SUPPORT_SYSTEM', 'PT Digital Bisnis Manajemen (digiman.id)');

// --- Trust metrics ---
define('TRUST_RATING', '4.9');
define('TRUST_REVIEWS', '890');
define('TRUST_CLIENTS', '1.247');
define('TRUST_PERMITS', '3.890');
define('TRUST_PROVINCES', '38');
define('TRUST_CITIES', '514');

// --- Jalur data ---
define('DATA_DIR', __DIR__ . '/../data');

// --- Sub-folder instalasi (isi '/argolink' bila ditempatkan di subfolder) ---
define('BASE_URL_PATH', '');

// --- Kebijakan harga ---
// v4.0.0 — semua harga layanan dinaikkan +50% dari versi Next.js v3.1.0.
define('PRICE_POLICY', 'Harga = jasa konsultan Argolink. Biaya resmi negara/notaris ditagih terpisah sesuai zona wilayah.');
