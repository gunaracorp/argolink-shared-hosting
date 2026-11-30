// ============================================================
// ARGOLINK — PRODUK UNGGULAN (FLAGSHIP TRIO)
// ============================================================
// Tiga produk andalan Argolink (PT Arofah Global Sistem Link):
//   1. IATA GoLite          — akreditasi agen tiket internasional
//   2. Sertifikasi PPIU     — izin umrah Kemenag
//   3. Sertifikasi PIHK     — izin haji khusus (haji plus) Kemenag
//
// KEBIJAKAN HARGA (owner, v3.1.0):
//   Harga jasa inti = harga publik pusatperizinan.com + 5% — posisi
//   premium dengan standar layanan di atas pasar. Biaya resmi
//   negara/lembaga (IATA, Kemenag, notaris, bank guarantee) SELALU
//   ditagih terpisah dan transparan — tidak pernah digabung.
//   Baseline terdokumentasi: IATA mulai Rp 13jt, PPIU mulai Rp 15jt,
//   PIHK mulai Rp 25jt (harga publik pasar).
//   Angka kanonik Argolink v3.2.0 (semua harga layanan +50% dari
//   nilai v3.1.0): Rp 20,475jt / Rp 23,625jt / Rp 39,375jt.
//
// File ini SSOT untuk 3 halaman /layanan/iata-golite,
// /layanan/sertifikasi-ppiu, /layanan/sertifikasi-pihk + section
// trio di beranda. Harga checkout tetap dibaca dari pricing.ts
// (anti-manipulasi) — sinkron manual, dicek di WORKLOG.
// ============================================================

import {
  BadgeDollarSign,
  Banknote,
  Building2,
  FileCheck2,
  Globe2,
  GraduationCap,
  Handshake,
  Landmark,
  Plane,
  PlaneTakeoff,
  ReceiptText,
  Rocket,
  ScrollText,
  ShieldCheck,
  Sparkles,
  Star,
  TrendingUp,
  Users,
  type LucideIcon,
} from "lucide-react";

export interface FlagshipTier {
  /** Judul tier di kartu harga */
  name: string;
  /** Deskripsi satu kalimat */
  desc: string;
  /** Harga jasa konsultan Argolink (Rupiah integer) */
  price: number;
  /** Harga anchor normal (opsional, dipakai sebagai harga coret) */
  strike?: number;
  /** Label timeline di kartu */
  timeline: string;
  /** id paket di src/lib/pricing.ts — link checkout /checkout?paket={id} */
  paketId: string;
  /** false = paket internal baru; true = paket bundel existing (cross-sell) */
  isBundle?: boolean;
  /** Item yang dikerjakan tim (masuk kartu harga) */
  features: string[];
  popular?: boolean;
}

export interface FlagshipProduct {
  /** Slug route: /layanan/{slug} */
  slug: string;
  /** Urutan unggulan (1-3) untuk badge & sorting */
  rank: number;
  name: string;
  shortName: string;
  /** Badge kecil di atas H1 */
  eyebrow: string;
  /** Frasa beraksen gradient di H1 */
  heroAccent: string;
  /** Sisa kalimat H1 (setelah aksen) */
  heroRest: string;
  metaTitle: string;
  metaDescription: string;
  keywords: string[];
  /** Otoritas penerbit izin/sertifikat */
  authority: string;
  timeline: string;
  priceFrom: number;
  /** Icon utama (hero) */
  icon: LucideIcon;
  /** "Apa itu X" — penjelasan edukatif 2-4 paragraf */
  about: { heading: string; paras: string[] };
  /** Manfaat nyata (6 poin) */
  benefits: { icon: LucideIcon; title: string; desc: string }[];
  /** Kartu harga: tier jasa inti & bundel existing (v3.2.0, semua harga +50%) */
  tiers: FlagshipTier[];
  /** Alur proses (5-6 langkah) */
  process: { title: string; desc: string }[];
  /** Checklist syarat dokumen */
  requirements: string[];
  /** Tabel perbandingan: Argolink vs jasa umum */
  compare: { aspek: string; argolink: string; umum: string }[];
  /** Dasar hukum / regulasi acuan */
  legalBasis: string;
  faq: { q: string; a: string }[];
}

