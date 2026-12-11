#!/usr/bin/env python
"""Build site data: JSON fallback + MySQL dump (argolink.sql) dari hasil scrape argolink.web.id
+ KBLI resmi 2025 (scripts/kbli_full.json)."""
import json, re, gzip
from pathlib import Path
from collections import OrderedDict

SRC = Path("/tmp/argo/out")
SITE = Path("/home/z/my-project/site")
ROOT = Path("/home/z/my-project")
DATA_DIR = SITE / "data"; DATA_DIR.mkdir(exist_ok=True)
DB_DIR = SITE / "database"; DB_DIR.mkdir(exist_ok=True)

def load(name):
    rows = []
    f = SRC / f"{name}.jsonl"
    if f.exists():
        for line in f.open(encoding="utf-8"):
            try: rows.append(json.loads(line))
            except Exception: pass
    return rows

def clean(s): return re.sub(r"\s+", " ", s or "").strip()

def title_clean(s):
    s = clean(s or "")
    s = re.sub(r"\s*\|\s*Argolink.*$", "", s)
    s = re.sub(r"\s*[—–]\s*Harga\s+Rp.*$", "", s, flags=re.I)
    s = re.sub(r"^\s*(Testimoni|Cek)\s*", "", s) if False else s
    return s[:200]

def parse_price(t):
    if not t: return 0
    t = t.lower().replace(". ", "")
    m = re.search(r"rp\s?([\d.,\s]{2,20}?)\s*(miliar|juta|jt|rb|ribu|k)?(?:[^\d]|$)", t)
    if not m: return 0
    num = re.sub(r"[^\d]", "", m.group(1))
    if not num: return 0
    n = int(num); unit = m.group(2) or ""
    mult = {"miliar": 10**9, "juta": 10**6, "jt": 10**6, "rb": 10**3, "ribu": 10**3, "k": 10**3}.get(unit, 1)
    return n * mult

def price_text_of(rec):
    t = rec.get("price_text") or ""
    if not t:
        m = re.search(r"mulai[^.]{0,12}?Rp\s?[\d.,]+\s?(?:miliar|juta|rb|ribu)?", clean(rec.get("meta_desc", "")))
        t = clean(m.group(0)) if m else ""
    t = re.sub(r"^(biaya jasa|biaya)\s*", "", t, flags=re.I).strip()
    t = re.sub(r"^(kami mulai|harga jasa|mulai dari)\s*", "", t, flags=re.I).strip()
    if t and not t.lower().startswith("mulai") and "rp" in t.lower():
        t = "Mulai " + t[0].upper() + t[1:]
    return t[:70]

