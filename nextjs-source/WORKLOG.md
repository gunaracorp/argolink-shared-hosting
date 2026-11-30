# 📔 Argolink WORKLOG

> Riwayat kerja teknis platform Argolink (PT Arofah Global Sistem Link).
> **Disiplin versioning:** 1 task = 1 entri di sini = 1 entri `RELEASES` di
> [`src/lib/version.ts`](src/lib/version.ts) = 1 nomor SemVer — README ikut
> diperbarui setiap rilis. Entry TERBARU selalu di atas.

---

## v3.2.0 — "Shared Hosting Ready" · 2026-11-30 · Task `T-HOSTING-STATIS-1`

**Tujuan:** (1) kenaikan harga layanan **+50%** di seluruh platform atas
keputusan owner; (2) hidupkan kembali pipeline **static export** agar situs
bisa di-upload ke shared hosting (Apache + PHP) tanpa Node.js/PostgreSQL.

### Kebijakan harga (owner decision)

SEMUA **harga jasa Argolink** × 1,5 — diterapkan presisi via
`scripts/price_update.py` (setiap pola diverifikasi jumlah kecocokannya):

| Kanal | Contoh (lama → baru) |
| --- | --- |
| Checkout `pricing.ts` (20 paket + strike) | NIB 455rb → **682,5rb** · PT 4,55jt → **6,825jt** · IATA GoLite 13,65jt → **20,475jt** · PPIU 15,75jt → **23,625jt** · PIHK 26,25jt → **39,375jt** · GO UMRAH 45jt → **67,5jt** · GO HAJI PLUS 80jt → **120jt** |
| Katalog 500 kupon (`layanan-500.json`) | 1.000 field `harga`/`harga_diskon` × 1,5 |
| Katalog Premium v2 & Pro v3 | ±3.000 field `normalPrice`/`discountPrice` × 1,5 + catatan "Hemat Rp…" |
| Virtual office (48 lokasi) | `priceNumeric` + `priceMonthly/Yearly` + prose (650rb/bln → 975rb/bln) |
| Pajak, PMI, sertifikasi (43+), mitra, paket usaha, bumdes | field `price`/`fee` + rentang komisi |
| Konten SEO/blog/FAQ 30 bahasa, guru-prompt, chat & roadmap AI, JSON-LD, llms.txt | prose harga jasa × 1,5 |

**Sengaja TIDAK diubah:** biaya resmi negara (PNBP, paspor, uji lab),
honorarium notaris, bank garansi BPS Bipih (Rp 100/250 juta), modal disetor,
deposito P3MI, denda pajak, gaji/UMP, ambang omzet (Rp 4,8 M), threshold
transfer pricing, benchmark harga pasar VO, KUR, angka historis di catatan
rilis (`version.ts` v3.1.0).

### Perubahan

**Pipeline static export (file baru):**
- `scripts/build-static.mjs` — orkestrator: pindah-mansuh rute server-only
  (`api`, `admin`, `payment`) + patch sementara (`dynamic`/`dynamicParams`
  literal → statis — Next menolak export config bersyarat), `next build
  --webpack` dengan `BUILD_STATIC=1`, RESTORE selalu di `finally`, pasang
  glue, verifikasi artefak.
- `scripts/gen-sitemaps.mts` — tulis `out/sitemap.xml` (index) + per-seksi
  dari `sitemap-sections`; **hanya URL yang artefak HTML-nya ada** (konsisten
  `BUILD_SLUG_LIMIT`).
- `scripts/static-hosting/` — `.htaccess` (DirectoryIndex, ErrorDocument
  404, rewrite `api/leads|subscribe` → PHP, pretty-URL `.html`, deflate,
  expires) + `api/leads.php` & `api/subscribe.php` (kontrak JSON identik
  route Next.js; CSV di `_data/` deny-all) + `_data/.htaccess`.

