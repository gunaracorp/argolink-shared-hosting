// ============================================================
// ARGOLINK — KATALOG PAKET SIAP-JUAL (Bayar Langsung)
// ============================================================
// SATU-SATUNYA sumber harga untuk checkout. Harga TIDAK PERNAH
// dikirim dari client — API selalu ambil dari sini (anti manipulasi).
// Harga = jasa konsultan (fee kami), TIDAK termasuk biaya resmi
// negara/notaris yang ditagihkan terpisah sesuai zona wilayah.
//
// JANGAN ganti `price` paket yang sudah jalan tanpa sengaja —
// order lama menyimpan amount-nya sendiri di tabel Order.
// ============================================================

export type PaketCategory = "kepatuhan" | "konsultasi" | "legalitas" | "izin" | "sertifikasi";

export interface PaketLayanan {
  /** id unik — dipakai sebagai ?paket= di /checkout */
  id: string;
  name: string;
  tagline: string;
  /** Harga jual tetap, Rupiah integer. */
  price: number;
  /** Harga coret untuk anchor (opsional). */
  strike?: number;
  duration: string;
  category: PaketCategory;
  popular?: boolean;
  features: string[];
  /** Langkah yang dikerjakan tim setelah pembayaran terkonfirmasi. */
  nextSteps: string[];
}

export const PAKET_LABEL: Record<PaketCategory, string> = {
  kepatuhan: "KepatuhanPRO — Langganan",
  konsultasi: "Konsultasi",
  legalitas: "Badan Usaha",
  izin: "Perizinan Dasar",
  sertifikasi: "Sertifikasi",
};