CAT_RULES = [
    ("Pendiri-an Badan Usaha", "Pendirian Badan Usaha"),
    ("Perpajakan", "Perpajakan"),
    ("Kesehatan & Farmasi", "Kesehatan & Farmasi"),
    ("Tambang & Energi", "Tambang & Energi"),
    ("Lingkungan Hidup", "Lingkungan Hidup"),
    ("Konstruksi & Properti", "Konstruksi & Properti"),
    ("Pariwisata & Travel", "Pariwisata & Travel"),
    ("Kerja Luar Negeri & Immigrasi", "Kerja Luar Negeri & Immigrasi"),
    ("Sertifikasi & Mutu", "Sertifikasi & Mutu"),
    ("Logistik & Perdagangan", "Logistik & Perdagangan"),
    ("Perizinan Usaha", "Perizinan Usaha"),
    ("Virtual Office & Domisili", "Virtual Office & Domisili"),
]
def category_of(slug, title):
    s = slug.lower() + " " + title.lower()
    def has(*w): return any(x in s for x in w)
    if has("pendirian", "badan-usaha", "akta", "rat-", "akuisisi", "pembubaran", "perubahan-", "koperasi", "yayasan", "perkumpulan", "firma", "-pma", "pma-", "pma ", "pt-lokal", "pt-perorangan", "perseroan", "komanditer"):
        return "Pendirian Badan Usaha"
    if has("pph", "ppn", "npwp", "coretax", "pkp", "pajak", "spt", "e-faktur", "faktur-pajak"):
        return "Perpajakan"
    if has("klinik", "farmasi", "alkes", "apotek", "kesehatan", "cdakb", "dokter", "keamanan-pangan"):
        return "Kesehatan & Farmasi"
    if has("rkab", "tambang", "iup", "iupk", "minerba", "energi", "ebt", "pertamina", "migas", "litbang-minerba"):
        return "Tambang & Energi"
    if has("amdal", "ukl-upl", "lingkungan", "proper", "sppl", "limbah", "b3", "emisi", "air-limbah", "ipsal", "persampahan"):
        return "Lingkungan Hidup"
    if has("pbg", "slf", "bangunan", "gedung", "properti", "konstruksi", "pompa-bensin", "spu", "lift"):
        return "Konstruksi & Properti"
    if has("ppiu", "pihk", "umroh", "umrah", "haji", "iata", "tour", "travel", "hotel", "restoran", "pariwisata", "makanan", "taman-tema"):
        return "Pariwisata & Travel"
    if has("kerja-luar-negeri", "pmi", "saudi", "misa", "visa", "itas", "kitap", "apostille", "immigrasi", "migrasi", "passpor", "e-passport"):
        return "Kerja Luar Negeri & Immigrasi"
    if has("halal", "bpom", "pirt", "sni", "iso", "akreditasi", "lspro", "sush", "halda", "mui", "labuh", "mutu", "sertifikasi"):
        return "Sertifikasi & Mutu"
    if has("bea-cukai", "importir", "eksportir", "tpb", "blc", "kite", "logistik", "angkutan", "gudang", "cb-", "curah", "depot", "bonded"):
        return "Logistik & Perdagangan"
    if has("virtual-office", "penyewaan-alamat", "domisili"):
        return "Virtual Office & Domisili"
    if has("nib", "oss", "kbli", "izin-usaha", "sertifikat-standar", "izin-lainnya", "nib-oss"):
        return "Perizinan Usaha"
    return "Layanan Umum"

def pick_section(rec, *keys):
    for s in rec.get("sections", []):
        h = (s.get("h2") or "").lower()
        if any(k in h for k in keys):
            return s
    return None

def paras_of(rec, *keys, cap=5):
    s = pick_section(rec, *keys)
    if not s: return []
    return [p[:340] for p in s.get("paras", [])[:cap]]

def list_of(rec, *keys, cap=12):
    s = pick_section(rec, *keys)
    if not s: return []
    return [li[:230] for li in s.get("list", [])[:cap]]

def faqs_of(rec, cap=10):
    out = []
    for f in rec.get("faqs", [])[:cap]:
        q = clean(f.get("q", ""))[:200]; a = clean(f.get("a", ""))[:520]
        if q and a: out.append({"q": q, "a": a})
    return out

def first_para(rec, default=""):
    for s in rec.get("sections", []):
        for p in s.get("paras", []):
            if len(p) > 60: return clean(p)[:300]
    return default

def extras_of(rec, skip_h, cap=6):
    out = []
    for s in rec.get("sections", []):
        h = (s.get("h2") or "").lower()
        if h and any(k in h for k in skip_h): continue
        paras = [p[:330] for p in s.get("paras", [])[:5]]
        lis = [li[:220] for li in s.get("list", [])[:12]]
        if not (h or paras or lis): continue
        out.append({"h2": (s.get("h2") or "")[:90], "paras": paras, "list": lis})
        if len(out) >= cap: break
    return out

