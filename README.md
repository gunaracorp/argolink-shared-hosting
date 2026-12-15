<div align="center">

# 🛡️ ARGOLINK — Website PHP untuk Shared Hosting (cPanel)

**Pusat Akreditasi & Sertifikasi PPIU PIHK Indonesia (PASTI)**
PT Arofah Global Sistem Link · Desain hijau-emas v3.3 · PHP 7.4+ / MySQL atau fallback JSON

</div>

---

## Struktur repo (bersih — total ±140 file, 14 MB)

| Path | Fungsi |
|---|---|
| `site/` | **Aplikasi lengkap yang di-deploy** — salin isinya ke `public_html` |
| `site/index.php` | Router utama (beranda, layanan, KBLI, blog, dll.) |
| `site/includes/` | `config.php` (kredensial), `db.php`, `helpers.php`, `layout.php`, `views.php` |
| `site/assets/` | `style.css` (design system hijau-emas), `app.js`, font lokal, gambar |
| `site/data/` | Fallback JSON: `services.json` (indeks), `services-shards/` (101 shard gzip detail layanan), dsb. |
| `site/database/` | `argolink.sql.gz` — dump MySQL untuk import pertama |
| `.cpanel.yml` | Autodeploy cPanel (Git™ Version Control) |
| `.github/workflows/` | CI: `php -l` lint + deploy FTP cadangan |

> Histori lengkap build statis Next.js (±29.000 file) tetap tersimpan di branch **`backup/nextjs-static-export-2026`** — tidak dihapus, hanya keluar dari `main` agar GitHub tidak menampilkan *"Sorry, we had to truncate this directory to 1,000 files."*

## Deployment utama — Autodeploy cPanel (Git)

1. **cPanel → Git™ Version Control → Manage** repo `argolink-shared-hosting` (sudah terpasang).
2. Tab **Pull or Deploy**: klik **Update From Remote** lalu **Deploy Head Commit**.
   Deploy menjalankan `.cpanel.yml`: menyalin `site/.` → `$HOME/public_html` dan memulihkan `includes/config.php` Anda (tidak pernah ditimpa).
3. Untuk **deploy otomatis tiap push**: di halaman yang sama, aktifkan toggle **"Automatically deploy..."** / **"Deploy when a commit is pushed"**.

## Deployment cadangan — GitHub Actions (FTP)

Workflow `deploy-ftp.yml` mengunggah `site/` → `public_html` via FTP setiap push ke `main` (dengan gate lint PHP dulu). Aktifkan dengan menambah 4 repository secrets:

`FTP_SERVER` · `FTP_USERNAME` · `FTP_PASSWORD` · `FTP_PORT` (biasanya 21)

## Install pertama

1. Import `site/database/argolink.sql.gz` ke MySQL cPanel (phpMyAdmin → Import; file sudah gzip).
2. Salin `site/includes/config.php` (di server akan dibuat otomatis saat deploy pertama), isi host/nama DB/user/pass MySQL.
3. Buka domain — selesai. Tanpa MySQL, situs tetap hidup dari fallback JSON.

## Catatan teknis penting

- **Detail layanan dibaca dari shard gzip** (`data/services-shards/<ab>.jsonl.gz`, 101 shard): repo tetap < 1000 file per folder, dan memori hosting aman (satu shard ±1 MB dibaca saat dibutuhkan).
- **`site/.htaccess`** adalah router Apache (pretty URL → `index.php`, keamanan header, kompresi, cache). Versi ini sudah benar untuk aplikasi PHP — versi lama di `site/` masih gaya Next.js dan bisa membuat pretty URL 404.
- Setelah mengubah kode PHP: jalankan lint lokal `php -l site/index.php` atau biarkan GitHub Actions memverifikasi sebelum deploy.