export const PACKAGES: PaketLayanan[] = [
  // ============ KEPATUHANPRO — LANGGANAN BULANAN (MRR) ============
  {
    id: "kepatuhan-starter",
    name: "KepatuhanPRO Starter",
    tagline: "Nol denda LKPM & pajak — alarm kepatuhan + admin pribadi setiap bulan.",
    price: 1_267_500,
    strike: 1_462_500,
    duration: "Langganan bulanan",
    category: "kepatuhan",
    features: [
      "Pengingat & pendampingan LKPM triwulanan (OSS-RBA)",
      "Checklist kepatuhan pajak bulanan + reminder WA",
      "2 jam konsultasi perizinan/pajak per bulan",
      "1 pengurusan dokumen tambahan per bulan (NIB baru/ubah data)",
      "Monitoring status izin & jatuh tempo di dashboard pribadi",
    ],
    nextSteps: [
      "Tim menghubungi WhatsApp-mu maks. 15 menit (jam kerja)",
      "Audit kepatuhan awal gratis — peta kewajiban usahamu",
      "Aktivasi dashboard + alarm jatuh tempo hari itu juga",
    ],
  },
  {
    id: "kepatuhan-growth",
    name: "KepatuhanPRO Growth",
    tagline: "Tim pajak & perizinan penuh untuk usaha yang naik kelas — fokus jualan, urusan legal aman.",
    price: 2_910_000,
    strike: 4_387_500,
    duration: "Langganan bulanan",
    category: "kepatuhan",
    popular: true,
    features: [
      "Semua fitur Starter",
      "Pelaporan SPT Masa PPN & PPh 21/23 unifikasi tiap bulan",
      "LKPM diajarkan + dibantu submit sampai beres",
      "4 jam konsultasi senior per bulan (pajak, ketenagakerjaan, izin)",
      "3 pengurusan dokumen/izin tambahan per bulan",
      "Dedicated admin via WhatsApp (respons ≤ 30 menit jam kerja)",
    ],
    nextSteps: [
      "Tim menghubungi WhatsApp-mu maks. 15 menit (jam kerja)",
      "Onboarding: akses dokumen & kalender kewajiban",
      "Pelaporan pertama diurus siklus terdekat",
    ],
  },
  {
    id: "kepatuhan-scale",
    name: "KepatuhanPRO Scale",
    tagline: "Departemen kepatuhan penuh di luar gedung — siap audit, siap tender, siap due diligence.",
    price: 7_785_000,
    strike: 11_685_000,
    duration: "Langganan bulanan",
    category: "kepatuhan",
    features: [
      "Semua fitur Growth",
      "Payroll & kepatuhan ketenagakerjaan (BPJS TK+Kes, kontrak kerja)",
      "Kepatuhan sektoral (Halal, BPOM, ISO, sertifikasi industri)",
      "8 jam konsultasi senior + review dokumen kontrak",
      "5 pengurusan dokumen/izin tambahan per bulan",
      "Compliance manager khusus + laporan bulanan tertulis",
    ],
    nextSteps: [
      "Tim menghubungi WhatsApp-mu maks. 15 menit (jam kerja)",
      "Gap analysis kepatuhan menyeluruh (2 minggu pertama)",
      "Roadmap kepatuhan 12 bulan + eksekusi mulai bulan ke-1",
    ],
  },
  // ============ KEPATUHANPRO — PAKET TAHUNAN (2 bulan gratis) ============
  {
    id: "kepatuhan-starter-tahunan",
    name: "KepatuhanPRO Starter — Tahunan",
    tagline: "Bayar 10 bulan, dapat 12 — hemat Rp 7,8 juta dibanding bulanan.",
    price: 9_750_000,
    strike: 17_550_000,
    duration: "Langganan 12 bulan",
    category: "kepatuhan",
    features: [
      "Semua fitur Starter (12 bulan penuh)",
      "Kunci harga 1 tahun — bebas kenaikan",
      "Audit kepatuhan awal + laporan tahunan",
      "Prioritas antrean pengurusan",
    ],
    nextSteps: [
      "Tim menghubungi WhatsApp-mu maks. 15 menit (jam kerja)",
      "Onboarding + audit kepatuhan awal",
      "Aktivasi 12 bulan penuh hari itu juga",
    ],
  },
  {
    id: "kepatuhan-growth-tahunan",
    name: "KepatuhanPRO Growth — Tahunan",
    tagline: "Paket paling laris untuk bisnis serius: 12 bulan ketenangan, bayar 10 bulan.",
    price: 29_100_000,
    strike: 52_650_000,
    duration: "Langganan 12 bulan",
    category: "kepatuhan",
    popular: true,
    features: [
      "Semua fitur Growth (12 bulan penuh)",
      "Kunci harga 1 tahun — bebas kenaikan",
      "Review SPT Tahunan badan gratis",
      "Prioritas antrean + dedicated admin penuh",
    ],
    nextSteps: [
      "Tim menghubungi WhatsApp-mu maks. 15 menit (jam kerja)",
      "Onboarding + kalender kewajiban 12 bulan",
      "Pelaporan pertama diurus siklus terdekat",
    ],
  },
  {
    id: "kepatuhan-scale-tahunan",
    name: "KepatuhanPRO Scale — Tahunan",
    tagline: "Department-grade kepatuhan sepanjang tahun — siap audit & due diligence kapan pun.",
    price: 77_850_000,
    strike: 140_220_000,
    duration: "Langganan 12 bulan",
    category: "kepatuhan",
    features: [
      "Semua fitur Scale (12 bulan penuh)",
      "Kunci harga 1 tahun — bebas kenaikan",
      "Gap analysis + roadmap kepatuhan 12 bulan",
      "Compliance manager khusus sepanjang periode",
    ],
    nextSteps: [
      "Tim menghubungi WhatsApp-mu maks. 15 menit (jam kerja)",
      "Gap analysis menyeluruh (2 minggu pertama)",
      "Roadmap + eksekusi mulai bulan ke-1",
    ],
  },
  {
    id: "konsultasi-30",
    name: "Konsultasi Perizinan 30 Menit",
    tagline: "Sesi 1-on-1 dengan konsultan senior via WhatsApp/Zoom — peta izin lengkap usahamu.",
    price: 195_000,
    strike: 487_500,
    duration: "Dijadwalkan ≤ 24 jam",
    category: "konsultasi",
    features: [
      "Analisis kebutuhan izin sesuai bidang usaha",
      "Daftar izin wajib + estimasi biaya resmi",
      "Rekomendasi KBLI paling aman & menguntungkan",
      "Rekam jejak chat dikirim setelah sesi",
      "Bisa diakui sebagai DP jasa lanjutan",
    ],
    nextSteps: [
      "Admin menghubungi WhatsApp-mu untuk atur jadwal",
      "Sesi konsultasi via WA call / Zoom sesuai janji",
      "Kamu terima ringkasan peta izin + estimasi biaya",
    ],
  },
  {
    id: "nib",
    name: "NIB & OSS-RBA",
    tagline: "Nomor Induk Berusaha resmi via OSS — fondasi legal semua jenis usaha.",
    price: 682_500,
    strike: 1_170_000,
    duration: "1 hari kerja",
    category: "izin",
    popular: true,
    features: [
      "Pendaftaran NIB resmi via OSS-RBA",
      "Konsultasi & pemilihan KBLI terbaik",
      "Sertifikat Standar sesuai tingkat risiko",
      "Panduan kewajiban pasca-terbit (LKPM dll.)",
      "Dokumen PDF resmi dikirim via WA & email",
    ],
    nextSteps: [
      "Tim mengambil data usaha + dokumen identitas via WA",
      "Pengajuan NIB di OSS-RBA atas nama usahamu",
      "NIB + Sertifikat Standar dikirim hari itu juga",
    ],
  },
  {
    id: "nib-ss-npwp",
    name: "Paket UMKM Lengkap: NIB + SS + NPWP",
    tagline: "Legalitas inti lengkap dalam 1 paket — siap buka rekening, marketplace, dan pinjaman modal.",
    price: 1_267_500,
    strike: 2_047_500,
    duration: "1-2 hari kerja",
    category: "izin",
    popular: true,
    features: [
      "NIB via OSS-RBA resmi",
      "Sertifikat Standar (SS) sesuai risiko usaha",
      "NPWP usaha/perorangan terdaftar",
      "Konsultasi KBLI + struktur kepemilikan",
      "Checklist kewajiban bulanan agar tak kena denda",
    ],
    nextSteps: [
      "Tim mengambil data via WhatsApp (KTP, data usaha)",
      "Penerbitan NIB + SS + NPWP berurutan",
      "Seluruh dokumen resmi dikirim via WA & email",
    ],
  },
  {
    id: "pt-perorangan",
    name: "Pendirian PT Perorangan",
    tagline: "Badan hukum tanpa notaris & tanpa modal minimum — UMKM naik kelas dengan legalitas PT.",
    price: 975_000,
    strike: 1_755_000,
    duration: "1-2 hari kerja",
    category: "legalitas",
    features: [
      "Pendaftaran PT Perorangan via OSS-RBA",
      "NIB sebagai badan hukum terverifikasi",
      "Verifikasi Kemenkumham/CYDO",
      "Cocok untuk UMKM & usaha perorangan",
      "Bebas biaya notaris — 100% online",
    ],
    nextSteps: [
      "Tim mengambil data via WhatsApp",
      "Registrasi PT Perorangan di OSS + verifikasi",
      "NIB badan hukum resmi dikirim via WA & email",
    ],
  },
  {
    id: "cv",
    name: "Pendirian CV & Firma",
    tagline: "Badan usaha ideal usaha keluarga/kemitraan — diakui bank & leasing.",
    price: 2_925_000,
    strike: 4_875_000,
    duration: "2-3 hari kerja",
    category: "legalitas",
    features: [
      "Akta notaris resmi CV/Firma",
      "SK Kemenkumham + NPWP badan",
      "NIB & domisili usaha",
      "Konsultasi perjanjian kerja sama sekutu",
      "Pendampingan buka rekening badan usaha",
    ],
    nextSteps: [
      "Tim kumpulkan data pendiri via WhatsApp",
      "Akta notaris + SK Kemenkumham diproses",
      "NPWP badan & NIB dikirim lengkap",
    ],
  },
  {
    id: "pt",
    name: "Pendirian PT (Perseroan Terbatas)",
    tagline: "Badan hukum paling kredibel — siap tender, investor, dan kredit bank besar.",
    price: 6_825_000,
    strike: 11_700_000,
    duration: "3-7 hari kerja",
    category: "legalitas",
    popular: true,
    features: [
      "Akta notaris + SK Kemenkumham",
      "NPWP badan & NIB",
      "Konsultasi struktur saham & susunan direksi",
      "Gratis 1x konsultasi pajak tahun pertama",
      "Pendampingan domisili virtual (opsional)",
    ],
    nextSteps: [
      "Tim kumpulkan data pendiri & pemegang saham",
      "Akta notaris + pengesahan Kemenkumham",
      "NPWP badan, NIB, dan dokumen lengkap dikirim",
    ],
  },
  {
    id: "halal",
    name: "Sertifikasi Halal",
    tagline: "Wajib bagi produk F&B (UU JPH) — kami urus sampai label halal terbit.",
    price: 2_340_000,
    strike: 3_900_000,
    duration: "14-30 hari",
    category: "sertifikasi",
    features: [
      "Pendampingan Proses Produk (PPP) via SEHATI",
      "Koordinasi penuh LPPOM & BPJPH",
      "Pemeriksaan bahan & dokumen produk",
      "Bantuan klaim subsidi kuota UMKM (bila memenuhi syarat)",
      "Panduan penggunaan label halal yang benar",
    ],
    nextSteps: [
      "Tim mengambil daftar produk & bahan via WhatsApp",
      "Pengajuan via SEHATI + penjadwalan audit",
      "Sertifikat halal terbit + label siap dipakai",
    ],
  },
  {
    id: "bpom",
    name: "Izin Edar BPOM & PIRT",
    tagline: "Jualan legal di marketplace & toko — MD untuk suplemen, PIRT untuk makanan olahan.",
    price: 4_875_000,
    strike: 7_800_000,
    duration: "30-60 hari",
    category: "sertifikasi",
    features: [
      "Pendaftaran CPPOB/MD sesuai jenis produk",
      "Koordinasi uji lab dengan laboratorium mitra",
      "Review desain label sesuai regulasi BPOM",
      "Pendampingan audit fasilitas produksi",
      "Nomor izin siap dipasang di kemasan & marketplace",
    ],
    nextSteps: [
      "Tim analisis produk → tentukan jalur PIRT/MD",
      "Dokumen + uji lab + label diproses",
      "Nomor izin edar resmi dikirim",
    ],
  },

  // ============ SERTIFIKASI TRAVEL IBADAH — PRODUK ANDALAN ============
  // Permintaan owner: Sertifikasi BPW, PPIU & PIHK harus LIVE dan
  // bisa dipesan langsung dari beranda (tiket produk band zamrud).
  // Harga GO UMRAH & GO HAJI PLUS = daftar resmi PT Arofah Global
  // Sistem Link (identitas perusahaan); anchor strike = harga pasar.
  // KEBIJAKAN HARGA v3.2.0 (owner): SEMUA harga layanan naik +50%
  // dari nilai v3.1.0 → jasa inti IATA/PPIU/PIHK kini Rp 20,475jt /
  // 23,625jt / 39,375jt (lihat src/lib/flagship.ts — SSOT halaman
  // unggulan). Riwayat: v3.1.0 = harga publik pasar + 5%.
  {
    id: "iata-golite",
    name: "IATA GoLite — Akreditasi Agen Tiket",
    tagline: "ID IATA resmi + akses BSP/CASS via skema GoLite tanpa Cash Facility — jalur masuk paling ringan ke industri penerbangan.",
    price: 20_475_000,
    strike: 23_625_000,
    duration: "45-90 hari",
    category: "sertifikasi",
    popular: true,
    features: [
      "Audit kelayakan: legalitas, keuangan & proyeksi penjualan",
      "Pembenahan legalitas & laporan keuangan kriteria IATA",
      "Pendampingan sertifikasi kompetensi personel tiket",
      "Pengajuan aplikasi ke IATA Area Office Singapura",
      "Koordinasi audit & follow-up hingga ID IATA aktif",
      "Orientasi BSP/CASS + SOP penjualan tiket pertama",
    ],
    nextSteps: [
      "Tim mengambil profil usaha & rencana penjualan via WhatsApp",
      "Audit kelayakan + roadmap: GoLite langsung atau TIDS dulu",
      "Aplikasi terbang, didampingi sampai ID IATA aktif",
    ],
  },
  {
    id: "sertifikasi-ppiu",
    name: "Sertifikasi PPIU — Izin Umrah Kemenag",
    tagline: "Jasa inti hulu-hilir sampai izin PPIU terbit: PT KBLI 79122, TDUP, NIB OSS, SISKOPATUH, verifikasi Kemenag + training compliance.",
    price: 23_625_000,
    strike: 27_375_000,
    duration: "90-120 hari",
    category: "sertifikasi",
    popular: true,
    features: [
      "Pendirian PT (jika belum ada) dengan KBLI 79122",
      "NIB OSS-RBA & TDUP/Sertifikat Standar Efektif",
      "NPWP Badan & rekening khusus operasional",
      "Registrasi SISKOPATUH + dokumen komitmen operasional",
      "Pendampingan verifikasi Kemenag hingga PPIU terbit",
      "Training guideline operasional & SOP keselamatan jamaah",
    ],
    nextSteps: [
      "Tim mengambil data usaha & profil pembimbing via WhatsApp",
      "Legalitas dasar jalan, dokumen komitmen disusun tim compliance",
      "Izin terbit + training operasional & jalur naik ke PIHK",
    ],
  },
  {
    id: "sertifikasi-pihk",
    name: "Sertifikasi PIHK — Izin Haji Khusus (Haji Plus)",
    tagline: "Pendampingan uji kelayakan Ditjen PHU: rekam jejak 2.000 jamaah, laporan auditan, SISKOHAT, sampai SK PIHK terbit.",
    price: 39_375_000,
    strike: 45_375_000,
    duration: "120-150 hari",
    category: "sertifikasi",
    popular: true,
    features: [
      "Analisis kelayakan & proyeksi revenue PIHK terperinci",
      "Pembangunan rekam jejak PPIU 2 tahun (jurnal jamaah, audit)",
      "Koordinasi intensif Kemenag & Ditjen PHU",
      "Integrasi SISKOHAT + perjanjian jamaah sesuai syariah",
      "Pendampingan uji kelayakan hingga SK PIHK terbit",
      "Perkenalan operator haji Saudi + strategi maktab",
    ],
    nextSteps: [
      "Audit kelayakan gratis: skor kesiapan 4 pilar PIHK",
      "Gap rekam jejak ditutup, permohonan diajukan Ditjen PHU",
      "SK terbit + operasional pertama didampingi penuh",
    ],
  },
  {
    id: "bpw",
    name: "Sertifikasi BPW",
    tagline: "Legalitas Biro Perjalanan Wisata — NIB KBLI 79121 + sertifikat standar, tiket masuk resmi industri pariwisata.",
    price: 682_500,
    strike: 1_170_000,
    duration: "1-2 hari kerja",
    category: "sertifikasi",
    popular: true,
    features: [
      "NIB BPW via OSS-RBA dengan KBLI 79121",
      "Sertifikat Standar sesuai tingkat risiko usaha",
      "Panduan TDAU & sertifikasi usaha pariwisata",
      "Checklist kewajiban pasca-terbit (LKPM dll.)",
      "Dokumen resmi dikirim via WA & email",
    ],
    nextSteps: [
      "Tim mengambil data usaha + identitas via WhatsApp",
      "Pengajuan NIB KBLI 79121 di OSS-RBA",
      "NIB BPW + sertifikat standar dikirim hari itu juga",
    ],
  },
  {
    id: "ppi-u",
    name: "GO UMRAH — Sertifikasi PPIU",
    tagline: "Paket lengkap siap operasi umroh: PT travel + NIB + SIPU/SPPU Kemenag + SIMPONI + rekening kolektif jamaah.",
    price: 67_500_000,
    strike: 87_750_000,
    duration: "30-45 hari",
    category: "sertifikasi",
    popular: true,
    features: [
      "Pendirian PT travel + NIB (KBLI 79122)",
      "SPPU & SIPU ke Kemenag provinsi",
      "Pendaftaran SIMPONI / e-Katalog",
      "Rekening kolektif jamaah & kontrak maktab",
      "Pendampingan ONH & pembinaan Kemenag",
    ],
    nextSteps: [
      "Tim mengambil dokumen pendiri & rencana usaha via WhatsApp",
      "Pendirian PT + NIB, lalu pengajuan SPPU/SIPU Kemenag",
      "Izin terbit + pendampingan operasional pertama",
    ],
  },
  {
    id: "pihk",
    name: "GO HAJI PLUS — Sertifikasi PIHK",
    tagline: "Puncak legalitas travel ibadah: izin PIHK (PPIH) Kemenag sesuai PMHU 2/2026 — siap jual paket haji plus.",
    price: 120_000_000,
    strike: 156_000_000,
    duration: "60-120 hari",
    category: "sertifikasi",
    popular: true,
    features: [
      "Audit kelayakan modal & legalitas usaha",
      "Pengajuan izin PIHK/PPIH ke Kemenag",
      "SISKOPATUH & rekening kolektif jamaah",
      "Uji kelayakan + SK PIHK & penempatan PPUMI",
      "Pendampingan kontrak maktab & keberangkatan",
    ],
    nextSteps: [
      "Audit kesiapan modal, dokumen & legalitas via WhatsApp",
      "Pengajuan PIHK ke Kemenag + uji kelayakan",
      "SK PIHK terbit + pendampingan PPUMI & maktab",
    ],
  },
];

export function getPackage(id: string): PaketLayanan | undefined {
  return PACKAGES.find((p) => p.id === id);
}

/** Format "Rp 350.000" deterministik (aman SSR). */
export function fmtRupiah(n: number): string {
  return "Rp " + n.toLocaleString("id-ID");
}

/** Nomor pesanan unik: INV-YYYYMMDD-XXXXXX */
export function generateOrderNo(): string {
  const d = new Date();
  const ymd =
    d.getFullYear().toString() +
    String(d.getMonth() + 1).padStart(2, "0") +
    String(d.getDate()).padStart(2, "0");
  const rnd = Math.random().toString(36).slice(2, 8).toUpperCase();
  return `INV-${ymd}-${rnd}`;
}

/** Normalisasi nomor WA Indonesia → 62xxxxxxxxxx (10-15 digit). */
export function normalizeWa(raw: string): string | null {
  const digits = raw.replace(/[^0-9]/g, "").replace(/^0/, "62");
  if (digits.length < 10 || digits.length > 15) return null;
  if (!digits.startsWith("62") && !digits.startsWith("1")) return null; // izinkan uji internasional sederhana
  return digits;
}