export const FLAGSHIP_PRODUCTS: FlagshipProduct[] = [
  // ============================================================
  // 1. IATA GOLITE
  // ============================================================
  {
    slug: "iata-golite",
    rank: 1,
    name: "Registrasi IATA GoLite",
    shortName: "IATA GoLite",
    eyebrow: "Produk Unggulan #1 — Akreditasi Agen Tiket Internasional",
    heroAccent: "IATA GoLite",
    heroRest: "Agen Tiket Resmi Berstandar Dunia, Tanpa Bank Guarantee Besar",
    metaTitle:
      "Registrasi IATA GoLite 2026 — Jasa Akreditasi IATA Resmi & Bergaransi | Argolink",
    metaDescription:
      "Jasa registrasi IATA GoLite lengkap: audit kelayakan, pembenahan legalitas & laporan keuangan, sertifikasi personel, aplikasi ke IATA Area Office Singapura, hingga ID IATA aktif + akses BSP/CASS. Mulai Rp 20,475 juta, 45–90 hari, garansi 100% uang kembali. Konsultan perizinan Argolink (PT Arofah Global Sistem Link).",
    keywords: [
      "registrasi iata", "jasa registrasi iata", "iata golite", "akreditasi iata",
      "biaya registrasi iata", "syarat iata indonesia", "cara daftar iata",
      "iata agent indonesia", "bsp iata", "tids iata", "id iata resmi",
      "jasa akreditasi iata travel", "iata go lite 2026", "izin agen tiket pesawat",
      "biaya iata 2026", "konsultan iata indonesia", "argolink iata",
    ],
    authority: "IATA — International Air Transport Association (Area Office Singapura untuk Indonesia)",
    timeline: "45–90 hari",
    priceFrom: 20_475_000,
    icon: PlaneTakeoff,
    about: {
      heading: "Apa itu IATA GoLite dan kenapa ini tiket masuk industri penerbangan?",
      paras: [
        "IATA (International Air Transport Association) adalah asosiasi maskapai penerbangan dunia yang mengatur standar penjualan tiket lintas negara. Agen travel yang terakreditasi IATA mendapat ID resmi yang diakui 300+ maskapai, hak menerbitkan tiket langsung melalui BSP (Billing and Settlement Plan) untuk penumpang dan CASS untuk kargo, plus akses nett fare dan komisi langsung dari maskapai — tanpa harus membeli tiket dari agen lain.",
        "GoLite adalah jenis akreditasi standar IATA tanpa fasilitas kas (Cash Facility) yang dirancang khusus untuk agen travel kecil dan menengah. Karena agen GoLite tidak menangani settlement kas BSP, kriteria finansialnya jauh lebih ringan dibanding akreditasi penuh — proses persetujuan lebih cepat, beban bank guarantee lebih kecil, dan tetap mendapat ID IATA resmi yang sama. Inilah jalur masuk paling cerdas untuk biro perjalanan yang baru ingin naik kelas ke pasar tiket internasional.",
        "Untuk agen yang belum siap akreditasi penuh, kami juga menyiapkan strategi bertahap: mulai dari TIDS (Travel Industry Designator Service) sebagai ID resmi IATA untuk transaksi non-BSP, lalu GoLite, hingga GoStandard/GoGlobal saat volume penjualan sudah stabil. Kami bantu memetakan jalur ini sejak sesi konsultasi kelayakan pertama — lengkap dengan estimasi bank guarantee (USD) yang akan diminta IATA sesuai proyeksi penjualan Anda.",
      ],
    },
    benefits: [
      { icon: Plane, title: "Terbitkan Tiket Langsung", desc: "Akses BSP/CASS dengan ID IATA resmi — tidak lagi membeli tiket dari agen lain; margin tiap tiket masuk penuh ke Anda." },
      { icon: Banknote, title: "Nett Fare & Komisi Maskapai", desc: "Dapatkan harga nett dan komisi langsung dari maskapai — pembeda margin yang nyata untuk biro perjalanan aktif." },
      { icon: ShieldCheck, title: "Tanpa Bank Guarantee Besar", desc: "Skema GoLite tanpa Cash Facility: kriteria finansial lebih ringan dibanding akreditasi penuh — modal kerja tidak tertahan besar." },
      { icon: Star, title: "Kredibilitas Kelas Dunia", desc: "ID IATA diakui korporasi, government, dan OTA internasional — sering syarat wajib menang tender penjualan tiket." },
      { icon: TrendingUp, title: "Jalur Naik Kelas Jelas", desc: "Mulai TIDS → GoLite → GoStandard/GoGlobal. Kami petakan upgrade path-nya beserta persyaratan finansial tiap tahap." },
      { icon: Users, title: "Personel Siap Audit", desc: "Pendampingan sertifikasi kompetensi personel (IATA Foundation/GDS) — kriteria yang paling sering membuat aplikasi ditolak." },
    ],
    tiers: [
      {
        name: "IATA GoLite — Jasa Inti",
        desc: "Pendampingan penuh sampai ID IATA GoLite aktif. Harga jasa konsultan — biaya resmi IATA (registration & annual) dan bank guarantee ditagih terpisah oleh IATA/bank.",
        price: 20_475_000,
        strike: 23_625_000,
        timeline: "45–90 hari",
        paketId: "iata-golite",
        popular: true,
        features: [
          "Audit kelayakan awal: legalitas, keuangan & proyeksi penjualan",
          "Pembenahan legalitas badan usaha sesuai kriteria IATA",
          "Persiapan laporan keuangan & struktur financial security",
          "Pendampingan sertifikasi kompetensi personel tiket",
          "Penyusunan & pengajuan aplikasi ke IATA Area Office Singapura",
          "Koordinasi verifikasi/audit dokumen & kantor oleh IATA",
          "Follow-up hingga ID IATA GoLite aktif + orientasi BSP/CASS",
        ],
      },
      {
        name: "Butuh Badan Usaha & BPW dulu?",
        desc: "Agen baru umumnya perlu legalitas dasar sebelum aplikasi IATA. Mulai dari paket legalitas kami — atau bundel penuh GO UMRAH bila target Anda travel ibadah.",
        price: 682_500,
        timeline: "1–2 hari kerja",
        paketId: "bpw",
        isBundle: true,
        features: [
          "Sertifikasi BPW: NIB KBLI 79121 + sertifikat standar",
          "Pendirian PT/CV dengan KBLI travel yang tepat",
          "Virtual office premium (opsional, 48 lokasi 30 kota)",
          "Konsultasi roadmap: BPW → IATA / PPIU",
        ],
      },
    ],
    process: [
      { title: "Konsultasi Kelayakan (Gratis)", desc: "Pemetaan status legalitas, kesehatan keuangan, dan proyeksi penjualan — kami putuskan bersama: GoLite langsung atau via TIDS dulu." },
      { title: "Pembenahan Legalitas & Keuangan", desc: "Lengkapi badan usaha, laporan keuangan sesuai kriteria IATA, dan struktur financial security (bank guarantee USD sesuai proyeksi)." },
      { title: "Sertifikasi Personel", desc: "Pendampingan personel tiket mengambil sertifikat kompetensi (IATA Foundation/kursus GDS) — kriteria yang paling sering ditolak." },
      { title: "Pengajuan ke IATA", desc: "Aplikasi disusun lengkap dan diajukan ke IATA Area Office Singapura beserta seluruh dokumen pendukung." },
      { title: "Verifikasi & Audit", desc: "Koordinasi pemeriksaan dokumen dan kantor operasional oleh IATA; kami dampingi sampai semua catatan beres." },
      { title: "ID Aktif + Orientasi BSP", desc: "ID IATA GoLite terbit — tim kami bantu setup BSP/CASS, kontrak maskapai, dan SOP penjualan tiket pertama Anda." },
    ],
    requirements: [
      "Badan usaha travel (PT/CV) dengan KBLI pariwisata/perjalanan yang tepat",
      "NIB & legalitas dasar aktif (Sertifikat Standar BPW sangat disarankan)",
      "Laporan keuangan sehat sesuai kriteria IATA",
      "Financial security: bank guarantee dalam USD sesuai proyeksi penjualan (skema GoLite jauh lebih ringan)",
      "Personel tiket bersertifikat kompetensi (IATA Foundation/GDS)",
      "Kantor operasional tetap yang layak & dapat diverifikasi",
      "Email & domain perusahaan resmi untuk komunikasi dengan IATA",
      "Komitmen kepatuhan resolusi IATA Passenger Agent",
    ],
    compare: [
      { aspek: "Harga jasa", argolink: "Rp 20,475 juta transparan — biaya resmi IATA & bank guarantee dipisah jelas", umum: "Satu harga 'paket' kabur, biaya resmi dicampur jasa" },
      { aspek: "Jalur akreditasi", argolink: "Dipetakan dulu: TIDS → GoLite → GoStandard sesuai profil keuangan Anda", umum: "Satu jalur untuk semua — banyak aplikasi gagal karena salah skema" },
      { aspek: "Personel tiket", argolink: "Dibantu sampai bersertifikat (kriteria penolakan #1)", umum: "Diserahkan ke pemilik usaha tanpa pendampingan" },
      { aspek: "Keuangan & bank guarantee", argolink: "Disiapkan sesuai proyeksi penjualan agar guarantee minimal", umum: "Guarantee dibesarkan karena laporan keuangan tidak dipersiapkan" },
      { aspek: "Garansi", argolink: "100% uang kembali jika akreditasi gagal terbit karena proses kami", umum: "Umumnya tanpa garansi tertulis" },
      { aspek: "Pasca-terbit", argolink: "Orientasi BSP/CASS + SOP penjualan tiket + jalur upgrade", umum: "Berhenti di penyerahan dokumen" },
    ],
    legalBasis:
      "Resolusi & kriteria akreditasi IATA Passenger Agent (GoLite/GoStandard/GoGlobal) dan TIDS Resolution — diproses via IATA Area Office Singapura untuk wilayah Indonesia.",
    faq: [
      {
        q: "Apa bedanya IATA GoLite dengan akreditasi IATA penuh (GoStandard/GoGlobal)?",
        a: "GoLite adalah akreditasi standar IATA tanpa fasilitas kas (Cash Facility): Anda tetap mendapat ID IATA resmi dan akses ekosistem BSP, tetapi kriteria finansial dan financial security jauh lebih ringan karena tidak menangani settlement kas. GoStandard/GoGlobal cocok untuk agen besar dengan volume tinggi dan kebutuhan fasilitas kas penuh. Kami audit dulu profil Anda lalu rekomendasikan jalur paling realistis.",
      },
      {
        q: "Berapa total biaya registrasi IATA — apakah Rp 20,475 juta sudah termasuk semuanya?",
        a: "Tidak, dan ini penting untuk transparansi: Rp 20,475 juta adalah harga JASA konsultan Argolink (pembenahan, penyusunan, pengajuan, pendampingan sampai aktif). Biaya resmi IATA (registration fee & annual fee dalam USD) ditagih langsung oleh IATA, dan bank guarantee dalam USD diterbitkan bank Anda — nilainya tergantung proyeksi penjualan. Kami rincikan semuanya di sesi kelayakan agar tidak ada biaya kejutan.",
      },
      {
        q: "Berapa lama proses registrasi IATA GoLite?",
        a: "Realistis 45–90 hari sejak dokumen lengkap: paling lama di pembenahan keuangan dan sertifikasi personel. Agen yang legalitas dan laporan keuangannya sudah rapi bisa jauh lebih cepat — kelayakan awal kami gratis, jadi Anda tahu posisi Anda sejak hari pertama.",
      },
      {
        q: "Travel baru (baru berdiri) bisa langsung daftar IATA?",
        a: "Bisa, dengan catatan kriteria keuangan dan personel terpenuhi. Untuk yang rekam jejaknya masih tipis, strategi yang kami sarankan: jalur TIDS atau sub-agent dulu untuk mengumpulkan riwayat penjualan — riwayat yang kuat menurunkan bank guarantee yang diminta IATA — lalu naik ke GoLite.",
      },
      {
        q: "Apakah ID IATA GoLite bisa dipakai untuk terbitkan tiket internasional?",
        a: "Ya — ID IATA GoLite membuat Anda resmi sebagai agen tiket dalam ekosistem IATA dengan akses BSP untuk penjualan tiket penumpang (settlement non-kas) dan CASS untuk kargo. Detail skema penjualan yang tersedia bisa berbeda antar market; kami jelaskan opsi persisnya saat kelayakan.",
      },
      {
        q: "Bagaimana garansi 100% uang kembali Argolink bekerja?",
        a: "Jika akreditasi gagal terbit karena kesalahan proses di pihak kami, seluruh jasa konsultan dikembalikan 100% — tertulis di perjanjian kerja sama. Biaya resmi IATA/bank adalah tanggung jawab instansi penerbit dan tidak masuk cakupan garansi karena bukan pembayaran ke kami.",
      },
      {
        q: "Apakah saya harus ke Singapura untuk mengurus?",
        a: "Tidak perlu. IATA Area Office Singapura menangani wilayah Indonesia dan prosesnya administratif daring — pengajuan, verifikasi dokumen, dan komunikasi kami yang jalankan. Verifikasi kantor dilakukan di lokasi kantor Anda di Indonesia.",
      },
    ],
  },

  // ============================================================
  // 2. SERTIFIKASI PPIU
  // ============================================================
  {
    slug: "sertifikasi-ppiu",
    rank: 2,
    name: "Sertifikasi PPIU — Penyelenggara Perjalanan Ibadah Umrah",
    shortName: "Sertifikasi PPIU",
    eyebrow: "Produk Unggulan #2 — Izin Umrah Kementerian Agama",
    heroAccent: "Sertifikasi PPIU",
    heroRest: "Izin Resmi Umrah dari Kemenag — Gerbang Masuk Bisnis Travel Ibadah",
    metaTitle:
      "Sertifikasi PPIU 2026 — Jasa Pengurusan Izin Umrah Kemenag Resmi & Bergaransi | Argolink",
    metaDescription:
      "Jasa sertifikasi PPIU (Penyelenggara Perjalanan Ibadah Umrah) lengkap: PT KBLI 79122, TDUP efektif, NIB OSS, NPWP, rekening khusus, registrasi SISKOPATUH, hingga izin PPIU terbit dari Kemenag. Mulai Rp 23,625 juta, 90–120 hari, garansi 100% uang kembali. Argolink (PT Arofah Global Sistem Link) — pusat sertifikasi & akreditasi PPIU PIHK No. 1 di Indonesia.",
    keywords: [
      "sertifikasi ppiu", "jasa pengurusan ppiu", "izin ppiu", "biaya ppiu 2026",
      "syarat izin umrah", "cara mendapatkan izin ppiu", "izin travel umrah",
      "ppi u kemenag", "siskopatuh", "izin penyelenggara perjalanan ibadah umrah",
      "biaya izin umrah 2026", "paket pendirian travel umrah", "golink ppiu",
      "izin umrah resmi", "argolink ppiu", "pusat sertifikasi ppiu",
    ],
    authority: "Kementerian Agama RI (Kantor Pusat & Kanwil) — PMHU & SISKOPATUH",
    timeline: "90–120 hari",
    priceFrom: 23_625_000,
    icon: Landmark,
    about: {
      heading: "Apa itu PPIU dan kenapa tidak ada travel umrah legal tanpa ini?",
      paras: [
        "PPIU (Penyelenggara Perjalanan Ibadah Umrah) adalah izin resmi dari Kementerian Agama yang membuat perusahaan Anda sah mengorganisasi dan menjual paket umrah. Tanpa PPIU, setiap jamaah yang Anda bawa berpotensi dihitung sebagai pelanggaran UU 13/2008 tentang Penyelenggaraan Perjalanan Ibadah — risiko pidana dan admin yang membekukan usaha, bukan sekadar sanksi kecil.",
        "Rutenya berjenjang: badan usaha dengan KBLI yang tepat (79122 — perjalanan ibadah), Sertifikat Standar/TDUP pariwisata aktif, NIB via OSS-RBA, NPWP badan, rekening khusus operasional, registrasi sistem Kemenag (SISKOPATUH), lalu permohonan izin ke Kemenag dengan dukungan Kanwil setempat. Setiap tahap punya dokumen wajib yang saling tergantung — salah satu saja, antrian verifikasi kembali ke nol.",
        "Kami menangani seluruh rantai itu secara hulu-hilir: dari pendirian PT (jika belum ada), pembenahan dokumen komitmen operasional, pendampingan verifikasi Kemenag, sampai training compliance operasional agar izin Anda tidak bermasalah saat audit pertama. Untuk travel baru yang rekam jejaknya belum 1–2 tahun, kami juga buka opsi jalur jembatan legal: kemitraan kantor cabang resmi PPIU lewat perjanjian kerja sama notaris.",
      ],
    },
    benefits: [
      { icon: ShieldCheck, title: "Legal 100% UU 13/2008", desc: "Beroperasi tanpa risiko pidana/sanksi — izin terbit atas nama perusahaan Anda dan bisa diverifikasi ke Kemenag." },
      { icon: Users, title: "Berhak Jemput Jamaah", desc: "Sah memasarkan dan menyukseskan paket umrah — lengkap dengan SOP keselamatan jamaah dan manajemen keuangan yang disiapkan tim kami." },
      { icon: Globe2, title: "Akses Sistem Resmi", desc: "Registrasi SISKOPATUH & rekening khusus jamaah — infrastruktur resmi yang membuat operasional Anda teraudit rapi." },
      { icon: TrendingUp, title: "Jalur Menuju PIHK", desc: "PPIU aktif 2 tahun + rekam jejak kuat = pintu naik kelas ke PIHK (haji plus) yang bermargin jauh lebih tinggi." },
      { icon: GraduationCap, title: "Training Compliance", desc: "Tim Anda dilatih guideline operasional PPIU terbaru — siap menghadapi pembinaan dan audit Kemenag." },
      { icon: Handshake, title: "Jaringan Mitra Argolink", desc: "Masuk jaringan travel mitra kami — sharing supply handler, tiket, dan hotel untuk keberangkatan pertama Anda." },
    ],
    tiers: [
      {
        name: "Sertifikasi PPIU — Jasa Inti",
        desc: "Pendampingan hulu-hilir sampai izin PPIU terbit resmi. Harga jasa konsultan — biaya resmi negara, notaris & modal disetor ditagih terpisah sesuai zona wilayah.",
        price: 23_625_000,
        strike: 27_375_000,
        timeline: "90–120 hari",
        paketId: "sertifikasi-ppiu",
        popular: true,
        features: [
          "Konsultasi kelayakan & peta jalan travel ibadah Anda",
          "Pendirian PT (jika belum ada) dengan KBLI 79122 yang tepat",
          "Pengurusan NIB & izin usaha via OSS-RBA",
          "Pengurusan TDUP/Sertifikat Standar pariwisata status Efektif",
          "NPWP Badan & pembenahan kewajiban dasar perusahaan",
          "Pendampingan rekening khusus operasional & registrasi SISKOPATUH",
          "Persiapan dokumen komitmen operasional + rekomendasi Kanwil Kemenag",
          "Pendampingan verifikasi Kemenag hingga izin PPIU terbit",
          "Training guideline operasional & SOP keselamatan jamaah",
        ],
      },
      {
        name: "GO UMRAH — Paket Penuh Siap Operasi",
        desc: "Bundel paling lengkap untuk yang mulai dari nol: PT travel + seluruh izin + sistem operasional pertama — langsung siap keberangkatan.",
        price: 67_500_000,
        strike: 87_750_000,
        timeline: "30–45 hari (PT + izin dasar)",
        paketId: "ppi-u",
        isBundle: true,
        features: [
          "Pendirian PT travel + NIB (KBLI 79122)",
          "SPPU & SIPU ke Kemenag provinsi",
          "Pendaftaran SIMPONI / e-Katalog",
          "Rekening kolektif jamaah & kontrak maktab",
          "Pendampingan ONH & pembinaan Kemenag",
        ],
      },
    ],
    process: [
      { title: "Konsultasi Kelayakan (Gratis)", desc: "Audit posisi Anda: badan usaha, modal, kantor, dan profil pembimbing — kami susun roadmap realistis 90–120 hari." },
      { title: "Pendirian & Legalitas Dasar", desc: "PT dengan KBLI 79122, akta & SK Kemenkumham, NIB OSS-RBA, NPWP badan — fondasi yang tidak boleh salah sejak akta." },
      { title: "Izin Pariwisata & Sistem", desc: "TDUP/Sertifikat Standar status Efektif, rekening khusus operasional, dan registrasi SISKOPATUH di sistem Kemenag." },
      { title: "Dokumen Komitmen Operasional", desc: "Struktur organisasi, pembimbing ibadah, SOP keselamatan jamaah, manajemen keuangan — sesuai standar pembinaan Kemenag." },
      { title: "Pengajuan & Verifikasi Kemenag", desc: "Permohonan izin + rekomendasi Kanwil; kami dampingi setiap tahap verifikasi dan jawab semua catatan perbaikan." },
      { title: "Izin Terbit + Training", desc: "SK PPIU resmi terbit — tim Anda kami training guideline operasional terbaru agar siap pembinaan pertama." },
    ],
    requirements: [
      "Badan usaha (PT/CV) — kami bantu pendirian bila belum ada",
      "KBLI 79122 (perjalanan ibadah umrah & haji khusus)",
      "Modal disetor sesuai ketentuan Kemenag berlaku",
      "Kantor operasional tetap yang layak (bisa virtual office premium kami)",
      "Data profil direksi & pembimbing ibadah umrah",
      "Dokumen komitmen operasional (organisasi, SOP, jadwal keberangkatan)",
      "Rekening khusus operasional di bank yang bekerja sama",
      "Kesediaan mengikuti pembinaan & audit Kemenag",
    ],
    compare: [
      { aspek: "KBLI & fondasi", argolink: "KBLI 79122 tepat sejak akta — tidak perlu revisi di tengah jalan", umum: "Sering keliru KBLI 79120/79121 — verifikasi Kemenag macet" },
      { aspek: "Sistem Kemenag", argolink: "SISKOPATUH & rekening khusus dibantu sampai aktif", umum: "Diserahkan ke pemilik usaha, banyak yang gagal registrasi" },
      { aspek: "Dokumen komitmen", argolink: "Disusun tim compliance + template SOP jamaah kami", umum: "Template internet yang sering ditolak saat verifikasi" },
      { aspek: "Verifikasi Kanwil", argolink: "Didampingi langsung, catatan perbaikan dijawab cepat", umum: "Antri sendiri, bolak-balik tanpa kejelasan" },
      { aspek: "Jalur baru tanpa rekam jejak", argolink: "Opsi legal: kemitraan kantor cabang PPIU (PKS notaris)", umum: "Umumnya tidak menawarkan jalur jembatan" },
      { aspek: "Garansi", argolink: "100% uang kembali jika izin gagal terbit karena proses kami", umum: "Tanpa garansi tertulis" },
    ],
    legalBasis:
      "UU 13/2008 tentang Penyelenggaraan Perjalanan Ibadah Umrah jo. regulasi PMHU terbaru (PMHU 2/2026) & ketentuan teknis Kementerian Agama RI — termasuk kewajiban registrasi SISKOPATUH dan penempatan dana jamaah pada rekening khusus.",
    faq: [
      {
        q: "Berapa biaya sertifikasi PPIU di Argolink?",
        a: "Jasa konsultan inti mulai Rp 23,625 juta — mencakup seluruh pendampingan dari legalitas dasar sampai izin terbit. Yang ditagih terpisah dan transparan: biaya notaris, modal disetor PT, biaya resmi negara (OSS/Kemenag), dan sewa kantor bila perlu. Semua rincian keluar di penawaran tertulis sebelum Anda bayar apa pun.",
      },
      {
        q: "Saya belum punya PT sama sekali — bisa ikut paket ini?",
        a: "Bisa — itu malah jalur paling bersih. Pendirian PT dengan KBLI 79122 sudah termasuk dalam scope jasa inti (biaya notaris & modal disetor terpisah). Travel yang mulai dari akta yang benar tidak pernah mengulang antrian verifikasi.",
      },
      {
        q: "Berapa lama sampai izin PPIU terbit?",
        a: "Realistis 90–120 hari sejak data perusahaan lengkap. Yang menentukan kecepatan: kelengkapan dokumen komitmen operasional dan jadwal verifikasi Kanwil Kemenag wilayah Anda. Kami yang mengatur urutan agar tidak ada tahap yang diulang.",
      },
      {
        q: "Apa bedanya PPIU, SPPU/SIPU, dan TDUP?",
        a: "TDUP/TDAU (Sertifikat Standar pariwisata) adalah izin dasar usaha pariwisata dari OSS — prasyaratnya PPIU. SPPU/SIPU terkait registrasi penyelenggaraan di sistem Kemenag per wilayah. PPIU adalah izin inti yang membuat Anda sah menyelenggarakan perjalanan ibadah umrah. Semuanya termasuk dalam scope kami — Anda tidak perlu memahami akronimnya, cukup keberangkatan jamaah pertama Anda.",
      },
      {
        q: "Travel saya belum 1–2 tahun beroperasi, apakah harus tunggu?",
        a: "Tidak selalu. Ada jalur jembatan legal: kemitraan kantor cabang resmi PPIU — Anda menginduk pada PPIU berizin lewat perjanjian kerja sama notaris dan NIB cabang, sehingga bisa memasarkan paket umrah lebih cepat sambil membangun rekam jejak untuk izin mandiri. Konsultasikan profil Anda — gratis.",
      },
      {
        q: "Apakah izin PPIU bisa hangus saat audit Kemenag?",
        a: "Izin bisa dibekukan jika pelanggarannya berat — misalnya menempatkan dana jamaah di rekening pribadi atau tidak ada SOP keselamatan jamaah. Karena itu paket kami tidak berhenti di terbit izin: training compliance, template SOP, dan pendampingan pembinaan pertama sudah masuk. Izin yang dirawat sejak hari pertama tidak pernah hangus.",
      },
      {
        q: "Setelah PPIU, bagaimana naik ke PIHK (haji plus)?",
        a: "PIHK menuntut PPIU aktif minimal 2 tahun, track record minimal 2.000 jamaah umrah, laporan keuangan auditan 2 tahun, dan rekomendasi asosiasi/dewan penasehat. Kami catat milestone Anda sejak PPIU terbit — saat waktunya, jalur upgrade ke halaman Sertifikasi PIHK kami sudah menunggu.",
      },
    ],
  },

  // ============================================================
  // 3. SERTIFIKASI PIHK
  // ============================================================
  {
    slug: "sertifikasi-pihk",
    rank: 3,
    name: "Sertifikasi PIHK — Penyelenggara Ibadah Haji Khusus (Haji Plus)",
    shortName: "Sertifikasi PIHK",
    eyebrow: "Produk Unggulan #3 — Izin Haji Khusus Kementerian Agama",
    heroAccent: "Sertifikasi PIHK",
    heroRest: "Izin Haji Plus — Puncak Legalitas Bisnis Travel Ibadah",
    metaTitle:
      "Sertifikasi PIHK 2026 — Jasa Izin Haji Khusus (Haji Plus) Kemenag Resmi | Argolink",
    metaDescription:
      "Jasa sertifikasi PIHK (Penyelenggara Ibadah Haji Khusus / haji plus): audit kelayakan, dokumentasi rekam jejak PPIU, koordinasi Ditjen PHU, SISKOHAT, uji kelayakan hingga SK PIHK terbit. Mulai Rp 39,375 juta, 120–150 hari. Argolink (PT Arofah Global Sistem Link) — pusat sertifikasi & akreditasi PPIU PIHK terbaik di Indonesia.",
    keywords: [
      "sertifikasi pihk", "izin pihk", "izin haji plus", "biaya izin haji khusus",
      "syarat pihk 2026", "cara mendapatkan izin haji plus", "pihk kemenag",
      "siskohat", "onh plus", "haji khusus kuota", "izin penyelenggara ibadah haji khusus",
      "upgrade ppiu ke pihk", "ppmp pihk", "biaya pihk 2026", "argolink pihk",
      "pusat akreditasi pihk", "gohaji plus",
    ],
    authority: "Kementerian Agama RI — Ditjen Penyelenggaraan Haji & Umrah (Ditjen PHU)",
    timeline: "120–150 hari (setelah PPIU 2 tahun aktif)",
    priceFrom: 39_375_000,
    icon: Sparkles,
    about: {
      heading: "PIHK — izin paling bernilai di industri travel ibadah Indonesia",
      paras: [
        "PIHK (Penyelenggara Ibadah Haji Khusus) adalah izin resmi Kementerian Agama untuk menjual paket haji khusus — yang masyarakat kenal sebagai haji plus: keberangkatan di luar kuota haji reguler dengan akomodasi premium Makkah & Madinah. Nilainya jelas: margin per jamaah haji plus jauh di atas paket umrah, permintaan selalu melebihi kuota yang ditetapkan pemerintah, dan pemegang PIHK bisa menjual program bernilai puluhan juta per jamaah dengan sah.",
        "Gerbangnya ketat dan seharusnya begitu: PPIU aktif minimal 2 tahun, rekam jejak minimal 2.000 jamaah umrah yang terdokumentasi rapi, laporan keuangan auditan 2 tahun tanpa catatan keluhan signifikan, kapasitas organisasi & pembimbing haji, plus rekomendasi asosiasi/dewan penasehat. Semua diuji Kemenag (Ditjen PHU) — dari kelayakan modal sampai keberangkatan pertama.",
        "Di sinilah expertise Argolink paling terasa: kami menyiapkan dokumentasi rekam jejak Anda agar lolos uji kelayakan (jurnal jamaah, laporan keuangan, bukti penempatan dana yang benar), mengkoordinasikan audit, mengintegrasikan sistem monitoring SISKOHAT, menyusun perjanjian jamaah sesuai syariah, dan memperkenalkan Anda ke operator haji Saudi berpengalaman. Bagi travel besar, PIHK adalah aset — dan kami tahu persis apa yang dilihat penguji.",
      ],
    },
    benefits: [
      { icon: Sparkles, title: "Sah Jual Haji Plus", desc: "Hak resmi menjual paket haji khusus — produk bernilai puluhan juta per jamaah dengan permintaan yang selalu melebihi kuota." },
      { icon: TrendingUp, title: "Margin Premium", desc: "Margin haji plus jauh di atas paket umrah — satu keberangkatan penuh bisa setara ratusan paket umrah." },
      { icon: ScrollText, title: "Kuota Tambahan Tiap Musim", desc: "Setelah PIHK aktif, kuota tambahan diajukan tiap musim haji — layanan berulang yang kami tangani juga (R.3)." },
      { icon: ShieldCheck, title: "Lolos Uji Kelayakan", desc: "Dokumentasi rekam jejak disusun oleh tim yang paham persis kriteria penguji Ditjen PHU." },
      { icon: Globe2, title: "Integrasi SISKOHAT", desc: "Sistem monitoring jamaah haji terintegrasi sejak hari pertama — kewajiban yang sering membuat PIHK dibekukan." },
      { icon: Handshake, title: "Operator Saudi Teruji", desc: "Diperkenalkan ke operator haji Saudi berpengalaman — maktab & hotel yang benar menentukan mutu keberangkatan." },
    ],
    tiers: [
      {
        name: "Sertifikasi PIHK — Jasa Inti",
        desc: "Pendampingan penuh dari audit kelayakan sampai SK PIHK terbit. Harga jasa konsultan — biaya resmi negara, audit keuangan & penempatan dana ditagih terpisah.",
        price: 39_375_000,
        strike: 45_375_000,
        timeline: "120–150 hari",
        paketId: "sertifikasi-pihk",
        popular: true,
        features: [
          "Analisis kelayakan & proyeksi revenue PIHK terperinci",
          "Pemetaan gap rekam jejak: jurnal jamaah, laporan keuangan auditan",
          "Persiapan dokumentasi pengalaman PPIU 2 tahun",
          "Koordinasi intensif dengan Kemenag & Ditjen PHU",
          "Pengurusan & verifikasi seluruh syarat administratif",
          "Integrasi sistem monitoring SISKOHAT",
          "Template perjanjian jamaah haji plus sesuai syariah",
          "Pendampingan uji kelayakan hingga SK PIHK terbit",
          "Pengenalan operator haji Saudi + strategi maktab",
        ],
      },
      {
        name: "GO HAJI PLUS — Paket Penuh",
        desc: "Bundel paling lengkap: audit modal & legalitas, pengajuan izin PIHK/PPIH, SISKOPATUH, uji kelayakan, SK, sampai pendampingan kontrak maktab & keberangkatan.",
        price: 120_000_000,
        strike: 156_000_000,
        timeline: "60–120 hari",
        paketId: "pihk",
        isBundle: true,
        features: [
          "Audit kelayakan modal & legalitas usaha",
          "Pengajuan izin PIHK/PPIH ke Kemenag",
          "SISKOPATUH & rekening kolektif jamaah",
          "Uji kelayakan + SK PIHK & penempatan PPUMI",
          "Pendampingan kontrak maktab & keberangkatan",
        ],
      },
    ],
    process: [
      { title: "Audit Kelayakan (Gratis)", desc: "Skor kesiapan Anda: umur PPIU, jumlah jamaah terdokumentasi, laporan auditan, kapasitas organisasi — plus roadmap menutup gap." },
      { title: "Pembangunan Rekam Jejak", desc: "Jurnal jamaah dirapikan, laporan keuangan auditan 2 tahun disiapkan, bukti penempatan dana & keluhan dibenahi." },
      { title: "Dokumen Permohonan", desc: "Seluruh syarat administratif PIHK disusun lengkap: organisasi, pembimbing haji, rencana maktab, perjanjian jamaah syariah." },
      { title: "Pengajuan ke Ditjen PHU", desc: "Permohonan diajukan ke Kemenag dengan koordinasi Kanwil & rekomendasi asosiasi — kami yang mengejar antriannya." },
      { title: "Uji Kelayakan & Verifikasi", desc: "Tim penguji memeriksa dokumen & kesiapan operasional; kami dampingi di setiap sesi dan jawab semua catatan." },
      { title: "SK Terbit + Operasional", desc: "SK PIHK resmi: integrasi SISKOHAT, kontrak maktab, dan perkenalan operator Saudi untuk keberangkatan pertama Anda." },
    ],
    requirements: [
      "PPIU aktif minimal 2 tahun berturut-turut",
      "Track record minimal 2.000 jamaah umrah terdokumentasi",
      "Laporan keuangan auditan 2 tahun (akuntan publik) tanpa catatan signifikan",
      "Penempatan dana jamaah pada rekening khusus yang benar (bukan rekening pribadi)",
      "Struktur organisasi & pembimbing ibadah haji yang memenuhi standar",
      "Nol keluhan signifikan yang belum tuntas",
      "Rekomendasi asosiasi/dewan penasehat penyelenggaraan haji khusus",
      "Kesiapan integrasi SISKOHAT & sistem monitoring Kemenag",
    ],
    compare: [
      { aspek: "Audit kelayakan awal", argolink: "Gratis + skor kesiapan tertulis & roadmap menutup gap", umum: "Langsung terima berkas tanpa asesmen" },
      { aspek: "Rekam jejak 2.000 jamaah", argolink: "Dibantu dirapikan: jurnal, laporan auditan, bukti penempatan dana", umum: "Diserahkan apa adanya — sering gugur di uji kelayakan" },
      { aspek: "Koordinasi Ditjen PHU", argolink: "Tim khusus haji khusus dengan jalur koordinasi aktif", umum: "Menunggu giliran tanpa follow-up terstruktur" },
      { aspek: "SISKOHAT & perjanjian jamaah", argolink: "Template syariah + integrasi sistem sejak hari pertama", umum: "Dikerjakan belakangan — sering jadi catatan verifikasi" },
      { aspek: "Operator Saudi", argolink: "Diperkenalkan ke operator berpengalaman + strategi maktab", umum: "Pemilik mencari sendiri di ground zero" },
      { aspek: "Pasca-SK", argolink: "Kuota tambahan tiap musim & audit compliance jadi layanan lanjutan", umum: "Berhenti di penyerahan SK" },
    ],
    legalBasis:
      "UU 13/2008 jo. regulasi penyelenggaraan haji khusus terbaru (PMHU 2/2026) & ketentuan teknis Ditjen Penyelenggaraan Haji dan Umrah Kementerian Agama RI — termasuk kuota haji khusus yang ditetapkan pemerintah tiap musim.",
    faq: [
      {
        q: "Apa syarat utama mengajukan PIHK?",
        a: "Empat pilar: PPIU aktif minimal 2 tahun, rekam jejak minimal 2.000 jamaah umrah terdokumentasi, laporan keuangan auditan 2 tahun tanpa catatan signifikan, dan rekomendasi asosiasi/dewan penasehat — ditambah kapasitas organisasi, pembimbing haji, dan kesiapan sistem SISKOHAT. Audit kelayakan kami mengukur keempat pilar itu dan menutup gap-nya sebelum pengajuan.",
      },
      {
        q: "Berapa biaya sertifikasi PIHK?",
        a: "Jasa konsultan inti mulai Rp 39,375 juta. Terpisah dan transparan: biaya audit keuangan akuntan publik, biaya resmi negara, penempatan dana jamaah sesuai ketentuan, dan operasional maktab di Saudi. Untuk bundel penuh (audit modal sampai pendampingan keberangkatan), tersedia GO HAJI PLUS Rp 80 juta.",
      },
      {
        q: "Berapa lama proses PIHK terbit?",
        a: "Realistis 120–150 hari sejak dokumen permohonan lengkap — syarat PPIU 2 tahun aktif dihitung sebelum itu. Travel dengan rekam jejak yang sudah rapi prosesnya lebih cepat; travel dengan dokumentasi berantakan biasanya butuh 1–3 bulan pembangunan rekam jejak dulu. Kelayakan awal kami gratis dan jujur.",
      },
      {
        q: "Travel saya PPIU-nya baru 1 tahun — bisa?",
        a: "Untuk izin mandiri, syarat umur PPIU 2 tahun aktif wajib dan tidak bisa dilewati. Namun ada opsi legal selama menunggu: PPMP (Perjanjian Perwakilan Marketing PIHK) — Anda memasarkan program haji plus resmi sebagai perwakilan marketing PIHK pemegang izin. Kami urus PPMP juga; banyak klien memakai jalur ini sambil menunggu PIHK mandiri.",
      },
      {
        q: "Kuota haji plus diambil dari mana?",
        a: "Kuota haji khusus ditetapkan pemerintah tiap musim haji dan dibagikan kepada PIHK melalui mekanisme resmi — tidak bisa 'dijanjikan' siapa pun. Yang bisa kami jamin: dokumen dan kelayakan Anda disiapkan agar mendapat bagian maksimal saat alokasi dibuka, plus pengajuan kuota tambahan tiap musim setelah PIHK aktif.",
      },
      {
        q: "Apa itu PPMP dan apakah saya butuh?",
        a: "PPMP (Perjanjian Perwakilan Marketing) adalah perjanjian resmi menjadi perwakilan marketing PIHK pemegang izin — memungkinkan Anda memasarkan program haji plus 100% legal tanpa menunggu izin mandiri. Cocok untuk travel dengan basis jamaah kuat tapi umur PPIU belum genap. Kami urus PKS notaris dan NIB cabangnya.",
      },
      {
        q: "Kenapa PIHK sering dibekukan? Bagaimana Argolink mencegahnya?",
        a: "Pembekuan umumnya karena: dana jamaah masuk rekening pribadi, tidak ada integrasi SISKOHAT, perjanjian jamaah tidak sesuai standar, atau keluhan jamaah tidak ditangani. Paket kami menutup semuanya sejak hari pertama: template perjanjian syariah, integrasi sistem, SOP penanganan jamaah, dan audit compliance pra-audit yang bisa diperpanjang sebagai layanan rutin.",
      },
    ],
  },
];

export const FLAGSHIP_BY_SLUG: Record<string, FlagshipProduct> = Object.fromEntries(
  FLAGSHIP_PRODUCTS.map((p) => [p.slug, p]),
);

/** Trio band untuk beranda — data ringkas. */
export const FLAGSHIP_TRIO = FLAGSHIP_PRODUCTS.map((p) => ({
  slug: p.slug,
  rank: p.rank,
  shortName: p.shortName,
  eyebrow: p.eyebrow,
  icon: p.icon,
  timeline: p.timeline,
  priceFrom: p.priceFrom,
  heroAccent: p.heroAccent,
  heroRest: p.heroRest,
}));

/** Format "Rp 20,475 juta" untuk tampilan (aman SSR). */
export function fmtJuta(n: number): string {
  const juta = n / 1_000_000;
  const str = juta.toLocaleString("id-ID", { maximumFractionDigits: 2 });
  return `Rp ${str} juta`;
}
