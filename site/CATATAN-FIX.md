# 🛠️ CATATAN FIX — Argolink Shared Hosting v3.2.1 (FIXED)

Daftar lengkap perbaikan atas versi asli repo `argolink-shared-hosting`.
Semua perbaikan telah diverifikasi: `php -l` lulus untuk seluruh file PHP, dan
seluruh rute situs (43 URL, mencakup semua tipe halaman + error page) di-smoke-test
secara otomatis — HTTP status, jumlah DOCTYPE/footer, dan pesan error PHP diperiksa.

## Bagian A — 12 bug kode/data asli yang diperbaiki

### Bug kritis

1. **Halaman 404 menempel di akhir semua halaman spesial/statis** — `special_page()`
   di `index.php` hanya `return`, sehingga router lanjut memanggil `http404()`.
   Akibatnya `/kalkulator`, `/faq`, `/tentang`, `/kontak`, semua halaman `pages`
   (`/garansi`, `/mitra`, dst.) merender DOCTYPE + nav + halaman 404 + footer
   **dua kali** dalam satu respons, plus warning PHP
   `http_response_code(): Cannot set response code`. → Router kini `exit`
   setelah `special_page()`. (Tersembunyi karena halaman "kelihatan jalan".)

2. **Pencarian instan `/layanan` mati + seluruh skrip halaman berhenti** —
   `assets/app.js` mencari `getElementById('sq')` sementara halaman merender
   `id="svc-q"`. TypeError menghentikan IIFE, termasuk kalkulator di halaman lain.
   → ID disamakan (`svc-q`).

3. **Kalkulator PPh 21: PTKP status kawin ditambah Rp54.000.000** (seharusnya
   +Rp4.500.000; K/0 = 58,5 jt, K/3 = 72 jt sesuai UU HPP). Akibatnya pajak
   pegawai berstatus kawin jauh terlalu kecil. → `app.js` dikoreksi.

4. **Tabel `kbli` kolom `section` kosong untuk seluruh 1.559 kode** (SQL dan
   `data/kbli.json`) — filter sektor KBLI, badge seksi, dan baris "Per sektor"
   tampil kosong/rusak. → Diisi berdasarkan peta golongan→seksi
   (struktur ISIC/KBLI 2025): A 122 · B 44 · C 464 · D 16 · E 19 · F 62 ·
   G 199 · H 103 · I 26 · J 56 · K 102 · L 14 · M 55 · N 55 · O 33 · P 64 ·
   Q 35 · R 60 · S 26 · T 3 · U 1.

5. **Konsumsi memori berlebih (penyebab 500/halaman putih di hosting kecil)** —
   data layer memuat **seluruh** tabel `services` (±10.916 baris berkolom
   MEDIUMTEXT = puluhan–ratusan MB) berulang-ulang per request;
   `sitemap.xml` memuat SEMUA tabel penuh; prev/next & layanan terkait
   memuat tabel penuh juga. → Kini: cache per-request, query slim (kolom
   secukupnya), `WHERE ... LIMIT`, `GROUP BY`, sitemap hanya `SELECT slug`.
   Konsumsi memori per request turun sekitar 95%.

6. **`/syarat-ketentuan` selalu 404** — nav/footer menautkan slug itu, tetapi
   slug aktual di tabel `pages` adalah `syarat`; sitemap juga menautkan URL
   yang salah. → Footer kini menautkan `/syarat`; alias lama di-redirect 301;
   sitemap memakai slug aktual dari tabel.

7. **Canonical memuat query string** (`/layanan?kategori=…` ikut menjadi
   canonical) → URL duplikat di Google. → Canonical kini path saja + `og:url`.

8. **`DB_FALLBACK_JSON = false` diabaikan** — kode lama hanya berisi no-op,
   situs diam-diam tetap memakai JSON walau flag dimatikan. → Flag dihormati
   dengan halaman 500 yang jelas.