# ---------- SERVICES ----------
services, seen = [], {}
def add_service(rec, slug_in, title_in):
    slug = re.sub(r"^https://argolink\.web\.id/", "", slug_in).strip("/") if "http" in slug_in else slug_in
    slug = slug.replace("layanan/", "").replace("kategori/", "kategori-").strip("/")
    slug = re.sub(r"[^a-z0-9/]+", "-", slug.lower()).strip("-").replace("/", "-")
    if not slug: return
    if slug in seen: return
    seen[slug] = 1
    title = title_clean(title_in) or slug.replace("-", " ").title()
    skip = ("tentang layanan", "ringkasan cepat", "yang anda dapatkan", "persyaratan", "syarat utama",
            "proses", "pertanyaan", "faq", "layanan terkait", "layanan lain", "paket", "kota besar",
            "seluruh indonesia", "kategori lain", "lanjutkan", "hubungi", "konsultasi", "kenapa", "harga jasa",
            "rincian komponen", "yang mempengaruhi", "kapan bayar", "garansi", "instruksi pembayaran", "cara mendapatkan", "catatan penting")
    services.append({
        "slug": slug[:190], "title": title, "category": category_of(slug, title),
        "summary": first_para(rec), "price_text": price_text_of(rec),
        "price_num": parse_price(price_text_of(rec)) or parse_price(rec.get("meta_desc", "")),
        "duration": (clean(rec.get("duration")) or "")[:60],
        "legal": clean(rec.get("legal"))[:190], "instansi": re.split(r"\s+[·—]\s+|\s+Yang Anda Dapatkan\s*", clean(rec.get("instansi")))[0][:80],
        "meta_desc": clean(rec.get("meta_desc"))[:190],
        "about": paras_of(rec, "tentang layanan", "ringkasan cepat", "definisi", "deskripsi", cap=4),
        "benefits": list_of(rec, "yang anda dapatkan", "keuntungan", "benefit", cap=10),
        "requirements": list_of(rec, "persyaratan", "syarat utama", "syarat dokumen", "syarat", cap=12),
        "process": list_of(rec, "proses pengurusan", "proses", "langkah", cap=8),
        "faqs": faqs_of(rec),
        "extra": extras_of(rec, skip),
    })

for r in load("service"):
    u = r["url"].split("web.id/")[-1]
    if "/kategori/" in u: continue  # halaman kategori bukan layanan
    if "/wilayah/" in u: continue   # halaman wilayah → tabel hubs
    add_service(r, u, r.get("h1") or r.get("title", ""))
for r in load("static"):
    u = r["url"].split("web.id/")[-1]
    if u.startswith(("biaya/", "syarat/")) or not u.startswith(("wilayah/",)):
        if u.startswith(("wilayah/",)): continue
        add_service(r, u, r.get("h1") or r.get("title", ""))

# ---------- HUBS (dari /layanan/wilayah/*) ----------
hubs = []
hub_seen = set()
for r in load("service"):
    u = r["url"].split("web.id/")[-1]
    m = re.match(r"layanan/wilayah/(.+)$", u)
    if not m: continue
    slug = m.group(1).strip("/")
    if not slug or slug in hub_seen: continue
    hub_seen.add(slug)
    h1 = clean(r.get("h1")) or clean(r.get("title"))
    mm = re.search(r"[Dd]i\s+([A-Z][\w\s.&]+?)(?:\s*[–—|]|\s*\||$)", h1)
    city = clean(mm.group(1)) if mm else slug.replace("-", " ").title()
    if not city or len(city) > 70: city = slug.replace("-", " ").title()
    hubs.append({"slug": slug[:190], "city": city, "province": "", "title": h1[:200],
                 "content": json.dumps(extras_of(r, ("testimoni", "pertanyaan", "layanan terkait", "faq"), cap=7), ensure_ascii=False)})
print(f"hubs: {len(hubs)} dari /layanan/wilayah/*")

# ---------- PAGES (statis generik) ----------
STATIC_SLUGS = ["tentang-kami", "garansi", "mitra", "kebijakan-privasi", "syarat-ketentuan", "kepatuhan-pro",
                "solusi-korporat", "bumdes", "virtual-office", "kanal-resmi", "roadmap", "paket", "paket-usaha",
                "roadmap-perizinan", "syarat", "industri", "wilayah"]
pages = []
for r in load("static"):
    u = r["url"].split("web.id/")[-1]
    if u.rstrip("/") in STATIC_SLUGS:
        pages.append({"slug": u[:190], "title": clean(r.get("title")).split(" | ")[0][:200],
                      "h1": clean(r.get("h1"))[:200], "meta_desc": clean(r.get("meta_desc"))[:190],
                      "sections": json.dumps(extras_of(r, ("pertanyaan", "faq", "konsultasi"), cap=9), ensure_ascii=False)})
