# 📦 PANDUAN INSTALL — Argolink di Shared Hosting (cPanel)

> Tujuan: situs Argolink (PHP + MySQL) jalan di shared hosting dengan **tinggal import** database `database/argolink.sql.gz`.
> Total waktu ± 15 menit. Tidak perlu SSH, semua lewat cPanel.
>
> **Paket ini adalah versi FIXED (v3.2.1)** — 12 bug versi asli telah diperbaiki:
> halaman 404 yang menempel di akhir setiap halaman, pencarian layanan yang mati,
> kalkulator pajak PTKP kawin yang salah, filter sektor KBLI yang kosong, urutan FAQ,
> konsumsi memori berlebih (500 error di hosting kecil), dan lainnya.
> Detail lengkap ada di file `CATATAN-FIX.md`.

---

## Isi paket

| Folder/File | Fungsi |
|---|---|
| `index.php` | Router utama (semua URL ditangani di sini) |
| `includes/` | config.php (⚠ **edit ini**), db.php, helpers, layout, views |
| `assets/` | CSS, JS, font Playfair/Jakarta/Mono (lokal), logo |
| `data/` | Cadangan JSON — situs tetap jalan **tanpa MySQL** (mode fallback), kini lengkap: services + kbli + posts + pages + faqs + dst. |
| `database/argolink.sql.gz` | **Database lengkap** (import ini) — 11 tabel, ±10.916 layanan + 1.559 KBLI (kini dengan seksi A–U) + blog + FAQ + testimoni + wilayah + glosarium + perbandingan + lowongan + halaman statis |
| `database/argolink.sql` | Versi tidak dikompres, untuk hosting yang tak menerima .gz |
| `robots.php` | robots.txt dinamis (otomatis lewat `.htaccess`) |
| `.htaccess` | Pretty URL, keamanan, cache, kompresi |

**Syarat hosting:** PHP ≥ 7.4 (disarankan 8.x) dengan `pdo_mysql` & `mbstring`, MySQL ≥ 5.7 / MariaDB ≥ 10.3, mod_rewrite aktif (standar di semua cPanel).

---

## LANGKAH 1 — Buat Database di cPanel

1. Login cPanel → menu **MySQL® Databases**.
2. Bagian *Create New Database*: isi nama, mis. `argolink` → **Create Database**.
   → Nama lengkapnya jadi `usercp_argolink` (prefix username cPanel otomatis). **Catat nama ini.**
3. Scroll ke *MySQL Users → Add New User*: buat user, mis. `argolink` + password kuat → **Create User**.
   → Username lengkapnya mis. `usercp_argolink`. **Catat.**
4. Bagian *Add User To Database*: pilih user & database tadi → **Add**.
5. Di halaman hak akses, centang **ALL PRIVILEGES** → **Make Changes**.

## LANGKAH 2 — Import Database via phpMyAdmin

1. cPanel → **phpMyAdmin**.
2. Di panel kiri **klik nama database** yang baru dibuat (penting: database harus terpilih, bukan "Information_schema").
3. Tab **Import** → *Choose File* → pilih `database/argolink.sql.gz` (boleh langsung .gz; bila ditolak, pakai `argolink.sql`) → **Go**.
   - Import ± 1–3 menit. File .gz hanya ± 3 MB dan setiap statement SQL sudah
     dipecah maksimal ± 360 KB — aman untuk batas `max_allowed_packet` hosting murah.
4. Selesai → pastikan ada **11 tabel**: `services, kbli, posts, glossary, comparisons, hubs, jobs, testimonials, faqs, pages, settings`.
   - `services` ± 10.916 baris · `kbli` ± 1.559 baris (semua sudah berisi seksi A–U).

## LANGKAH 3 — Upload File ke `public_html`

**Cara A — File Manager (paling mudah):**
1. cPanel → **File Manager** → masuk ke `public_html` (atau subfolder, mis. `public_html/demo`).
2. Upload `argolink-cpanel-ready.zip` → klik kanan → **Extract** (zip ini berisi ISI situs langsung di root zip — tidak perlu pindah-pindah folder).
3. Pastikan `index.php` dan `.htaccess` berada langsung di root tujuan.

**Cara B — FTP (FileZilla):** upload semua isi paket ke `public_html`. Mode transfer *Binary*, pastikan `.htaccess` ikut ter-upload (aktifkan "show hidden files").

> Kalau meng-install di **subfolder** (mis. `public_html/demo/`), buka `.htaccess`
> dan hilangkan tanda `#` pada baris `RewriteBase`, ubah menjadi `RewriteBase /demo/`.