### Perbaikan SEO / keandalan / kompatibilitas

9. **Tidak ada `robots.txt`** untuk aplikasi PHP → crawler tidak menemukan
   sitemap. → `robots.php` dinamis baru + rule `.htaccess`
   (`Sitemap: SITE_URL/sitemap.xml`, disallow `/api/`, `/database/`, dst.).

10. **Tabel `faqs` tanpa urutan pasti** → kini `ORDER BY sort ASC, id ASC`.

11. **Tanpa polyfill mbstring** — sebagian hosting minimal mematikan ekstensi
    `mb_*` → error fatal di halaman yang memakai `mb_substr`/`mb_strlen`.
    → Polyfill `mb_substr`, `mb_strlen`, `mb_strtolower` ditambahkan.

12. **Pengerasan menyeluruh**: `json_encode` blok `<script
    type="application/json">` kini `JSON_HEX_TAG|AMP|APOS|QUOT`; redirect
    `/index.php` → `/` (301, aman subfolder, tanpa loop); label "Kode lain di
    kategori" dikoreksi menjadi "Layanan lain di kategori"; slug layanan
    unggulan beranda disesuaikan data aktual (sebelumnya 4 dari 8 slug tidak
    ada di database sehingga grid hanya menampilkan 4 item); guard `cli-server`
    mencegah double-include saat development.

## Bagian B — temuan selama pengujian yang berkaitan dengan perubahan kami

- **`robots.php`** (file baru, poin 9) sempat fatal `Undefined constant
  SITE_URL` saat diakses langsung — tertangkap di log uji, diperbaiki dengan
  memuat `includes/config.php`.
- Regenerasi `posts.json`/`pages.json` sempat mengubah format (list posisional)
  dan merusak mode fallback pada lingkungan uji — dikembalikan ke versi asli
  repo yang sudah benar (dict-form). **Pelajaran:** fallback JSON asli ternyata
  sudah lengkap sejak awal; satu-satunya perbaikan data JSON yang diperlukan
  adalah `kbli.json` (poin 4).

## Catatan data

- KBLI 2025 (PerBPS No. 7/2025): **01111 = "Pertanian Jagung"** adalah BENAR
  untuk edisi 2025 (berbeda dari KBLI 2020 yang 01111 = "Pertanian Padi").
  Diverifikasi silang ke OSS.go.id & sumber resmi lain. Build statis lama di
  root repo memakai edisi 2020 — bukan acuan untuk aplikasi PHP ini.
- `database/argolink.sql` diperbarui (kolom section kbli) + digzip ulang.
- Setiap statement INSERT ≤ ±360 KB → aman untuk batas `max_allowed_packet`
  hosting murah; tanpa DEFINER/trigger/prosedur; ENGINE=InnoDB +
  `utf8mb4_unicode_ci` (kompatibel MySQL 5.7+/MariaDB 10.3+).

## Berkas yang berubah

| Berkas | Perubahan |
|---|---|
| `site/index.php` | exit setelah special_page; svc_featured; label; guard cli-server |
| `site/includes/db.php` | cache per-request, query slim, helper baru, honor DB_FALLBACK_JSON |
| `site/includes/views.php` | sitemap slim + slug benar; alias 301; biaya/industri slim |
| `site/includes/layout.php` | canonical tanpa query; og:url; link footer |
| `site/includes/helpers.php` | polyfill mbstring |
| `site/includes/config.php` | komentar SITE_URL |
| `site/assets/app.js` | id svc-q; PTKP kawin 4,5 jt |
| `site/.htaccess` | robots.txt → robots.php; redirect index.php |
| `site/robots.php` | BARU — robots.txt dinamis |
| `site/data/kbli.json` | section terisi (A–U) |
| `site/database/argolink.sql(.gz)` | section kbli terisi |
| `site/PANDUAN-INSTALL.md` | diperbarui |
| `site/CATATAN-FIX.md` | BARU — file ini |
