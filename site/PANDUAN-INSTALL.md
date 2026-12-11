# 📦 PANDUAN INSTALL — Argolink di Shared Hosting (cPanel)

> Tujuan: situs **site/** (PHP + MySQL) jalan di shared hosting dengan **tinggal import** database `database/argolink.sql.gz`.
> Total waktu ± 15 menit. Tidak perlu SSH, semua lewat cPanel.

---

## Isi paket

| Folder/File | Fungsi |
|---|---|
| `index.php` | Router utama (semua URL ditangani di sini) |
| `includes/` | config.php (⚠ **edit ini**), db.php, helpers, layout, views |
| `assets/` | CSS, JS, font Playfair/Jakarta/Mono (lokal), logo |
| `data/` | Cadangan JSON — situs tetap jalan **tanpa MySQL** (mode fallback) |
| `database/argolink.sql.gz` | **Database lengkap** (import ini) — 11 tabel, ±10.9 ribu layanan + 1.559 KBLI + blog + FAQ + testimoni + wilayah + glosarium + perbandingan + lowongan + halaman statis |
| `.htaccess` | Pretty URL, keamanan, cache, kompresi |

**Syarat hosting:** PHP ≥ 7.4 (disarankan 8.x) dengan `pdo_mysql`, MySQL ≥ 5.7 / MariaDB ≥ 10.3, mod_rewrite aktif (standar di semua cPanel).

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
3. Tab **Import** → *Choose File* → pilih `database/argolink.sql.gz` (boleh langsung .gz) → **Go**.
   - Import ± 1–3 menit (file berisi ± 13 ribu baris data).
   - Jika upload dibatasi (umumnya 50 MB, file .gz hanya ± 7 MB — aman).
4. Selesai → pastikan ada **11 tabel**: `services, kbli, posts, glossary, comparisons, hubs, jobs, testimonials, faqs, pages, settings`.
   - Klik `services` → harus terlihat ± 10.916 baris.

## LANGKAH 3 — Upload File ke `public_html`

**Cara A — File Manager (paling mudah):**
1. Zip isi folder `site/` (index.php, includes/, assets/, data/, database/, .htaccess — **bukan folder site-nya**, tapi ISI-nya).
2. cPanel → **File Manager** → masuk ke `public_html` (atau subfolder, mis. `public_html/demo`).
3. Upload zip → klik kanan → **Extract**.
4. Pastikan `index.php` dan `.htaccess` berada langsung di root tujuan.

**Cara B — FTP (FileZilla):** upload semua isi `site/` ke `public_html`. Pastikan mode transfer *Binary* dan file `.htaccess` tidak tersembunyi/terlewat.

## LANGKAH 4 — Sambungkan Database (edit config)

1. File Manager → `includes/config.php` → **Edit**.
2. Ubah 3 baris ini (pakai nilai dari Langkah 1):

```php
define('DB_NAME', 'usercp_argolink');   // ← nama database
define('DB_USER', 'usercp_argolink');   // ← user database
define('DB_PASS', 'passwordAnda');      // ← password database
```

3. Simpan. Buka `https://domainanda.com` — bila footer situs tampil normal dan halaman layanan/KBLI terbuka cepat, **MySQL sudah tersambung**.
   - Cara cek mode: buka halaman `/glosarium` — di mode MySQL data langsung dari database.

## LANGKAH 5 — Aktifkan HTTPS (opsional tapi disarankan)

1. cPanel → **SSL/TLS Status** → *Run AutoSSL* untuk domain (gratis Let's Encrypt).
2. Buka `.htaccess` → hapus tanda `#` pada blok *paksa HTTPS* di bagian bawah.

## Mode fallback (tanpa MySQL)

Kalau kredensial DB salah/MySQL down, situs **tidak mati** — otomatis memakai `data/*.json`.
- Daftar & pencarian memakai `data/services.json` (index) & `data/kbli.json`.
- Halaman detail layanan membaca `data/services/<slug>.json`.
- Untuk kembali ke mode MySQL: benarkan kredensial — tidak perlu restart apa pun.

## Autodeploy — update situs otomatis dari GitHub

Ada **dua jalur**; pilih salah satu (bisa keduanya).

### Jalur A — Git™ Version Control cPanel (disarankan, "gitlink")

1. cPanel → **Git™ Version Control** → **Create**:
   - *Clone URL*: `https://github.com/gunaracorp/argolink-shared-hosting.git`
   - *Repository Path*: biarkan default (mis. `repositories/argolink-shared-hosting`)
   → klik **Create** (clone ± 1–5 menit, repo berisi data besar).
2. Masuk repo → **Manage** → tab **Pull or Push** → **Pull from Remote** (ambil versi terbaru).
3. Buka tab **Deploy** → **Deploy Head Commit** → cPanel menjalankan `.cpanel.yml`:
   semua isi `site/` disalin ke `public_html`, dan **config.php Anda dilindungi** — file
   itu dibackup otomatis sebelum deploy lalu dipulihkan setelahnya, jadi kredensial
   database tidak pernah tertimpa versi template.
4. **Untuk update berikutnya:** cukup buka repo di cPanel → **Pull** → **Deploy**.
   GitHub push perubahan → Anda pull → situs langsung ter-update.

> Repo juga berisi `docs/` (demo GitHub Pages) — folder itu ikut ter-clone tapi TIDAK ikut dideploy, karena `.cpanel.yml` hanya menyalin isi `site/`.

### Jalur B — GitHub Actions via FTP (tanpa Git di cPanel)

1. GitHub → repo **Settings → Secrets and variables → Actions → New repository secret**, tambahkan:
   `FTP_SERVER` (mis. `ftp.domainanda.com`), `FTP_USERNAME`, `FTP_PASSWORD`, `FTP_PORT` (biasanya `21`).
2. Selesai — workflow `.github/workflows/deploy-ftp.yml` otomatis berjalan **setiap push ke main**,
   mengunggah isi `site/` ke `public_html` via FTP (folder `data/services` & `database` dilewatkan
   agar cepat; situs berjalan penuh dari MySQL).
3. Bisa juga dijalankan manual: tab **Actions** → *Deploy ke cPanel via FTP* → **Run workflow**.

### Proteksi yang sudah terpasang otomatis

File `.htaccess` berisi `Require all denied` sudah menyertai folder `database/`,
`data/`, dan `includes/` — dump SQL (± 55 MB) dan fallback JSON **tidak bisa diunduh
publik** lewat browser, sementara PHP tetap membacanya secara normal.

## Update data di kemudian hari

- **Via phpMyAdmin:** import ulang `argolink.sql.gz` (skrip otomatis `DROP TABLE` dulu, jadi aman dipakai berulang).
- **Edit manual:** tabel `settings` (telepon/WA/email), `faqs`, `testimonials`, `posts` bisa diedit langsung di phpMyAdmin (tab **Edit** per baris).

## Troubleshooting

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| Halaman putih / 500 | Error PHP | `includes/config.php` → `ENV_DEBUG` ubah ke `true` → refresh → baca pesan error → perbaiki → kembalikan `false` |
| Semua halaman 404 | mod_rewrite mati | cPanel → *MultiPHP INI / Apache* biasanya aktif; cek `.htaccess` ikut ter-upload; coba `RewriteBase /` (atau `/subfolder/`) |
| Situs jalan tapi data "JSON mode" | Kredensial salah | Ulangi Langkah 1 & 4; pastikan user diberi ALL PRIVILEGES |
| Import gagal "Unknown collation" | MySQL terlalu lama | Pakai hosting PHP 8/MySQL 5.7+; atau import file `argolink.sql` (non-gz) |
| Gambar/logo tidak tampil | Folder `assets/` tidak ter-upload | Upload ulang folder `assets/` lengkap |
| URL `?p=` bekerja tapi pretty URL tidak | `.htaccess` diabaikan | Cek `AllowOverride All` (default cPanel) |

## Checklist akhir sebelum go-live

- [ ] 11 tabel terimport, `services` ± 10.916 baris
- [ ] `includes/config.php` sudah diisi kredensial & `ENV_DEBUG = false`
- [ ] Halaman: `/`, `/layanan`, `/kbli`, `/blog`, `/glosarium`, `/wilayah` terbuka normal
- [ ] Tombol WhatsApp membuka chat ke nomor yang benar (edit `CONTACT_WA` di config bila perlu)
- [ ] AutoSSL aktif + redirect HTTPS di `.htaccess`
- [ ] Autodeploy terpasang (Git cPanel **atau** secrets FTP di GitHub) — update situs cukup pull & deploy
- [ ] Submit `https://domainanda.com/sitemap.xml` ke Google Search Console

---

*Database & situs dibuat otomatis dari argolink.web.id (11.849 halaman di-scrape, 0 gagal) + KBLI 2025 resmi PerBPS 7/2025. Tabel `kbli` berisi kolom "mencakup" untuk seluruh 1.559 kode dan "tidak termasuk" untuk 571 kode (sebagian entri PDF resmi memang tidak mencantumkan daftar pengecualian).*