## LANGKAH 4 — Sambungkan Database (edit config)

1. File Manager → `includes/config.php` → **Edit**.
2. Ubah 3 baris ini (pakai nilai dari Langkah 1):

```php
define('DB_NAME', 'usercp_argolink');   // ← nama database
define('DB_USER', 'usercp_argolink');   // ← user database
define('DB_PASS', 'passwordAnda');      // ← password database
```

3. (Disarankan) Ubah juga `SITE_URL` menjadi domain Anda, mis. `https://domainanda.com` — dipakai untuk canonical, sitemap, dan robots.txt.
4. Simpan. Buka `https://domainanda.com` — bila footer situs tampil normal dan halaman layanan/KBLI terbuka cepat, **MySQL sudah tersambung**.
   - Cara cek mode: `https://domainanda.com/glosarium` — mode MySQL memuat data langsung dari database.

## LANGKAH 5 — Aktifkan HTTPS (opsional tapi disarankan)

1. cPanel → **SSL/TLS Status** → *Run AutoSSL* untuk domain (gratis Let's Encrypt).
2. Buka `.htaccess` → hapus tanda `#` pada blok *paksa HTTPS* di bagian bawah.

## Mode fallback (tanpa MySQL)

Kalau kredensial DB salah/MySQL down, situs **tidak mati** — otomatis memakai `data/*.json`
(semua konten tersedia: layanan, KBLI, blog, panduan, halaman statis, FAQ, dst.).
- Daftar & pencarian memakai `data/services.json` (index) & `data/kbli.json`.
- Halaman detail layanan membaca `data/services/<slug>.json`.
- Ingin situs **mati total** saat MySQL gagal (bukan fallback)? Set `DB_FALLBACK_JSON` ke `false` di `includes/config.php`.

## Update data di kemudian hari

- **Via phpMyAdmin:** import ulang `argolink.sql.gz` (skrip otomatis `DROP TABLE` dulu, jadi aman dipakai berulang).
- **Edit manual:** tabel `settings` (telepon/WA/email), `faqs`, `testimonials`, `posts` bisa diedit langsung di phpMyAdmin (tab **Edit** per baris).

## Troubleshooting

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| Halaman putih / 500 | Error PHP | `includes/config.php` → `ENV_DEBUG` ubah ke `true` → refresh → baca pesan error → perbaiki → kembalikan `false` |
| Semua halaman 404 | mod_rewrite mati / `.htaccess` tidak ter-upload | Cek `.htaccess` ikut ter-upload; untuk subfolder set `RewriteBase /subfolder/` |
| Situs jalan tapi data "JSON mode" | Kredensial salah | Ulangi Langkah 1 & 4; pastikan user diberi ALL PRIVILEGES |
| Import gagal "Unknown collation" | MySQL/MariaDB terlalu lama | Pakai hosting PHP 8/MySQL 5.7+ (database memakai `utf8mb4_unicode_ci` — kompatibel luas) |
| Import gagal "max_allowed_packet" | Hosting sangat ketat | Import file `argolink.sql` yang tidak dikompres; statement sudah dipecah ±360 KB |
| Gambar/logo tidak tampil | Folder `assets/` tidak ter-upload | Upload ulang folder `assets/` lengkap |
| URL `?p=` bekerja tapi pretty URL tidak | `.htaccess` diabaikan | Cek `AllowOverride All` (default cPanel) |

## Checklist akhir sebelum go-live

- [ ] 11 tabel terimport, `services` ± 10.916 baris
- [ ] `includes/config.php` sudah diisi kredensial & `ENV_DEBUG = false`
- [ ] Halaman: `/`, `/layanan`, `/kbli`, `/blog`, `/glosarium`, `/wilayah` terbuka normal
- [ ] Tombol WhatsApp membuka chat ke nomor yang benar (edit `CONTACT_WA` di config bila perlu)
- [ ] `https://domainanda.com/sitemap.xml` menampilkan ±13.400 URL
- [ ] AutoSSL aktif + redirect HTTPS di `.htaccess`
- [ ] Submit `https://domainanda.com/sitemap.xml` ke Google Search Console

---

*Database & situs dibuat otomatis dari argolink.web.id (11.849 halaman di-scrape, 0 gagal) + KBLI 2025 resmi PerBPS No. 7 Tahun 2025 (1.559 kode; 01111 = Pertanian Jagung sesuai edisi 2025 — bukan edisi 2020). Tabel `kbli` berisi kolom "mencakup" untuk seluruh kode dan "tidak termasuk" untuk sebagian entri PDF resmi yang memang tidak mencantumkan daftar pengecualian.*