**File diubah (inti):** `next.config.ts` (`images.unoptimized` + cache
webpack off saat export) · `src/app/blog/page.tsx` (komentar pipeline) ·
`src/app/layanan/[...slug]/page.tsx` (urutan params: katalog v2/v3
didahulukan agar tak terpotong `BUILD_SLUG_LIMIT`) · `.gitignore`
(`.static-excluded/`) · `version.ts` & `package.json` → **3.2.0** ·
komentar kebijakan harga di `pricing.ts`, `flagship.ts`, `guru-prompt.ts`.

### Verifikasi

- ✅ `BUILD_SLUG_LIMIT=1200 npm run build:static` hijau — **2.673 halaman**
  prerender + export `out/` (16.088 file / ±1,57 GB; termasuk payload RSC
  `.txt` untuk navigasi klien).
- ✅ Smoke test harga di HTML: `/layanan/iata-golite` → `Rp 20.475.000`,
  `/sertifikasi-ppiu` → `Rp 23.625.000`, `/sertifikasi-pihk` → `Rp 39.375.000`,
  beranda `Rp 682,5rb`/`Rp 975rb` — nol sisa nilai lama.
- ✅ `out/sitemap.xml` (index) + 16 file seksi, 2.652 URL = jumlah artefak
  HTML yang benar-benar ada.
- ⚠️ Rute dinamis di luar limit (`dynamicParams=false` pada export) menjadi
  404 di hosting statis — sitemap sudah disaring; untuk situs penuh (±12 ribu
  halaman) jalankan build tanpa limit di host berdisk ≥ 8 GB.

---


## v3.1.0 — "Flagship Trio" · 2026-11-29 · Task `T-FLAGSHIP-1`

**Tujuan:** tiga produk unggulan Argolink dijadikan halaman jualan lengkap &
full-SEO — IATA GoLite, Sertifikasi PPIU, Sertifikasi PIHK — dengan harga
premium (+5% di atas harga publik pasar) dan checkout langsung.

### Kebijakan harga (owner decision)

| Produk | Baseline pasar ("mulai") | **Argolink (+5%)** | Timeline |
| --- | --- | --- | --- |
| IATA GoLite | Rp 13.000.000 | **Rp 13.650.000** | 45–90 hari |
| Sertifikasi PPIU | Rp 15.000.000 | **Rp 15.750.000** | 90–120 hari |
| Sertifikasi PIHK | Rp 25.000.000 | **Rp 26.250.000** | 120–150 hari |

