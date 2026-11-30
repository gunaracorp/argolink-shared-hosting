<div align="center">

# 🚀 Argolink — Static Build untuk Shared Hosting

**Build statis siap-unggah (HTML + CSS + JS + PHP glue) dari platform Argolink v3.2.0 "Shared Hosting Ready"**
[![Version](https://img.shields.io/badge/version-3.2.0-0E7A55?style=for-the-badge&labelColor=0A3D2E)](nextjs-source/WORKLOG.md)
[![Static](https://img.shields.io/badge/output-HTML%2FCSS%2FJS%20%2B%20PHP-0E7A55?style=flat-square)](#-cara-upload)
[![Harga](https://img.shields.io/badge/harga-jasa%20%2B50%25-E8B942?style=flat-square)](#-kebijakan-harga-v320)

</div>

---

## 📦 Apa isi repo ini?

| Folder / file | Fungsi |
| --- | --- |
| `index.html`, `404.html`, `*.html` (±2.700 halaman) | Situs Argolink yang sudah di-prerender — katalog 500 layanan + Katalog Premium v2 (PP-XXX) + Pro v3 (PP3-XXX), trio unggulan IATA/PPIU/PIHK, virtual office, pajak, PMI, blog, FAQ, wilayah |
| `.htaccess` | Pretty-URL (`/layanan/nib` → `layanan/nib.html`), rewrite form → PHP, ErrorDocument 404, kompresi gzip, cache header |
| `api/leads.php` · `api/subscribe.php` | Penangkap form landing (kontrak JSON **identik** dengan route Next.js asli) — tersimpan ke CSV |
| `_data/` | Lokasi CSV lead/subscriber (dilindungi `deny-all`, tidak bisa diakses publik) |
| `sitemap.xml` + `sitemap/*.xml` | Sitemap statis (index + 16 seksi, hanya URL yang benar-benar ada) |
| `feed.xml`, `llms.txt`, `llms-full.txt`, `robots.txt`, `manifest.json` | SEO & mesin-baca AI |
| `_next/static/` | Aset build Next.js (JS/CSS/font, sudah hashed + cacheable) |
| `nextjs-source/` | **Kode sumber lengkap** Next.js 16 + TypeScript + pipeline build statis — untuk rebuild / pengembangan |

---

## 🗂️ Cara Upload

### cPanel / hosting Apache biasa

1. Unduh repo ini (Code → Download ZIP) lalu ekstrak.
2. Upload **seluruh isi** folder (bukan foldernya) ke `public_html/`
   — atau upload ZIP-nya lalu **Extract** di File Manager.
3. Selesai. Buka domain Anda — halaman langsung tampil, tanpa setup.

### InfinityFree / 000webhost (hosting gratis)

- Sama seperti di atas; pastikan `.htaccess` ikut ter-upload
  (di File Manager, aktifkan tampilan file tersembunyi).
- PHP versi 7.4+ sudah cukup untuk `api/*.php`.
- Catatan ukuran: build ini ±1,5 GB / ±16 ribu file. Bila kuota disk
  terbatas, hapus `*.txt` payload navigasi (folder `__next.*` dan
  `*.txt` di samping `.html`) — situs tetap berfungsi, hanya
  prefetch antar-halaman yang dimatikan.

### Apa yang BEKERJA di shared hosting

✅ Semua halaman & konten · ✅ Katalog berharga (kupon, v2, v3) ·
✅ Form konsultasi & kursus email (→ CSV, dicek di `_data/`) ·
✅ Tombol WhatsApp · ✅ SEO lengkap (JSON-LD, sitemap, RSS, llms.txt)

### Apa yang TIDAK (butuh server Node + PostgreSQL — deploy `nextjs-source/` ke VPS bila perlu)

❌ Checkout escrow Midtrans/Tripay · ❌ Panel admin Mission Control ·
❌ Chat ARGO AI · ❌ CMS blog dinamis (artikel statis tetap tampil)

---

## 📈 Kebijakan harga v3.2.0

Seluruh **harga jasa Argolink** naik **+50%** dari v3.1.0 (keputusan owner,
2026-11-30) — seragam di checkout, katalog kupon + v2/v3, virtual office,
pajak, PMI, sertifikasi, mitra, konten SEO/AI, JSON-LD & llms.txt.

| Contoh produk | v3.1.0 | **v3.2.0** |
| --- | --- | --- |
| NIB & OSS-RBA | Rp 455.000 | **Rp 682.500** |
| Pendirian PT | Rp 4.550.000 | **Rp 6.825.000** |
| IATA GoLite | Rp 13.650.000 | **Rp 20.475.000** |
| Sertifikasi PPIU | Rp 15.750.000 | **Rp 23.625.000** |
| Sertifikasi PIHK | Rp 26.250.000 | **Rp 39.375.000** |
| GO UMRAH (paket penuh) | Rp 45.000.000 | **Rp 67.500.000** |
| GO HAJI PLUS (paket penuh) | Rp 80.000.000 | **Rp 120.000.000** |

**Sengaja tidak naik:** biaya resmi negara (PNBP/paspor/uji lab), honorarium
notaris, bank garansi, modal disetor, deposito, denda, gaji, ambang omzet.
Detail lengkap: [`nextjs-source/WORKLOG.md`](nextjs-source/WORKLOG.md) → v3.2.0.

---

## 🛠️ Rebuild dari kode sumber

```bash
cd nextjs-source
npm install                          # set DATABASE_URL=bogus agar postinstall lolos
DATABASE_URL=postgresql://b:b@127.0.0.1:5432/b BUILD_SLUG_LIMIT=1200 npm run build:static
```

- Output `out/` = folder yang sama dengan isi repo ini (root).
- `BUILD_SLUG_LIMIT=1200` mem-prerender katalog berharga v2/v3 + 200 halaman
  wilayah (hemat disk). Tanpa env itu → pre-render penuh ±12 ribu halaman
  (butuh disk besar). Halaman di luar limit 404 di hosting statis — sitemap
  otomatis hanya mencantumkan URL yang ada.
- Detail arsitektur pipeline: `nextjs-source/scripts/build-static.mjs`.

---

<div align="center">

**Argolink — PT Arofah Global Sistem Link** · argolink.com ·
Sumber: [gunara10/argolink](https://github.com/gunara10/argolink)

</div>
