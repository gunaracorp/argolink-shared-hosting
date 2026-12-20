# AUTOMATISASI DEPLOY — Argolink

> Tujuan: **tidak pernah lagi upload zip manual**. Push ke GitHub → hosting ikut
> sendiri. Dokumen ini berisi diagnosa "kenapa tidak otomatis" + 3 langkah setup.

---

## 1. Diagnosa: apa yang sebenarnya "salah"?

**Tidak ada yang salah di GitHub.** Hasil audit:

| Pemeriksaan | Status |
|---|---|
| `.cpanel.yml` di root repo (instruksi deploy cPanel) | ✅ benar & lengkap |
| Repo `gunaracorp/argolink-shared-hosting` | ✅ **public** — bisa di-clone cPanel **tanpa token** |
| Clone anonim `https://github.com/gunaracorp/argolink-shared-hosting.git` | ✅ berhasil |
| Repo Git di cPanel | ✅ ada (`/home/argolink/repositories/argolink-shared-hosting`) — tapi checkout tertinggal, lihat **bagian 1.5** |

Dua fakta penting tentang cPanel:

1. **cPanel Git™ Version Control tidak otomatis menarik.** Tombol *Pull from
   Remote* dan *Deploy Head Commit* di cPanel sifatnya **manual** — itu alasan
   repo cPanel (kalau pernah dibuat) tidak pernah "ikut" saat Anda push.
2. Satu-satunya auto-deploy bawaan GitHub untuk shared hosting adalah job
   **FTP di Actions** — yang saat ini **di-skip otomatis** karena 3 secrets
   (`FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`) belum diisi. CI tampak hijau
   karena job lint-nya jalan, tapi upload-nya dilewati.

### 1.5 Playbook: "The system cannot deploy" (tombol deploy tidak muncul)

Tercatat 20 Des 2026, terverifikasi langsung dari GitHub: checkout cPanel
masih berhenti di commit **6d388c3 (10 Des 2026)** — **9 commit di belakang
`main`**. Di commit itu `.cpanel.yml` **belum ada** (file ini baru masuk di
`94d1dfa5`), sehingga syarat pertama cPanel ("valid `.cpanel.yml` di root")
tidak terpenuhi → deploy dimatikan. Ini bukan kerusakan: checkout cPanel
tidak maju dengan sendirinya (lihat fakta #1 di atas).

**Solusi 2 klik — aman fast-forward (terbukti: `6d388c3` adalah leluhur
langsung `main`, tidak mungkin konflik):**

1. Tab **Pull or Deploy** → klik **Update from Remote** → checkout maju 9
   commit (`.cpanel.yml`, DESIGN v2, `cpanel/auto-deploy.sh`, panduan ini).
2. Klik **Deploy Head Commit** → live site langsung ke versi terbaru.

Syarat kedua ("tidak ada perubahan yang tidak terikat") otomatis terpenuhi —
folder repo di cPanel tidak pernah diedit manual. Bila suatu saat muncul
"perubahan tak terikat", jalankan sekali di cPanel Terminal:

```bash
cd ~/repositories/argolink-shared-hosting && git reset --hard origin/main
```

Setelah cron (Langkah 3) terpasang, kondisi "tertinggal → cannot deploy"
tidak akan terulang: script cron menarik & deploy otomatis tiap 10 menit,
dan bila perlu melakukan `git reset --hard origin/main` sendiri.

---

## 2. Setup OTOMATIS PENUH — 3 langkah (± 5 menit, hanya klik di cPanel)

Cara ini memakai **Git + Cron Jobs bawaan cPanel** — tanpa password FTP,
tanpa token, dan pull-nya sendiri (script `cpanel/auto-deploy.sh` sudah
disiapkan di repo ini).

### Langkah 1 — Buat repo Git di cPanel
1. cPanel → **Git™ Version Control** → *Create*.
2. Isi:
   - **Clone URL**: `https://github.com/gunaracorp/argolink-shared-hosting.git`
   - **Repository Path**: `repositories/argolink-shared-hosting` (default, biarkan)
3. Klik **Create** → tunggu proses clone selesai (± 1 menit, 7 MB).

### Langkah 2 — (Sekali saja) deploy pertama
cPanel → Git™ Version Control → *Manage* repo tadi → tab **Pull or Deploy** →
klik **Deploy Head Commit**. Ini menjalankan `.cpanel.yml`: seluruh isi
`site/` tersalin ke `public_html`, `config.php` Anda dijaga tidak tertimpa.

### Langkah 3 — Pasang cron agar selanjutnya AUTO (tanpa klik lagi)
cPanel → **Cron Jobs** → *Add New Cron Job*:
- **Common Settings**: `Every 10 minutes`
- **Command**:

```bash
/bin/bash "$HOME/repositories/argolink-shared-hosting/cpanel/auto-deploy.sh" >> "$HOME/.argolink-autodeploy.log" 2>&1
```

Selesai. Mulai sekarang setiap push ke `main` akan tampil di
argolink.web.id **dalam ≤ 10 menit**, otomatis, tanpa menyentuh cPanel.

**Cek log kapan pun**: cPanel → File Manager → file
`~/.argolink-autodeploy.log` (catatan tiap cron: "sudah terbaru" atau
"SELESAI: live site di-update ke ...").

> Bila Anda menamai repo/path berbeda di Langkah 1, sesuaikan nama folder
> dalam perintah cron.

---

## 3. Alternatif: auto-deploy via FTP dari GitHub Actions

Sudah tertata di `.github/workflows/deploy-ftp.yml` (lint dulu → baru upload).
Aktifkan dengan 3 secrets di GitHub repo:

```
Settings → Secrets and variables → Actions → New repository secret
  FTP_SERVER   → host FTP hosting (mis. ftp.argolink.web.id)
  FTP_USERNAME → username cPanel/FTP
  FTP_PASSWORD → password FTP
```

Lalu **Actions → Deploy ke cPanel via FTP → Run workflow** sekali untuk uji.
Setelah itu tiap push langsung ter-upload (lebih real-time dari cron).

Rekomendasi dewan pakar: **pasang keduanya** — FTP (real-time) + cron
(jaring pengaman bila FTP sedang bermasalah). Keduanya aman dijalankan
bersamaan karena hanya menyalin file yang sama.

---

## 4. Troubleshooting singkat

| Gejala | Sebab & solusi |
|---|---|
| Clone di cPanel gagal "repository not found" | URL salah ketik; pastikan repo masih public |
| Cron jalan tapi log kosong | Path script di cron tidak cocok dengan folder repo |
| Log bilang "fetch gagal" terus | Sementara (DNS/kuota) — cron berikutnya mencoba lagi |
| Situs error setelah deploy | `config.php` dipulihkan otomatis; cek juga PHP version = 8.1+ di cPanel (MultiPHP Manager) |
| Perubahan tidak tampil | Hard-refresh browser (Ctrl+F5); cek log ada "SELESAI" |