- Baseline diambil dari harga publik yang terdokumentasi di engine
  (komentar `pricing.ts`: "IATA mengikuti harga publik pusatperizinan.com:
  mulai Rp 13jt") + rentang katalog `R.1/R.2`. Situs pusatperizinan.com
  **tidak dapat dijangkau** dari sandbox (5 percobaan: curl, WebFetch×3,
  proxy reader — timeout/blok) — keputusan transparan tercatat di sini.
- Angka legacy yang tak konsisten dikonsolidasi ke angka kanonik:
  `13jt/15,6jt/19,5jt` → `13,65jt/15,75jt/26,25jt` di katalog, guru-prompt,
  blog, prompt chat AI & landing-data.

### Perubahan

**File baru (5):**
- `src/lib/flagship.ts` — SSOT konten 3 produk unggulan (about, benefits,
  tiers, proses, syarat, perbandingan, FAQ 7×3, legal basis).
- `src/components/landing/flagship-product.tsx` — renderer halaman unggulan
  (JSON-LD Service+Offer+FAQPage+Breadcrumb, kartu harga → checkout, alur
  proses timeline, tabel Argolink vs umum, cross-sell trio).
- `src/components/landing/flagship-trio.tsx` — band trio di beranda.
- `src/app/layanan/iata-golite/page.tsx` + `sertifikasi-ppiu/page.tsx` +
  `sertifikasi-pihk/page.tsx` — 3 route dengan metadata penuh
  (canonical, OG, Twitter, keywords).

**Perubahan file existing (9):**
- `src/lib/pricing.ts` — +3 paket checkout: `iata-golite` Rp 13,65jt,
  `sertifikasi-ppiu` Rp 15,75jt, `sertifikasi-pihk` Rp 26,25jt (+anchor
  strike +15%); komentar kebijakan harga v3.1.0.
- `src/lib/katalog-lengkap.ts` — rentang R.1/R.2 ikut +5%
  (15,75–26,25jt / 26,25–42jt); FAQ katalog diselaraskan; **fix faktual
  KBLI 79120 → 79122** pada deskripsi PPIU.
- `src/lib/guru-prompt.ts` — tabel harga ARGO AI diperbarui + kebijakan +5%.
- `src/lib/blog-content.ts`, `src/lib/seo-content.ts`,
  `src/app/api/chat/route.ts`, `src/lib/landing-data.ts` — angka harga
  IATA/PPIU diselaraskan (produk lain tak tersentuh).
- `src/lib/sitemap-sections.ts` — 3 URL unggulan priority 1.0.
- `src/app/page.tsx` — `<FlagshipTrio/>` setelah StatsBar.
- `src/lib/version.ts`, `package.json` → **3.1.0 "Flagship Trio"**.
- README.md → v3.1.0 (badge, trio, kebijakan harga).

### Fix pass (bug rebrand yang lolos sweep)

- **26 wordmark JSX terpecah** (`Arofa<span>hajj</span>`) di 25 file — lolos
  dari string sweep karena terbelah antar tag. Diganti
  `Argo<span>link</span>` via `scripts rebrand_fix3.py`; verifikasi nol sisa.
- 12 penggantian harga (+5%) via `rebrand_fix4.py` — setiap pola dipastikan
  match tepat 1× sebelum dijalankan.

### Verifikasi

- ✅ `npm run build` hijau (TypeScript ✓, prerender ✓, standalone ✓)
- ✅ Smoke test produksi: 3 URL baru → 200, konten & JSON-LD ter-render
- ✅ Nol duplikat id paket checkout; nol sisa angka harga lama

---

## v3.0.0 — "Argolink Rebrand" · 2026-11-29 · Task `T-REBRAND-1`

**Tujuan:** rebrand menyeluruh platform lama → Argolink + pembersihan repo.

- Rebrand ±1.550 string di 230+ file: brand, PT (tambahan "LINK"), domain
  `argolink.com`, email, asisten AI RIZKI → **ARGO** (nama penulis blog
  "Rizki Mahendra" dipertahankan).
- Repo dipangkas 539 → 359 file: paket hosting statis 31MB, PDF katalog lama,
  `download/ upload/ tool-results/ docs/ .zscripts/ tests/ mini-services/
  .github/`, `.htaccess`, `Caddyfile`, WORKLOG/STATE/ROADMAP/CHANGELOG
  historis, ±70 skrip one-off. **Nol PHP/HTML statis** — Next.js 16 + TS murni.
- Identitas baru: logo ring emas-zamrud (favicon/icon/wordmark/OG 1200×630),
  README, `.env.example`, tagline "Pusat Perizinan Terlengkap & Terpercaya —
  Sertifikasi & Akreditasi PPIU & PIHK No. 1 di Indonesia".
- Fitur CI: `BUILD_SLUG_LIMIT` (env opsional membatasi prerender ±10 ribu
  halaman `/layanan` pada host berdisk kecil; default = pre-render penuh).
- Verifikasi: build produksi hijau + smoke test runtime standalone
  (semua rute utama 200, 0 string brand lama).

---

## Konvensi

- **Format entri:** `vX.Y.Z — "Nama Rilis" · tanggal · Task ID` → tujuan →
  keputusan → perubahan (file baru/existing) → fix → verifikasi.
- **Sumber kebenaran:** versi = `src/lib/version.ts` · harga checkout =
  `src/lib/pricing.ts` · konten unggulan = `src/lib/flagship.ts` ·
  identitas = `src/lib/site.ts`.
- Aturan SemVer: MAJOR = perombakan arah produk · MINOR = fitur baru ·
  PATCH = bug fix. 1 task = 1 versi, entry terbaru di atas.
