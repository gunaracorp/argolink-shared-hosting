<div align="center">

# 🛡️ ARGOLINK — Static Build untuk Shared Hosting

**Build statis siap-unggah dari platform Argolink v3.2.1 "Shared Hosting Ready"**
Pusat Perizinan Terlengkap & Terpercaya · Sertifikasi PPIU & PIHK No. 1 di Indonesia

[![Version](https://img.shields.io/badge/version-3.2.1-0E7A55?style=for-the-badge&labelColor=0A3D2E)](#-riwayat-versi)
[![Halaman](https://img.shields.io/badge/halaman_statis-±2.700-0E7A55?style=for-the-badge&labelColor=0A3D2E)](#-fitur-utama)
[![PHP App](https://img.shields.io/badge/php_app_%2B_MySQL-FIXED_12_bug-0E7A55?style=for-the-badge&labelColor=0A3D2E)](#-dua-jalur-deploy)
[![Output](https://img.shields.io/badge/output-HTML·CSS·JS·PHP-0E7A55?style=for-the-badge&labelColor=0A3D2E)](#-yang-bekerja-di-shared-hosting)
[![Demo](https://img.shields.io/badge/🌐_demo_web-live-E8B942?style=for-the-badge&labelColor=0A3D2E)](#-demo-web)

**[🌐 LIHAT DEMO WEB LIVE](https://gunaracorp.github.io/argolink-shared-hosting/)** ·
**[📦 Cara Deploy 5 Menit](#-deploy-5-menit)** ·
**[🛠️ Paket PHP+MySQL FIXED (12 bug)](#-dua-jalur-deploy--paket-phpmysql-fixed)** ·
**[💰 Kebijakan Harga v3.2.0](#-kebijakan-harga-v320)**

<br>

| Tampilan Desktop | Tampilan Mobile |
|:---:|:---:|
| ![Demo desktop](docs/assets/screenshot-desktop.jpg) | ![Demo mobile](docs/assets/screenshot-mobile.jpg) |

<sub>*Demo web statis di `docs/` — di-host di GitHub Pages sebagai pratinjau "website berjalan baik". Di hosting sungguhan, seluruh ±2.700 halaman + form PHP aktif.*</sub>

</div>

---

## 📑 Daftar Isi

1. [Tentang Proyek Ini](#-tentang-proyek-ini)
2. [Dua Jalur Deploy & Paket PHP+MySQL FIXED](#-dua-jalur-deploy--paket-phpmysql-fixed)
3. [Demo Web](#-demo-web)
4. [Fitur Utama](#-fitur-utama)
5. [Yang Bekerja di Shared Hosting](#-yang-bekerja-di-shared-hosting)
6. [Deploy 5 Menit](#-deploy-5-menit)
7. [Struktur Repositori](#-struktur-repositori)
8. [Arsitektur](#-arsitektur)
9. [Kebijakan Harga v3.2.0](#-kebijakan-harga-v320)
10. [Rebuild dari Kode Sumber](#️-rebuild-dari-kode-sumber)
11. [SEO & AI Discoverability](#-seo--ai-discoverability)
12. [Memastikan Situs Berjalan Baik (QA)](#-memastikan-situs-berjalan-baik-qa)
13. [Troubleshooting & FAQ](#-troubleshooting--faq)
14. [Riwayat Versi](#-riwayat-versi)
15. [Kredit & Kontak](#-kredit--kontak)

---

## 🏢 Tentang Proyek Ini

Repo ini berisi **hasil build statis** (HTML + CSS + JS + PHP glue) dari platform **Argolink** — situs jasa perizinan & sertifikasi usaha milik **PT Arofah Global Sistem Link** (NIB `2503250053856`, KBLI 79121 & 79122, Tasikmalaya). Target utamanya adalah **shared hosting Apache murah** (cPanel, idwebhost, InfinityFree, 000webhost, dsb.): unggah → langsung jalan, **tanpa Node.js, tanpa database, tanpa setup**.

| Angka Penting | Nilai |
| --- | --- |
| Halaman statis ter-prerender | **±2.700** (katalog 500 layanan + Katalog Premium v2 `PP-XXX` + Pro v3 `PP3-XXX`) |
| Total file build | ±16.000 file · ±1,5 GB |
| Divisi layanan | **31 divisi** · 140+ layanan aktif di katalog |
| Jangkauan | **38 provinsi** · **514+ kabupaten/kota** |
| Virtual office | **48 lokasi** di 30 kota |
| Layanan unggulan | NIB 1 hari · PT 3 hari · PPIU · PIHK · IATA · Halal · BPOM · PBG/SLF |
| Instansi yang diproses | OSS-RBA, Kemenkumham, DJP, BPJPH, BPOM, Kemenag, ESDM, LPJK + 12 lainnya |

> 💡 **Kenapa build statis?** Karena 90% nilai bisnis (katalog, harga, panduan, SEO, form lead) tidak butuh server dinamis. Shared hosting Rp15rb/bulan sudah lebih dari cukup — sementara fitur transaksional penuh tetap tersedia lewat deploy VPS dari [`nextjs-source/`](nextjs-source).

---

## 🚚 Dua Jalur Deploy & Paket PHP+MySQL FIXED

Repo ini menyediakan **dua varian deploy** untuk kebutuhan berbeda. Pilih satu — keduanya jalan di shared hosting cPanel biasa tanpa Node.js/VPS:

| | **Jalur A — Build Statis (root repo)** | **Jalur B — Aplikasi PHP+MySQL (`site/`)** |
| --- | --- | --- |
| Isi | ±2.700 halaman HTML ter-prerender + form PHP (CSV) | **Aplikasi PHP penuh**: router tunggal + MySQL, ±10.916 layanan, 1.559 KBLI, blog, glosarium, wilayah, dll. |
| Database | ❌ tidak perlu | ✅ MySQL 11 tabel (`database/argolink.sql.gz`, import via phpMyAdmin) |
| Instalasi | Upload → jalan (±5 menit) | Buat DB → import SQL → upload → edit `config.php` (±15 menit) |
| Katalog terbesar | 500 layanan inti + katalog v2/v3 (prerender) | **Seluruh 10.916 layanan** + pencarian server-side |
| Mode pengaman | — | **Fallback JSON**: MySQL mati → situs tetap jalan penuh dari `data/*.json` |
| Cocok untuk | Hosting sangat kecil / kuota 1 GB | Situs utama perusahaan dengan katalog penuh |
| Dokumen | bagian ini | [`site/PANDUAN-INSTALL.md`](site/PANDUAN-INSTALL.md) · [`site/CATATAN-FIX.md`](site/CATATAN-FIX.md) |

> 🛠️ **v3.2.1 "PHP App FIXED & Hardened"** — aplikasi `site/` telah melalui audit menyeluruh: **12 bug asli diperbaiki** (halaman 404 dobel yang tersembunyi, pencarian mati, kalkulator PPh 21 salah PTKP, seksi KBLI kosong, konsumsi memori berlebih penyebab 500 di hosting kecil, dan lainnya) plus **data database diperbaiki** (seksi A–U untuk 1.559 kode KBLI 2025). Semua diverifikasi otomatis: `php -l` + smoke test **43 rute** (0 error) + sitemap 13.405 URL. Rincian lengkap: [`site/CATATAN-FIX.md`](site/CATATAN-FIX.md) · log kerja: [`nextjs-source/WORKLOG.md`](nextjs-source/WORKLOG.md).

**Deploy Jalur B ringkas:** (1) buat database + user di cPanel → MySQL® Databases; (2) import `site/database/argolink.sql.gz` via phpMyAdmin; (3) upload isi `site/` ke `public_html` (atau pakai zip cPanel-ready bila tersedia); (4) isi `DB_NAME`/`DB_USER`/`DB_PASS` di `site/includes/config.php`; (5) aktifkan AutoSSL. Panduan bergambar langkah-demi-langkah: [`site/PANDUAN-INSTALL.md`](site/PANDUAN-INSTALL.md).

---

## 🌐 Demo Web

Seluruh isi folder `docs/` pada repo ini di-deploy ke **GitHub Pages** sebagai demo pratinjau:

> ### 👉 [https://gunaracorp.github.io/argolink-shared-hosting/](https://gunaracorp.github.io/argolink-shared-hosting/)

Demo ini bukan satu halaman — **super web app 10 halaman + 1.559 halaman detail KBLI** yang membuktikan situs berjalan baik pada hosting statis murni:

| Halaman | Isi & Interaktivitas |
| --- | --- |
| `index.html` | Landing: hero, statistik animasi, trio harga, bundel, testimoni, FAQ |
| `katalog.html` | **144 layanan asli** dari 31 kategori — live search + filter, harga v3.2.0 riil, tombol WhatsApp per-layanan |
| `kbli.html` | **Database KBLI 2025 penuh (PerBPS 7/2025): 1.559 kode + 1.559 halaman detail** (`kbli/<kode>-<slug>.html`) — 21 seksi, 87 golongan pokok, 519 subgolongan, deskripsi resmi BPS per kode, live search + filter sektor |
| `kalkulator.html` | 4 tab aktif: **biaya 124 layanan ber-harga**, PPh 21 (bracket UU HPP + PTKP), PPh Final UMKM 0,5% (PP 23/2018), PPN 11% |
| `paket.html` | Trio PPIU/PIHK/IATA + bundel GO UMRAH/GO HAJI PLUS + tabel "termasuk vs terpisah" |
| `wilayah.html` | 38 provinsi (nyata) + pencarian instan |
| `blog.html` | 13 artikel asli — tautan ke versi lengkap di GitHub |
| `tentang.html` · `konsultasi.html` · `faq.html` | Profil legal, **form → WhatsApp berfungsi nyata tanpa backend**, 12 FAQ |

Semuanya responsif dari 375px hingga desktop, dengan pencarian global **Ctrl+K lintas halaman**.

> ⚠️ Catatan jujur: di GitHub Pages **form PHP tidak aktif** (Pages hanya melayani file statis). Di shared hosting sungguhan, `api/leads.php` & `api/subscribe.php` langsung bekerja menangkap form ke CSV. Demo juga mengambil **data asli platform** — nama, harga v3.2.0, nomor NIB, layanan, dan kontak — bukan konten dummy.

---

## ✨ Fitur Utama

- 📄 **±2.700 halaman ter-prerender** — katalog 500 layanan inti + Katalog Premium v2 (`PP-XXX`) + Pro v3 (`PP3-XXX`), trio unggulan IATA/PPIU/PIHK, virtual office, pajak, PMI, blog, FAQ, dan 200+ halaman wilayah.
- 🧰 **Toolkit Super** — Kalkulator Biaya, Kalkulator Pajak (PPh 21 / UMKM / PPN), Database KBLI, AI Cek Dokumen, Perbandingan Badan Usaha, AI Roadmap 12 Bulan, Pusat FAQ, Direktori Kanal Resmi.
- 🔗 **Pretty URL** — `/layanan/nib` otomatis di-rewrite ke `layanan/nib.html` via `.htaccess` (tanpa ekstensi `.html` di browser).
- 📥 **Form → CSV tanpa database** — `api/leads.php` (form konsultasi) dan `api/subscribe.php` (kursus email) dengan **kontrak JSON identik** dengan route Next.js asli; hasil tersimpan di `_data/` yang dilindungi `deny-all`.
- ⚡ **SEO lengkap** — `sitemap.xml` (index + 16 seksi, hanya URL yang benar-benar ada), `robots.txt`, `feed.xml` (RSS), `manifest.json`, dan **JSON-LD** di tiap halaman.
- 🤖 **AI discoverability** — `llms.txt` + `llms-full.txt` siap dibaca mesin AI/LLM.
- 🎨 **Aset hashed & cacheable** — `_next/static/` berisi JS/CSS/font dengan nama ber-hash (cache-busting aman + header cache long di `.htaccess`).
- 📱 **Responsif penuh** — teruji 0 piksel overflow horizontal pada viewport 375px (mobile) hingga 1440px (desktop), di **semua 10 halaman demo**.
- 🧮 **Kalkulator pajak sesuai regulasi** — PPh 21 memakai bracket Pasal 17 UU HPP + PTKP (PMK 101/2016); PPh Final UMKM 0,5% PP 23/2018 dengan peringatan omzet > Rp 4,8 M; PPN 11% + catatan barang mewah. Hasil terverifikasi silang dengan hitung manual.

---

## ✅ Yang Bekerja di Shared Hosting

| ✅ Bekerja out-of-the-box | ❌ Tidak (butuh VPS + Node + PostgreSQL) |
| --- | --- |
| Semua halaman & konten (±2.700 halaman) | Checkout escrow Midtrans/Tripay |
| Katalog berharga (kupon, v2, v3) | Panel admin *Mission Control* |
| Form konsultasi & kursus email → CSV di `_data/` | Chat ARGO AI |
| Tombol WhatsApp & seluruh CTA | CMS blog dinamis (artikel statis tetap tampil) |
| SEO lengkap (JSON-LD, sitemap, RSS, llms.txt) | Registrasi user / login |

> Butuh fitur kolom kanan? Deploy [`nextjs-source/`](nextjs-source) ke VPS — kode sumber lengkapnya disertakan.

---

## 🚀 Deploy 5 Menit

### Jalur A — cPanel / hosting Apache biasa

1. Unduh repo ini (**Code → Download ZIP**) lalu ekstrak.
2. Upload **seluruh isi** folder (bukan foldernya) ke `public_html/`
   — atau upload ZIP-nya lalu **Extract** langsung di File Manager.
3. Selesai. Buka domain Anda — halaman langsung tampil, tanpa setup.

### Jalur B — InfinityFree / 000webhost (hosting gratis)

- Sama seperti Jalur A; pastikan **`.htaccess` ikut ter-upload**
  (di File Manager, aktifkan tampilan file tersembunyi).
- **PHP 7.4+** sudah cukup untuk `api/*.php`.
- 📦 Catatan ukuran: build ini ±1,5 GB / ±16 ribu file. Bila kuota disk terbatas, hapus payload navigasi `*.txt` (`__next.*` dan `*.txt` di samping `.html`) — **situs tetap berfungsi**, hanya prefetch antar-halaman yang dimatikan.

### Jalur C — Pratinjau statis via GitHub Pages (yang dipakai demo ini)

- Folder `docs/` berisi satu halaman demo mandiri (`index.html`) — nol dependensi, nol build.
- Aktifkan di GitHub: **Settings → Pages → Source: `main` / folder `docs`**.

### Verifikasi pascadeploy

```bash
# Halaman utama OK (HTTP 200)?
curl -I https://domainanda.com/

# Pretty URL berfungsi (harus 200, bukan 404)?
curl -I https://domainanda.com/layanan/nib

# API form hidup (harus 4xx/JSON — bukan 500)?
curl -i -X POST https://domainanda.com/api/leads -H "Content-Type: application/json" -d '{}'
```

---

## 🗂️ Struktur Repositori

```text
argolink-shared-hosting/
├── index.html · 404.html · *.html     # ±2.700 halaman ter-prerender
├── */index.html                        # halaman dalam folder (wilayah, blog, dsb.)
├── .htaccess                           # pretty URL, rewrite form→PHP, gzip, cache, 404
├── api/
│   ├── leads.php                       # penangkap form konsultasi → CSV
│   └── subscribe.php                   # penangkap form kursus email → CSV
├── _data/                              # lokasi CSV lead/subscriber (dilindungi deny-all)
├── _next/static/                       # aset build Next.js (JS/CSS/font, hashed)
├── docs/                               # 🌐 DEMO WEB SUPER APP GitHub Pages (statis)
│   ├── index.html                      # landing demo
│   ├── katalog.html                    # 144 layanan asli + search & filter kategori
│   ├── kbli.html                       # indeks 1.559 kode KBLI 2025 (PerBPS 7/2025)
│   ├── kbli/                           # 1 KBLI = 1 halaman detail (1.559 halaman)
│   ├── kalkulator.html                 # biaya layanan · PPh 21 · UMKM 0,5% · PPN
│   ├── paket.html · wilayah.html · blog.html
│   ├── tentang.html · konsultasi.html · faq.html
│   └── assets/                         # style.css · app.js · screenshot README
├── sitemap.xml + sitemap/*.xml         # sitemap statis (index + 16 seksi)
├── feed.xml · robots.txt · manifest.json · llms.txt · llms-full.txt
├── site/                               # 🛠️ APLIKASI PHP+MySQL (Jalur B, FIXED v3.2.1)
│   ├── index.php                       # router utama (semua URL)
│   ├── includes/                       # config (edit DB di sini) · db · views · layout · helpers
│   ├── assets/                         # CSS · JS · font lokal · logo
│   ├── data/                           # fallback JSON lengkap (situs jalan tanpa MySQL)
│   ├── database/argolink.sql(.gz)      # 11 tabel — import via phpMyAdmin
│   ├── robots.php · .htaccess          # SEO + pretty URL + keamanan
│   ├── PANDUAN-INSTALL.md              # panduan instalasi cPanel langkah-demi-langkah
│   └── CATATAN-FIX.md                  # dokumentasi 12 perbaikan bug v3.2.1
└── nextjs-source/                      # 💻 KODE SUMBER LENGKAP Next.js 16 + TS
    ├── scripts/build-static.mjs        # pipeline build statis
    ├── WORKLOG.md                      # log versi & keputusan (v3.0.0 → v3.2.1)
    └── …                               # app router, komponen, data layanan
```

---

## 🏗️ Arsitektur

```mermaid
flowchart LR
    A[Pengunjung] --> B[Apache / LiteSpeed<br>shared hosting]
    B --> C{Permintaan}
    C -->|/layanan/nib| D[(HTML ter-prerender<br>±2.700 halaman)]
    C -->|_next/static/*| E[Aset hashed<br>JS · CSS · font]
    C -->|POST /api/leads| F[leads.php]
    C -->|POST /api/subscribe| G[subscribe.php]
    F --> H[( _data/leads.csv )]
    G --> I[( _data/subscribers.csv )]
    D --> J[SEO: JSON-LD · sitemap · RSS · llms.txt]
```

**Kunci desain:** platform Next.js asli dirakit ulang menjadi file statis lewat pipeline `scripts/build-static.mjs`; semua interaksi dinamis non-transaksional (form lead) diturunkan menjadi *PHP glue* dengan **kontrak JSON yang identik** — sehingga frontend tidak perlu diubah sama sekali saat pindah dari VPS ke shared hosting.

---

## 💰 Kebijakan Harga v3.2.0

Seluruh **harga jasa Argolink** naik **+50%** dari v3.1.0 (keputusan owner, **30 November 2026**) — berlaku seragam di checkout, katalog kupon + v2/v3, virtual office, pajak, PMI, sertifikasi, mitra, konten SEO/AI, JSON-LD & `llms.txt`.

| Contoh produk | v3.1.0 | **v3.2.0** |
| --- | ---: | ---: |
| NIB & OSS-RBA | Rp 455.000 | **Rp 682.500** |
| Pendirian PT | Rp 4.550.000 | **Rp 6.825.000** |
| IATA GoLite | Rp 13.650.000 | **Rp 20.475.000** |
| Sertifikasi PPIU | Rp 15.750.000 | **Rp 23.625.000** |
| Akreditasi PIHK | Rp 26.250.000 | **Rp 39.375.000** |
| GO UMRAH (paket penuh) | Rp 45.000.000 | **Rp 67.500.000** |
| GO HAJI PLUS (paket penuh) | Rp 80.000.000 | **Rp 120.000.000** |

**Sengaja tidak naik:** biaya resmi negara (PNBP/paspor/uji lab), honorarium notaris, bank garansi, modal disetor, deposito, denda, gaji, ambang omzet — komponen ini selalu dikembalikan sebesar-besarnya sesuai tagihan instansi.
Detail lengkap: [`nextjs-source/WORKLOG.md`](nextjs-source/WORKLOG.md) → v3.2.0.

---

## 🛠️ Rebuild dari Kode Sumber

```bash
cd nextjs-source
npm install                          # set DATABASE_URL=bogus agar postinstall lolos
DATABASE_URL=postgresql://b:b@127.0.0.1:5432/b BUILD_SLUG_LIMIT=1200 npm run build:static
```

- Output `out/` = folder yang sama dengan isi repo ini (root).
- `BUILD_SLUG_LIMIT=1200` mem-prerender katalog berharga v2/v3 + 200 halaman wilayah (hemat disk). **Tanpa** env itu → pre-render penuh ±12 ribu halaman (butuh disk besar). Halaman di luar limit akan 404 di hosting statis — sitemap otomatis hanya mencantumkan URL yang ada.
- Detail arsitektur pipeline: [`nextjs-source/scripts/build-static.mjs`](nextjs-source/scripts/build-static.mjs).

---

## 🔍 SEO & AI Discoverability

| Aset | Fungsi |
| --- | --- |
| `sitemap.xml` + `sitemap/*.xml` | Index + 16 seksi; **hanya URL yang benar-benar ada** di build (sinkron dengan `BUILD_SLUG_LIMIT`) |
| `robots.txt` | Mengarahkan crawler ke sitemap & feed |
| `feed.xml` | RSS artikel blog |
| `llms.txt` / `llms-full.txt` | Ringkasan struktur situs untuk mesin AI (ChatGPT, Perplexity, dkk.) |
| JSON-LD per halaman | LocalBusiness/Product/FAQ schema untuk rich result Google |

---

## 🧪 Memastikan Situs Berjalan Baik (QA)

Checklist yang **sudah dijalankan** pada demo `docs/` sebelum rilis (dan cara mengulanginya sendiri):

| Pemeriksaan | Hasil | Cara mengulang |
| --- | --- | --- |
| Link internal 10 halaman | ✅ **semua valid** | parse `href="*.html"` vs file di `docs/` |
| Link 1.559 halaman KBLI | ✅ **semua valid** (indeks→detail & detail→detail) | idem, termasuk `docs/kbli/` |
| Struktur KBLI 2025 vs resmi | ✅ **87 golongan pokok & 519 subgolongan PERSIS** angka resmi BPS | hitung prefix unik di dataset |
| Overflow horizontal @1440px | ✅ **0 px di 10 halaman + sampel detail KBLI** | Playwright `scrollWidth - clientWidth` |
| Overflow horizontal @375px (mobile) | ✅ **0 px** di halaman yang sama | idem, viewport 375 |
| Error JavaScript runtime | ✅ **nol error** | Playwright `page.on('pageerror')` |
| Render dinamis | ✅ katalog 144 kartu · KBLI 1559 · wilayah 38 · blog 13 · FAQ 12 | buka halaman, hitung selector |
| Kalkulator PPh 21 | ✅ netto 180 jt TK/0 → **Rp 12.900.000** (cocok hitung manual) | isi `#netto`, klik hitung |
| Counter statistik tanpa JS | ✅ nilai final langsung di HTML (no-JS safe) | matikan JS → angka tetap benar |
| Screenshot visual desktop + mobile | ✅ lolos | `docs/assets/` |

**Uji cepat di lokal** (meniru shared hosting, tanpa PHP):

```bash
cd argolink-shared-hosting
python3 -m http.server 8080     # buka http://localhost:8080
# atau dengan PHP agar form berfungsi:
php -S localhost:8080
```

---

## 🩺 Troubleshooting & FAQ

<details>
<summary><b>Halaman 404 padahal file .html-nya ada</b></summary>
Pastikan `.htaccess` ikut ter-upload (file tersembunyi!). Tanpa mod_rewrite, URL tanpa `.html` tidak akan di-rewrite — aktifkan `AllowOverride All` atau gunakan URL dengan `.html` sementara.
</details>

<details>
<summary><b>Form konsultasi tidak menyimpan apa-apa</b></summary>
Cek tiga hal: (1) PHP ≥ 7.4 aktif; (2) folder `_data/` **writable** oleh PHP (chmod 755/775, file CSV dibuat otomatis); (3) `_data/` memang dilindungi `deny-all` — lead dilihat lewat File Manager/FTP, bukan URL publik.
</details>

<details>
<summary><b>Hosting saya cuma 1 GB — bisa?</b></summary>
Ya. Hapus payload `*.txt` navigasi (`__next.*`, `*.txt` di samping `.html`) dan/atau build ulang dengan `BUILD_SLUG_LIMIT` lebih kecil (mis. 300). Sitemap & internal link tetap konsisten karena dibangun ulang otomatis.
</details>

<details>
<summary><b>Bisa ganti logo/harga/konten?</b></summary>
Edit langsung file `.html` untuk perubahan kecil; untuk perubahan massal, ubah sumbernya di `nextjs-source/` lalu `npm run build:static` — jangan edit manual di dalam `out/`.
</details>

<details>
<summary><b>Kok di GitHub Pages form-nya tidak jalan?</b></summary>
GitHub Pages murni statis — PHP tidak dieksekusi di sana. Itu memang batas demo; di shared hosting form langsung aktif. (Catatan: `.htaccess` juga diabaikan Pages, tapi demo `docs/` dirancang berdiri sendiri tanpa rewrite.)
</details>

---

## 📈 Riwayat Versi

| Versi | Tanggal | Ringkasan |
| --- | --- | --- |
| **v3.2.1** | 2026-12-15 | **Aplikasi `site/` (PHP+MySQL) FIXED & hardened**: 12 bug asli diperbaiki (halaman 404 dobel di semua halaman spesial/statis, pencarian `/layanan` mati, PPh 21 PTKP kawin salah, seksi KBLI kosong di SQL+JSON, memori berlebih ±95% dihemat, `/syarat-ketentuan` 404, canonical, `DB_FALLBACK_JSON`, robots.txt, urutan FAQ, polyfill mbstring, pengerasan) + verifikasi otomatis 43 rute · PANDUAN-INSTALL diperbarui · CATATAN-FIX baru |
| **v3.2.0** | 2026-11-30 | Harga jasa +50% seragam; kebijakan "biaya negara tidak naik"; sinkron penuh katalog, v2/v3, JSON-LD & llms.txt; **+ demo web GitHub Pages (`docs/`) & penulisan ulang README** |
| v3.1.0 | — | Katalog Premium v2 `PP-XXX` + Pro v3 `PP3-XXX`, 200 halaman wilayah, pipeline `BUILD_SLUG_LIMIT` |

Log lengkap & rinci: [`nextjs-source/WORKLOG.md`](nextjs-source/WORKLOG.md).

---

## 🤝 Kredit & Kontak

<div align="center">

**Argolink — PT Arofah Global Sistem Link**
NIB `2503250053856` · KBLI 79121 & 79122 · Tasikmalaya, Indonesia

🌐 [argolink.com](https://argolink.com) · ☎ [WhatsApp +62 812-2234-5856](https://wa.me/6281222345856) · ✉ [halo@argolink.com](mailto:halo@argolink.com)

Sumber platform: [gunara10/argolink](https://github.com/gunara10/argolink) ·
Demo: [gunaracorp.github.io/argolink-shared-hosting](https://gunaracorp.github.io/argolink-shared-hosting/)

<sub>© 2026 PT Arofah Global Sistem Link. Brand, konten & materi situs dilindungi — lihat pemilik repositori untuk ketentuan penggunaan kode.</sub>

</div>