pages = {p["slug"]: p for p in pages}.values()

# ---------- POSTS ----------
posts = []
for r in load("blog") + load("guide"):
    u = r["url"].split("web.id/")[-1]
    typ = "panduan" if u.startswith("panduan/") else "blog"
    slug = u.split("/")[-1]
    secs = extras_of(r, ("pertanyaan yang sering", "konsultasi", "hubungi", "kesimpulan besar", "lanjutkan"), cap=9)
    excerpt = clean(r.get("meta_desc"))[:190] or first_para(r)
    wc = sum(len(p) for s in r["sections"] for p in s.get("paras", []))
    y = "2026" if "2026" in (r.get("title") or "") else "2025"
    posts.append({"type": typ, "slug": slug[:190], "title": title_clean(r.get("h1") or r.get("title")),
                  "excerpt": excerpt, "read_min": str(max(3, wc // 900)), "updated": y,
                  "content": json.dumps(secs, ensure_ascii=False)})
posts = {p["slug"]: p for p in posts}.values()

# ---------- GLOSSARY ----------
glossary = []
for r in load("glos"):
    u = r["url"].split("web.id/")[-1].replace("glosarium/", "")
    term = title_clean(r.get("h1") or u.replace("-", " ").title())
    d = ""
    s = pick_section(r, "definisi")
    if s and s.get("paras"): d = clean(s["paras"][0])
    if not d: d = first_para(r)
    glossary.append({"slug": u[:190], "term": term[:110], "definition": d[:520],
                     "category": category_of(u, term), "content": json.dumps(extras_of(r, ("definisi", "pertanyaan"), cap=4), ensure_ascii=False)})
glossary = {g["slug"]: g for g in glossary}.values()

# ---------- COMPARISONS ----------
comparisons = []
for r in load("compare"):
    u = r["url"].split("web.id/")[-1].replace("bandingkan/", "")
    comparisons.append({"slug": u[:190], "title": title_clean(r.get("h1") or r.get("title"))[:190],
                        "summary": clean(r.get("meta_desc"))[:190],
                        "content": json.dumps(extras_of(r, ("pertanyaan yang sering", "hubungi", "konsultasi"), cap=8), ensure_ascii=False),
                        "faqs": json.dumps(faqs_of(r), ensure_ascii=False)})
comparisons = {c["slug"]: c for c in comparisons}.values()

# ---------- JOBS ----------
jobs = []
for r in load("job"):
    u = r["url"].split("web.id/")[-1].replace("lowongan-kerja/", "")
    kind = "Full-time"
    t = (r.get("h1") or "").lower()
    if "part" in t: kind = "Part-time"
    if "kontrak" in t or "project" in t: kind = "Kontrak"
    jobs.append({"slug": u[:190] or u, "title": title_clean(r.get("h1") or r.get("title"))[:190],
                 "kind": kind, "content": json.dumps(extras_of(r, ("kirim", "lamar"), cap=6), ensure_ascii=False)})
jobs = {j["slug"]: j for j in jobs}.values()

# ---------- TESTIMONIALS ----------
testimonials = []
for r in load("testimonial"):
    src = title_clean(r.get("h1"))[:110]
    src = re.sub(r"^Testimoni\s*", "", src, flags=re.I)
    big = max(r.get("sections", []), key=lambda s: len(s.get("paras", [])), default=None)
    quotes = [p for p in (big.get("paras") if big else []) if len(p) > 60][:9]
    for q in quotes:
        name = "Klien Argolink"
        m = re.search(r"[—–-]\s*([A-Z][\w .,()&]{3,40}?)\s*$", q)
        if m: name = clean(m.group(1))[:70]
        body = clean(re.sub(r"[—–-]\s*[A-Z][\w .,()&]{3,40}?\s*$", "", q))[:600]
        testimonials.append({"name": name, "source_page": src, "quote": body, "rating": 5})
print(f"testimoni: {len(testimonials)} kutipan")

# ---------- FAQS: jawaban asli dari FAQ halaman layanan (jangan mengarang) ----------
pool = {}
for rec in load("service"):
    for f in rec.get("faqs", []):
        q = clean(f.get("q", "")); a = clean(f.get("a", ""))
        if q and a and len(a) > 40:
            key = re.sub(r"[^a-z0-9 ]", "", q.lower()).strip()
            pool.setdefault(key, (q, a))
print(f"pool FAQ dari layanan: {len(pool)}")
faqs = []
faq_page = next((r for r in load("static") if r["url"].rstrip("/").endswith("/faq")), None)
matched = 0
if faq_page:
    for f in faq_page.get("faqs", []):
        q = clean(f.get("q", ""))
        if not q: continue
        key = re.sub(r"[^a-z0-9 ]", "", q.lower()).strip()
        hit = pool.get(key)
        if not hit: continue
        a = hit[1]; matched += 1
        ql = q.lower()
        cat = "Umum"
        if any(w in ql for w in ("biaya", "harga", "bayar", "dp")): cat = "Biaya & Pembayaran"
        elif any(w in ql for w in ("lama", "waktu", "cepat", "hari")): cat = "Waktu Proses"
        elif any(w in ql for w in ("garansi", "gagal", "uang kembali", "refund")): cat = "Garansi"
        elif any(w in ql for w in ("dokumen", "syarat", "ktp", "npwp", "berkas")): cat = "Syarat & Dokumen"
        elif any(w in ql for w in ("pt", "cv", "badan usaha", "notaris", "akta")): cat = "Badan Usaha"
        elif any(w in ql for w in ("halal", "bpom", "ppiu", "pihk", "iata", "sni")): cat = "Sertifikasi"
        elif any(w in ql for w in ("legal", "resmi", "calo", "aman", "percaya", "invoice", "kontrak")): cat = "Kepercayaan"
        faqs.append({"category": cat, "question": q[:210], "answer": a[:700], "sort": len(faqs)})
# tambah Q&A layanan terpopuler yang belum masuk (jawaban asli, bukan karangan)
PREF = [("Apakah NIB bisa diurus", 1), ("Berapa biaya resmi penerbitan NIB", 1), ("pendirian PT", 1), ("sertifikasi halal", 1), ("bpom", 1), ("ppiu", 1), ("pihk", 1), ("pma", 1), ("kbli", 1)]
for rec in load("service"):
    slug_hint = rec["url"]
    for f in rec.get("faqs", []):
        q = clean(f.get("q", "")); a = clean(f.get("a", ""))
        if not (q and a) or len(a) < 60: continue
        key = re.sub(r"[^a-z0-9 ]", "", q.lower()).strip()
        if key in pool and pool[key][0] == q and len(faqs) < 60:
            if any(row["question"] == q for row in faqs): continue
            faqs.append({"category": "Umum", "question": q[:210], "answer": a[:700], "sort": len(faqs)})
        if len(faqs) >= 60: break
    if len(faqs) >= 60: break
faqs = faqs[:60]
print(f"faq: {len(faqs)} (cocok dari /faq: {matched})")

# ---------- KBLI resmi 2025 ----------
kbli_src = json.loads((ROOT / "scripts" / "kbli_full.json").read_text(encoding="utf-8"))["entries"]
def keywords_kbli(e):
    from build_kbli import keywords  # reuse stopword logic
    return keywords({"mencakup": e["mencakup"], "tidak": e["tidak"]})
import sys; sys.path.insert(0, str(ROOT / "scripts"))
from build_kbli import slug_of, keywords as kw_fn
SECTIONS_K = {}
kbli = []
for e in kbli_src:
    secs = e.get("section", "")
    kbli.append({"kode": e["kode"], "slug": slug_of(e["kode"], e["judul"]), "judul": e["judul"],
                 "section": secs, "mencakup": e["mencakup"][:1500], "tidak": e["tidak"][:800],
                 "keywords": kw_fn(e)[:400]})
kbli = {k["kode"]: k for k in kbli}.values()
print(f"kbli: {len(kbli)}")

# ---------- SETTINGS ----------
settings = [
    {"k": "site_name", "v": "Argolink"},
    {"k": "tagline", "v": "Licensing, Certification & PPIU/PIHK Accreditation"},
    {"k": "phone", "v": "+62 812-2234-5856"},
    {"k": "wa", "v": "6281222345856"},
    {"k": "email", "v": "halo@argolink.com"},
    {"k": "address", "v": "PT Arofah Global Sistem Link — NIB 2503250053856 · KBLI 79121 & 79122"},
    {"k": "stats_services", "v": "1500+"}, {"k": "stats_reviews", "v": "880+"},
    {"k": "stats_rating", "v": "4.9"}, {"k": "stats_provinces", "v": "38"},
]

TABLES = OrderedDict([
    ("services", services), ("kbli", kbli), ("posts", posts), ("glossary", glossary),
    ("comparisons", comparisons), ("hubs", hubs), ("jobs", jobs),
    ("testimonials", testimonials), ("faqs", faqs), ("pages", pages), ("settings", settings),
])

# ---------- tulis JSON fallback ----------
# services: file per-slug (detail) + index slim (daftar/search) agar fallback ringan
svc_dir = DATA_DIR / "services"; svc_dir.mkdir(exist_ok=True)
slim = []
for s in services:
    (svc_dir / f"{s['slug']}.json").write_text(json.dumps(s, ensure_ascii=False), encoding="utf-8")
    slim.append({"slug": s["slug"], "title": s["title"], "category": s["category"],
                 "price_text": s["price_text"], "duration": s["duration"], "summary": (s["summary"] or "")[:150]})
(DATA_DIR / "services.json").write_text(json.dumps(slim, ensure_ascii=False), encoding="utf-8")
print(f"data/services.json (index): {len(slim)} rows, {(DATA_DIR/'services.json').stat().st_size/1024:.1f} KB + {len(slim)} file per-slug")
total = 0
for name, rows in TABLES.items():
    if name == "services": continue
    out = DATA_DIR / f"{name}.json"
    out.write_text(json.dumps(list(rows), ensure_ascii=False), encoding="utf-8")
    kb_ = out.stat().st_size / 1024
    total += kb_
    print(f"data/{name}.json: {len(list(rows)):>6} rows, {kb_:8.1f} KB")
print(f"total JSON lainnya: {total/1024:.1f} MB")

# ---------- SQL dump ----------
def esc(v):
    if v is None: return "NULL"
    if isinstance(v, (int, float)): return str(v)
    s = str(v).replace("\\", "\\\\").replace("\x00", "\\0").replace("\n", "\\n").replace("\r", "\\r")
    s = s.replace("\x1a", "\\Z").replace("'", "''")
    return "'" + s + "'"

SCHEMA = """-- ============================================================
-- ARGOLINK — Database lengkap (import via phpMyAdmin)
-- Target: MySQL 5.7+/8.x atau MariaDB 10.3+ (cPanel shared hosting)
-- Cara: buat database kosong di cPanel → pilih database itu di
-- phpMyAdmin → tab Import → pilih file ini → Go.
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS services;
CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(220) NOT NULL,
  category VARCHAR(80) DEFAULT '',
  summary TEXT,
  price_text VARCHAR(80) DEFAULT '',
  price_num BIGINT DEFAULT 0,
  duration VARCHAR(60) DEFAULT '',
  legal VARCHAR(190) DEFAULT '',
  instansi VARCHAR(120) DEFAULT '',
  meta_desc VARCHAR(190) DEFAULT '',
  about MEDIUMTEXT,
  benefits MEDIUMTEXT,
  requirements MEDIUMTEXT,
  process MEDIUMTEXT,
  faqs MEDIUMTEXT,
  extra MEDIUMTEXT,
  KEY idx_cat (category), KEY idx_price (price_num)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS kbli;
CREATE TABLE kbli (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(12) NOT NULL UNIQUE,
  slug VARCHAR(190) NOT NULL UNIQUE,
  judul VARCHAR(220) NOT NULL,
  section VARCHAR(80) DEFAULT '',
  mencakup TEXT,
  tidak TEXT,
  keywords TEXT,
  KEY idx_sec (section), FULLTEXT KEY ft_kbli (judul, keywords)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS posts;
CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(12) NOT NULL DEFAULT 'blog',
  slug VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(220) NOT NULL,
  excerpt VARCHAR(190) DEFAULT '',
  read_min VARCHAR(10) DEFAULT '4',
  updated VARCHAR(20) DEFAULT '',
  content MEDIUMTEXT,
  KEY idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS glossary;
CREATE TABLE glossary (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  term VARCHAR(120) NOT NULL,
  definition TEXT,
  category VARCHAR(60) DEFAULT '',
  content MEDIUMTEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS comparisons;
CREATE TABLE comparisons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(190) NOT NULL,
  summary VARCHAR(190) DEFAULT '',
  content MEDIUMTEXT,
  faqs MEDIUMTEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS hubs;
CREATE TABLE hubs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  city VARCHAR(120) NOT NULL,
  province VARCHAR(80) DEFAULT '',
  title VARCHAR(220) DEFAULT '',
  content MEDIUMTEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS jobs;
CREATE TABLE jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(190) NOT NULL,
  kind VARCHAR(40) DEFAULT 'Full-time',
  content MEDIUMTEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS testimonials;
CREATE TABLE testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) DEFAULT 'Klien Argolink',
  source_page VARCHAR(120) DEFAULT '',
  quote TEXT,
  rating TINYINT DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS faqs;
CREATE TABLE faqs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(60) DEFAULT 'Umum',
  question VARCHAR(210) NOT NULL,
  answer TEXT,
  sort INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS pages;
CREATE TABLE pages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(220) DEFAULT '',
  h1 VARCHAR(220) DEFAULT '',
  meta_desc VARCHAR(190) DEFAULT '',
  sections MEDIUMTEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS settings;
CREATE TABLE settings (
  k VARCHAR(60) PRIMARY KEY,
  v TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
"""

def cols_for(name):
    return list(TABLES_META[name])

TABLES_META = {
    "services": ["slug", "title", "category", "summary", "price_text", "price_num", "duration", "legal", "instansi", "meta_desc", "about", "benefits", "requirements", "process", "faqs", "extra"],
    "kbli": ["kode", "slug", "judul", "section", "mencakup", "tidak", "keywords"],
    "posts": ["type", "slug", "title", "excerpt", "read_min", "updated", "content"],
    "glossary": ["slug", "term", "definition", "category", "content"],
    "comparisons": ["slug", "title", "summary", "content", "faqs"],
    "hubs": ["slug", "city", "province", "title", "content"],
    "jobs": ["slug", "title", "kind", "content"],
    "testimonials": ["name", "source_page", "quote", "rating"],
    "faqs": ["category", "question", "answer", "sort"],
    "pages": ["slug", "title", "h1", "meta_desc", "sections"],
    "settings": ["k", "v"],
}

sql_path = DB_DIR / "argolink.sql"
with sql_path.open("w", encoding="utf-8") as f:
    f.write(SCHEMA)
    f.write("\nSET NAMES utf8mb4;\n")
    for name, rows in TABLES_META.items():
        data = list(TABLES[name])
        if not data: continue
        f.write(f"\n-- {name}: {len(data)} rows\n")
        chunk, i = 60, 0
        while i < len(data):
            part = data[i:i+chunk]
            vals = []
            for r in part:
                row = []
                for c in TABLES_META[name]:
                    v = r.get(c, "")
                    if c in ("about", "benefits", "requirements", "process", "faqs", "extra", "content", "sections"):
                        if not isinstance(v, str): v = json.dumps(v, ensure_ascii=False)
                        if v == "[]" or v == "{}": v = ""
                    row.append(esc(v))
                vals.append("(" + ",".join(row) + ")")
            f.write(f"INSERT INTO `{name}` (`" + "`,`".join(TABLES_META[name]) + "`) VALUES\n" + ",\n".join(vals) + ";\n")
            i += chunk
sz = sql_path.stat().st_size
with sql_path.open("rb") as fi, gzip.open(str(sql_path) + ".gz", "wb", compresslevel=9) as fo:
    fo.write(fi.read())
print(f"SQL: {sql_path} {sz/1048576:.1f} MB · gz {sz/1048576*0.12:.1f} MB")
print("BUILDER OK")
