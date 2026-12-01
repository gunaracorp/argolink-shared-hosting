# Argolink — Shared Hosting Edition (v4.0.0)

Versi situs **Argolink** yang dikonversi penuh dari Next.js (v3.1.0) menjadi **PHP murni + JSON data**
agar dapat berjalan di **shared hosting free apa pun** (InfinityFree, 000webhost, ByetHost, Hostinger Free,
Niagahoster, dll.) tanpa Node.js, tanpa database, tanpa composer.

> **Perubahan harga:** semua harga layanan naik **+50%** dari versi Next.js v3.1.0.
> Nilai yang bukan harga layanan (modal disetor, omzet/kuota PPh, denda, gaji/UMP,
> biaya resmi negara/notaris/PNBP) **sengaja tidak diubah**.

---

## Spesifikasi Teknis

| Butir | Nilai |
| --- | --- |
| Bahasa sisi server | PHP 7.4+ (PHP 8.x disarankan) |
| Database | **Tidak perlu** — data di `data/*.json` |
| Dependensi | **Tidak ada** — tanpa composer/npm |
| Ekstensi PHP yang dipakai | `json`, `mbstring`, `filter` (standar bawaan) |
| Modul Apache | `mod_rewrite` (untuk clean URL; tanpa mod_rewrite pun situs tetap jalan via `*.php`) |
| Ukuran total | ± 1 MB |

## Struktur

```
├── .htaccess              ← clean URL + cache + blokir akses data/
├── index.php              ← beranda (hero, unggulan, harga, testimoni, FAQ)
├── katalog.php            ← katalog 1.000 layanan + pencarian + filter kategori
├── layanan.php            ← detail layanan (3 flagship + 1.000 katalog)
├── harga.php              ← semua paket & harga (KepatuhanPRO, badan usaha, dll.)
├── pesan.php              ← form pesanan → diteruskan ke WhatsApp resmi
├── virtual-office.php     ← paket virtual office
├── faq.php                ← 51 tanya-jawab, 10 kategori
├── tentang-kami.php       ← profil & legalitas perusahaan
├── kontak.php             ← kontak NAP + WhatsApp
├── garansi.php            ← kebijakan garansi 100%
├── kebijakan-privasi.php  ← UU PDP 27/2022
├── syarat-ketentuan.php   ← ketentuan layanan
├── 404.php                ← halaman error ramah
├── sitemap.php            ← XML sitemap dinamis (1.000+ URL)
├── robots.txt
├── includes/              ← config, helpers, header, footer (EDIT DI SINI)
├── data/                  ← 14 file JSON (harga & konten — MUDAH DIEDIT)
└── assets/                ← css/js/img (logo & OG image asli)
```

## Cara Deploy (3 Langkah)

1. **Upload semua file** ke folder hosting Anda — biasanya `public_html/`
   (bisa via File Manager cPanel atau FTP). Bila di subfolder mis. `/argolink`,
   buka `includes/config.php` dan isi `BASE_URL_PATH = '/argolink'`.
2. **Edit identitas** di `includes/config.php`:
   - `WA_NUMBER` — nomor WhatsApp penerima order (format 62…)
   - `SITE_URL` — domain Anda
   - Kontak, alamat, jam kerja, trust metrics.
3. **Selesai.** Buka domain Anda. Untuk clean URL pastikan `mod_rewrite` aktif
   (hampir semua shared hosting mengaktifkannya). SSL gratis (Let's Encrypt)
   bisa diaktifkan dari cPanel, lalu buka 2 baris HTTPS di `.htaccess`.

## Edit Harga / Konten

Semua harga & konten tinggal buka file JSON di `data/`:

- `data/packages.json` — 20 paket checkout (`price`, `strike`, `features`)
- `data/katalog_v2.json` + `katalog_v3.json` — 1.000 layanan
  (`normalPrice`, `discountPrice`, `savings`, `discountPct`)
- `data/flagship.json` — 3 halaman unggulan (IATA GoLite, PPIU, PIHK)
- `data/virtual_office.json`, `data/faq_categories.json`, `data/testimonials.json`

Contoh: naikkan harga PT menjadi Rp 10 juta → ubah `"price": 6825000` menjadi
`"price": 10000000` di `data/packages.json`. Selesai — beranda, halaman harga,
dan pesan otomatis mengikuti.

## Alur Pemesanan (tanpa gateway pembayaran)

`pesan.php` memvalidasi input → merangkai pesan → membuka **WhatsApp resmi**
dengan ringkasan pesanan. Invoice & pembayaran dilanjutkan manual oleh tim
melalui WhatsApp (transfer/QRIS). Ini paling aman untuk shared hosting gratis
yang tidak bisa menjalankan webhook Midtrans/Tripay.

Bila nanti butuh pembayaran otomatis, ganti `pesan.php` dengan integrasi
Tripay/Midtrans — struktur datanya sudah siap.

## Penurunan dari Versi Next.js

Dihapus seluruh berkas yang tidak berlaku di shared hosting (± 250 file):
source TS/TSX, API routes (payment webhook, admin, cron), Prisma/PostgreSQL,
admin dashboard, i18n 30 bahasa, dan dependensi npm. Semua konten bernilai
(halaman publik, katalog, FAQ, testimoni, legal) ikut terbawa. Detail lihat
bagian *Penurunan* di commit log.

## Lisensi

Konten & kode khusus: milik PT AROFAH GLOBAL SISTEM LINK.
Support system oleh PT Digital Bisnis Manajemen (digiman.id).
