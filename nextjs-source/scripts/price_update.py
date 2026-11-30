#!/usr/bin/env python3
# ============================================================
# ARGOLINK v3.2.0 — Kenaikan harga layanan +50%
# Aturan:
#  - SEMUA harga JASA Argolink (checkout, katalog, kupon, VO,
#    pajak, sertifikasi, mitra, bundle, hemat, JSON-LD) × 1.5
#  - TIDAK diubah: biaya resmi negara/PNBP/notaris/uji lab,
#    bank garansi, modal disetor, denda, gaji/UMP, omzet threshold,
#    deposito P3MI, benchmark harga pasar, KUR, angka historis
#    di catatan rilis (version.ts).
# Setiap penggantian diverifikasi jumlah kecocokannya.
# ============================================================
import re
import sys
from pathlib import Path

ROOT = Path("/home/z/my-project/argolink-src")
report = []


def fmt_id(x: float, max_dec: int = 3) -> str:
    """20.475 -> '20,475' ; 1462,5 -> '1.462,5' ; 975 -> '975'"""
    s = f"{x:.{max_dec}f}".rstrip("0").rstrip(".")
    if "." in s:
        intpart, dec = s.split(".")
        return f"{int(intpart):,}".replace(",", ".") + "," + dec
    return f"{int(s):,}".replace(",", ".")


def juta(x: int) -> str:
    return fmt_id(x / 1_000_000)


def ribu(x: int) -> str:
    return fmt_id(x / 1_000)


RP_TOKEN = re.compile(
    r"Rp\s?(\d{1,3}(?:\.\d{3})+(?:,\d{1,3})?|\d+(?:,\d{1,3})?)(\s?)(jt|juta|rb|ribu|mil|thousand)?"
)


def scale_token(m: re.Match) -> str:
    """Scale a single 'Rp <num>[unit]' token (unit: jt/juta/rb/ribu/none)."""
    num_s, sep, unit = m.group(1), m.group(2) or "", m.group(3) or ""
    if "." in num_s and "," in num_s:
        val = float(num_s.replace(".", "").replace(",", "."))
    elif "," in num_s:
        val = float(num_s.replace(",", "."))
    elif "." in num_s:
        val = float(num_s.replace(".", ""))
    else:
        val = float(num_s)
    new = val * 1.5
    if unit in ("jt", "juta"):
        # val SUDAH dalam satuan juta — langsung format (tanpa dibagi lagi)
        new_s = fmt_id(new)
    elif unit in ("rb", "ribu", "mil", "thousand"):
        # val SUDAH dalam satuan ribu — langsung format
        new_s = fmt_id(new)
    else:
        new_i = int(round(new))
        new_s = f"{new_i:,}".replace(",", ".")
    return f"Rp {new_s}{sep}{unit}"


def apply_pairs(path: Path, pairs: list, label: str):
    text = path.read_text(encoding="utf-8")
    ok = True
    for old, new, expected in pairs:
        n = text.count(old)
        if n != expected:
            print(f"  !! [{label}] '{old[:60]}' match={n} expected={expected}")
            ok = False
            continue
        text = text.replace(old, new)
    if ok:
        path.write_text(text, encoding="utf-8")
        report.append(f"{label}: {len(pairs)} pola OK")
    else:
        report.append(f"{label}: ADA MISMATCH (tidak ditulis)")
        sys.exit(1)


def scale_price_fields(path: Path, key: str, label: str, expect: int, expect_tokens: int | None = None):
    """price: "Rp ..." -> scale every Rp token inside the quoted value."""
    text = path.read_text(encoding="utf-8")
    pat = re.compile(rf'({key}\s*:\s*")([^"]+)(")')
    count = 0
    tokens = 0

    def repl(m):
        nonlocal count, tokens
        count += 1
        body, n = RP_TOKEN.subn(scale_token, m.group(2))
        tokens += n
        return m.group(1) + body + m.group(3)

    new_text = pat.sub(repl, text)
    if expect is not None and count != expect:
        print(f"  !! [{label}] field {key}: {count} != {expect}")
        sys.exit(1)
    if expect_tokens is not None and tokens != expect_tokens:
        print(f"  !! [{label}] token Rp dalam {key}: {tokens} != {expect_tokens}")
        sys.exit(1)
    path.write_text(new_text, encoding="utf-8")
    report.append(f"{label}: {count} field {key}, {tokens} token diskalakan")


# ============================================================
# PASS 1 — FIELD NUMERIK (regex global pada file terdaftar)
# ============================================================
NUM_FILES = [
    "src/lib/pricing.ts",
    "src/lib/flagship.ts",
    "src/lib/katalog-lengkap.ts",
    "src/lib/virtual-office-data.ts",
    "src/lib/kepatuhan-pro.ts",
    "src/lib/katalog-v2.ts",
    "src/lib/katalog-v3.ts",
    "src/app/virtual-office/page.tsx",
]
NUM_RE = re.compile(r"\b(price|strike|priceFrom|priceTo|priceNumeric|normalPrice|discountPrice|monthly)\s*:\s*(\d[\d_]*)\b")
total_num = 0
for rel in NUM_FILES:
    p = ROOT / rel
    text = p.read_text(encoding="utf-8")

    def num_repl(m):
        global total_num
        key, val = m.group(1), m.group(2)
        v = int(val.replace("_", ""))
        assert (v * 3) % 2 == 0, f"nilai ganjil tak bisa ×1,5: {v}"
        nv = v * 3 // 2
        total_num += 1
        if "_" in val:
            s = f"{nv:_}"
        else:
            s = str(nv)
        return f"{key}: {s}"

    new_text = NUM_RE.sub(num_repl, text)
    if new_text != text:
        p.write_text(new_text, encoding="utf-8")
report.append(f"PASS1 numeric fields: {total_num} nilai × 1,5 (9 file)")

# JSON layanan-500
jp = ROOT / "src/data/layanan-500.json"
jtext = jp.read_text(encoding="utf-8")
jn = 0


def json_repl(m):
    global jn
    jn += 1
    v = int(m.group(2))
    assert (v * 3) % 2 == 0
    return f'{m.group(1)}{v * 3 // 2}{m.group(3)}'


jtext = re.sub(r'("(?:harga|harga_diskon)"\s*:\s*)(\d+)(\s*[,}])', json_repl, jtext)
jp.write_text(jtext, encoding="utf-8")
report.append(f"PASS1 JSON layanan-500: {jn} harga × 1,5")

# ============================================================
# PASS 2 — FIELD STRING price: "Rp ..." / cost: "..." / priceMonthly/Yearly
# ============================================================
scale_price_fields(ROOT / "src/lib/catalog/certifications.ts", "price", "certifications.ts", 46)
scale_price_fields(ROOT / "src/lib/landing-data.ts", "price", "landing-data.ts", 39)
scale_price_fields(ROOT / "src/lib/pmi-services.ts", "price", "pmi-services.ts", 13)
scale_price_fields(ROOT / "src/lib/tax-services.ts", "price", "tax-services.ts", 16)
scale_price_fields(ROOT / "src/app/paket-usaha/page.tsx", "price", "paket-usaha/page.tsx", 6)
scale_price_fields(ROOT / "src/app/bumdes/page.tsx", "price", "bumdes/page.tsx", 3)
scale_price_fields(ROOT / "src/components/landing/certifications.tsx", "price", "certifications.tsx", 4)
scale_price_fields(ROOT / "src/lib/seo-content.ts", "cost", "seo-content.ts (cost)", None)
scale_price_fields(ROOT / "src/lib/virtual-office-data.ts", "priceMonthly", "VO priceMonthly", 6, 6)
scale_price_fields(ROOT / "src/lib/virtual-office-data.ts", "priceYearly", "VO priceYearly", 6, 5)

# ============================================================
# PASS 3 — TEKS PROSA (pasangan eksplisit, jumlah diverifikasi)
# ============================================================
P = []


def pairs(*xs):
    return list(xs)


# --- guru-prompt.ts (tabel harga ARGO AI)
P.append(("src/lib/guru-prompt.ts", pairs(
    ("Rp 455rb", "Rp 682,5rb", 2),
    ("Rp 15,75jt", "Rp 23,625jt", 1),
    ("Rp 45jt", "Rp 67,5jt", 2),
    ("Rp 15,6jt", "Rp 23,4jt", 1),
    ("Rp 26,25jt", "Rp 39,375jt", 1),
    ("Rp 80jt", "Rp 120jt", 2),
    ("Rp 13,65jt", "Rp 20,475jt", 1),
    ("Rp 13jt", "Rp 19,5jt", 1),
    ("Rp 650rb/bulan", "Rp 975rb/bulan", 1),
)))
# --- flagship.ts (konten trio unggulan)
P.append(("src/lib/flagship.ts", pairs(
    ("Rp 13,65 juta", "Rp 20,475 juta", 5),
    ("Rp 15,75 juta", "Rp 23,625 juta", 2),
    ("Rp 26,25 juta", "Rp 39,375 juta", 2),
)))
# --- pricing.ts (tagline hemat)
P.append(("src/lib/pricing.ts", pairs(
    ("hemat Rp 5,2 juta dibanding bulanan", "hemat Rp 7,8 juta dibanding bulanan", 1),
)))
# --- katalog-lengkap.ts (prosa paket & FAQ)
P.append(("src/lib/katalog-lengkap.ts", pairs(
    ("Rp 2,93 juta", "Rp 4,395 juta", 3),
    ("Rp 5,85 juta", "Rp 8,775 juta", 3),
    ("Rp 8,97 juta", "Rp 13,455 juta", 3),
    ("PPIU mulai Rp 15,75 juta", "PPIU mulai Rp 23,625 juta", 1),
    ("mulai Rp 3,9 juta", "mulai Rp 5,85 juta", 1),
    ("Rp 7,8 juta", "Rp 11,7 juta", 2),
    ("Rp 10,92 juta", "Rp 16,38 juta", 1),
    ("Rp 6,83 juta", "Rp 10,245 juta", 1),
    ("Rp 13,65 juta", "Rp 20,475 juta", 1),
    ("Rp 16,12 juta", "Rp 24,18 juta", 1),
)))
# --- catalog/detail-licenses.ts
P.append(("src/lib/catalog/detail-licenses.ts", pairs(
    ("Mulai Rp4,55 juta", "Mulai Rp6,825 juta", 1),
    ("Mulai Rp16,25 juta", "Mulai Rp24,375 juta", 1),
    ("Mulai Rp13 juta untuk izin & dokumen", "Mulai Rp19,5 juta untuk izin & dokumen", 1),
)))
# --- catalog/detail-tax-pmi.ts
P.append(("src/lib/catalog/detail-tax-pmi.ts", pairs(
    ("Mulai Rp975 ribu/bulan", "Mulai Rp1.462.500/bulan", 1),
)))
# --- catalog/certifications.ts (FAQ jasa konsultan)
P.append(("src/lib/catalog/certifications.ts", pairs(
    ("Mulai Rp 15,6 juta jasa konsultan kami", "Mulai Rp 23,4 juta jasa konsultan kami", 1),
)))
# --- virtual-office-data.ts (prosa)
P.append(("src/lib/virtual-office-data.ts", pairs(
    ("Rp 650rb/bulan", "Rp 975rb/bulan", 2),
    ("mulai Rp 650rb", "mulai Rp 975rb", 3),
    ("Mulai Rp 325rb/jam", "Mulai Rp 487,5rb/jam", 1),
    ("Rp 455-585rb/jam", "Rp 682,5-877,5rb/jam", 1),
    ("mulai Rp 1,95jt (notaris & PNBP terpisah", "mulai Rp 2,925jt (notaris & PNBP terpisah", 1),
    ("Rp 5,85jt/tahun", "Rp 8,775jt/tahun", 2),
)))
# --- kepatuhan-pro.ts
P.append(("src/lib/kepatuhan-pro.ts", pairs(
    ("bisa dicegah Rp 650rb/bulan", "bisa dicegah Rp 975rb/bulan", 1),
    ("Mulai Rp 650rb/Bulan", "Mulai Rp 975rb/Bulan", 1),
)))
# --- blog-content.ts (prosa artikel)
P.append(("src/lib/blog-content.ts", pairs(
    ("mulai Rp 455 ribu", "mulai Rp 682,5 ribu", 1),
    ("mulai dari Rp 4,55 juta termasuk akta", "mulai dari Rp 6,825 juta termasuk akta", 1),
    ("seperti milik kami mulai Rp 1,56 juta", "seperti milik kami mulai Rp 2,34 juta", 1),
    ("paket internasional kami mulai Rp 58,5 juta", "paket internasional kami mulai Rp 87,75 juta", 1),
    ("kami mulai Rp 15,75 juta", "kami mulai Rp 23,625 juta", 1),
    ("kami mulai Rp 13,65 juta", "kami mulai Rp 20,475 juta", 1),
    ("mulai Rp 2,6 juta per", "mulai Rp 3,9 juta per", 2),
    ("paket Bisnis mulai Rp 4,55 juta", "paket Bisnis mulai Rp 6,825 juta", 1),
    ("biaya mulai Rp 4,55 juta", "biaya mulai Rp 6,825 juta", 1),
    ("paket Bisnis kami mulai Rp 3,5 juta", "paket Bisnis kami mulai Rp 5,25 juta", 1),
)))
# --- faq-data.ts (id/en/es)
P.append(("src/lib/faq-data.ts", pairs(
    ("Rp 455 ribu", "Rp 682,5 ribu", 2),
    ("Rp 455 thousand", "Rp 682,5 thousand", 2),
    ("Rp 455 mil", "Rp 682,5 mil", 2),
)))
# --- comparisons.ts (jasa pendampingan opsional)
P.append(("src/lib/comparisons.ts", pairs(
    ("pendampingan opsional Rp455-975 ribu", "pendampingan opsional Rp682,5-1.462,5 ribu", 1),
    ("jasa opsional Rp455-975 ribu", "jasa opsional Rp682,5-1.462,5 ribu", 1),
    ("jasa opsional mulai Rp455 ribu", "jasa opsional mulai Rp682,5 ribu", 1),
    ("jasa opsional Rp200-500 ribu", "jasa opsional Rp300-750 ribu", 1),
)))
# --- app/virtual-office/page.tsx (prosa)
P.append(("src/app/virtual-office/page.tsx", pairs(
    ("Mulai Rp 650rb/bln", "Mulai Rp 975rb/bln", 3),
    ("Rp 650rb/bulan", "Rp 975rb/bulan", 4),
    ("Rp 5,85jt/tahun", "Rp 8,775jt/tahun", 3),
)))
# --- app/kepatuhan-pro/page.tsx
P.append(("src/app/kepatuhan-pro/page.tsx", pairs(
    ("Rp 650rb/bulan", "Rp 975rb/bulan", 1),
)))
# --- components/landing/*
P.append(("src/components/landing/certifications.tsx", pairs(
    ("izin inti mulai Rp 15,6jt", "izin inti mulai Rp 23,4jt", 1),
    ("mulai Rp 13jt, 45-90 hari", "mulai Rp 19,5jt, 45-90 hari", 1),
)))
P.append(("src/components/landing/hero.tsx", pairs(
    (">Rp 650rb<", ">Rp 975rb<", 1),
)))
P.append(("src/components/landing/header.tsx", pairs(
    ("mulai Rp 650rb", "mulai Rp 975rb", 1),
    ("from Rp 650k", "from Rp 975k", 1),
)))
P.append(("src/components/landing/virtual-office.tsx", pairs(
    ("Rp 650rb/bulan", "Rp 975rb/bulan", 1),
)))
P.append(("src/components/landing/catalog-teaser.tsx", pairs(
    ("mulai Rp 585 ribu", "mulai Rp 877,5 ribu", 1),
)))
P.append(("src/components/landing/seo-jsonld.tsx", pairs(
    ("Rp 195.000 - Rp 58.500.000", "Rp 292.500 - Rp 87.750.000", 1),
)))
P.append(("src/components/admin/notifications.tsx", pairs(
    ("Rp 9.750.000", "Rp 14.625.000", 1),
)))
# --- api/chat/route.ts (prompt ARGO AI)
P.append(("src/app/api/chat/route.ts", pairs(
    ("jasa Rp 19,5-32,5jt", "jasa Rp 29,25-48,75jt", 1),
    ("Rp 58,5jt", "Rp 87,75jt", 1),
    ("Rp 104jt", "Rp 156jt", 1),
    ("Rp 39jt", "Rp 58,5jt", 2),
    ("Rp 585rb", "Rp 877,5rb", 1),
    ("Rp 3,9jt", "Rp 5,85jt", 1),
    ("Rp 15,75jt", "Rp 23,625jt", 1),
)))
# --- api/roadmap/route.ts (biaya roadmap)
P.append(("src/app/api/roadmap/route.ts", pairs(
    ("Rp455.000-750.000", "Rp682.500-1.125.000", 1),
    ("Rp455.000", "Rp682.500", 4),
    ("Rp195.000", "Rp292.500", 1),
    ("Rp4,55-8,45 juta", "Rp6,825-12,675 juta", 1),
    ("Rp3,25 juta", "Rp4,875 juta", 3),
    ("Rp1.170.000", "Rp1.755.000", 2),
    ("Rp2,6 juta", "Rp3,9 juta", 1),
    ("Rp1,56 juta (subsidi UMKM tersedia)", "Rp2,34 juta (subsidi UMKM tersedia)", 1),
    ("Rp16,25 juta", "Rp24,375 juta", 1),
    ("Rp975rb/bln (jasa)", "Rp1.462.500/bln (jasa)", 1),
    ("Rp1,95 juta/tahun", "Rp2,925 juta/tahun", 1),
    ("Rp325rb-3,25 jt (jasa)", "Rp487,5rb-4,875 jt (jasa)", 1),
)))
# --- katalog-v2.ts (catatan hemat bundel)
P.append(("src/lib/katalog-v2.ts", pairs(
    ("Hemat Rp3,9jt dibanding satuan", "Hemat Rp5,85jt dibanding satuan", 3),
    ("Hemat Rp520rb dibanding satuan", "Hemat Rp780rb dibanding satuan", 1),
    ("Hemat Rp1,56jt dibanding satuan", "Hemat Rp2,34jt dibanding satuan", 1),
    ("Hemat Rp1,04jt dibanding satuan", "Hemat Rp1,56jt dibanding satuan", 1),
    ("Hemat Rp3,25jt", "Hemat Rp4,875jt", 1),
    ("Hemat Rp1,95jt", "Hemat Rp2,925jt", 1),
    ("Hemat Rp2,6jt", "Hemat Rp3,9jt", 1),
    ("Hemat Rp6,5jt dibanding satuan", "Hemat Rp9,75jt dibanding satuan", 1),
    ("Hemat Rp5,2jt dibanding satuan", "Hemat Rp7,8jt dibanding satuan", 1),
    ("Hemat Rp1,3jt dibanding satuan", "Hemat Rp1,95jt dibanding satuan", 1),
)))
# --- mitra/page.tsx (fee tier, tabel komisi, prose)
P.append(("src/app/mitra/page.tsx", pairs(
    ('fee: "Rp25 juta"', 'fee: "Rp37,5 juta"', 1),
    ('fee: "Rp100 juta"', 'fee: "Rp150 juta"', 1),
    ("Rp1,95 – 3,25 jt", "Rp2,925 – 4,875 jt", 1),
    ("Rp5,2 – 9,1 jt", "Rp7,8 – 13,65 jt", 1),
    ("Rp19,5 – 45,5 jt", "Rp29,25 – 68,25 jt", 1),
    ("Rp3,9 – 7,8 jt", "Rp5,85 – 11,7 jt", 1),
    ("Rp6,5 – 15,6 jt", "Rp9,75 – 23,4 jt", 1),
    ("Rp5,2 – 13 jt", "Rp7,8 – 19,5 jt", 1),
    ("Rp1,56 – 3,9 jt / thn", "Rp2,34 – 5,85 jt / thn", 1),
    ("Rp650 rb – 3,9 jt / bln", "Rp975 rb – 5,85 jt / bln", 1),
    ("berinvestasi Rp32,5 juta sekali", "berinvestasi Rp37,5 juta sekali", 1),
    ("Master Franchise Rp130 juta", "Master Franchise Rp150 juta", 1),
)))
# --- testimonials-data.ts (jawaban FAQ harga SPT)
P.append(("src/lib/testimonials-data.ts", pairs(
    ("Mulai Rp 150.000 untuk SPT Tahunan pribadi", "Mulai Rp 225.000 untuk SPT Tahunan pribadi", 1),
)))
# --- i18n/translations-a.ts (id-ms-fil)
P.append(("src/lib/i18n/translations-a.ts", pairs(
    ("Rp 455,000", "Rp 682,500", 1),
    ("Rp 455 ribu", "Rp 682,5 ribu", 1),
)))
# --- public/llms.txt (daftar mesin-baca)
P.append(("public/llms.txt", pairs(
    ("mulai Rp 350.000", "mulai Rp 525.000", 1),
    ("mulai Rp 3 juta", "mulai Rp 4,5 juta", 1),
    ("kupon Rp 3.380.000", "kupon Rp 5.070.000", 2),
    ("kupon Rp 1.310.000", "kupon Rp 1.965.000", 3),
    ("kupon Rp 6.800.000", "kupon Rp 10.200.000", 2),
    ("kupon Rp 1.690.000", "kupon Rp 2.535.000", 1),
    ("kupon Rp 210.000", "kupon Rp 315.000", 1),
    ("kupon Rp 10.000.000", "kupon Rp 15.000.000", 1),
    ("kupon Rp 130.500.000", "kupon Rp 195.750.000", 1),
    ("kupon Rp 2.060.000", "kupon Rp 3.090.000", 1),
    ("kupon Rp 2.620.000", "kupon Rp 3.930.000", 3),
    ("kupon Rp 600.000", "kupon Rp 900.000", 1),
    ("kupon Rp 520.000", "kupon Rp 780.000", 1),
    ("kupon Rp 1.120.000", "kupon Rp 1.680.000", 1),
    ("kupon Rp 1.880.000", "kupon Rp 2.820.000", 1),
    ("kupon Rp 21.250.000", "kupon Rp 31.875.000", 1),
)))

# --- PELengkap: bare numbers guru-prompt (aturan persona) + komentar + i18n lain
P.append(("src/lib/guru-prompt.ts", pairs(
    ("TABEL HARGA RESMI di atas (BPW 455rb,", "TABEL HARGA RESMI di atas (BPW 682,5rb,", 1),
    ("PPIU inti 15,75jt / GO UMRAH 45jt", "PPIU inti 23,625jt / GO UMRAH 67,5jt", 1),
    ("PIHK inti 26,25jt / GO HAJI PLUS 80jt", "PIHK inti 39,375jt / GO HAJI PLUS 120jt", 1),
    ("IATA 13jt · 45-90 hari, VO 650rb)", "IATA 19,5jt · 45-90 hari, VO 975rb)", 1),
)))
P.append(("src/lib/layanan-500.ts", pairs(
    ('"Rp 210 ribu – Rp 130,5 juta"', '"Rp 315 ribu – Rp 195,75 juta"', 1),
)))
P.append(("src/lib/i18n/translations-c.ts", pairs(
    ("Ab 455.000 Rupien", "Ab 682.500 Rupien", 1),
    ("À partir de 455 000 roupies", "À partir de 682 500 roupies", 1),
    ("A partire da 455 mila rupie", "A partire da 682,5 mila rupie", 1),
    ("Al vanaf 455.000 roepia", "Al vanaf 682.500 roepia", 1),
    ("Desde 455 mil rupias", "Desde 682,5 mil rupias", 1),
)))
P.append(("src/lib/i18n/translations-d.ts", pairs(
    ("Już od 455 tysięcy rupii", "Już od 682,5 tysięcy rupii", 1),
    ("От 455 тысяч рупий", "От 682,5 тысяч рупий", 1),
    ("Від 455 тисяч рупій", "Від 682,5 тисяч рупій", 1),
)))
P.append(("src/lib/i18n/translations-b.ts", pairs(
    ("شروع از 455 هزار روپیه", "شروع از 682,5 هزار روپیه", 1),
    ("शुरुआत 455 हज़ार", "शुरुआत 682,5 हज़ार", 1),
    ("455 ஆயிரம் இந்தோனேசி", "682,5 ஆயிரம் இந்தோனேசி", 1),
    ("شروعات 455 ہزار", "شروعات 682,5 ہزار", 1),
    ("من 455 ألف روبية", "من 682,5 ألف روبية", 1),
    ("החל מ-455 אלף רופיה", "החל מ-682,5 אלף רופיה", 1),
)))

CHECK_ONLY = "--check" in sys.argv

if CHECK_ONLY:
    # Verifikasi semua pasangan PASS3 dengan simulasi berurutan (spt apply_pairs), tanpa menulis
    errs = []
    for rel, prs in P:
        text = (ROOT / rel).read_text(encoding="utf-8")
        for old, new, expected in prs:
            n = text.count(old)
            if n != expected:
                errs.append(f"{rel}: '{old[:55]}' match={n} expected={expected}")
            else:
                text = text.replace(old, new)
    if errs:
        print("\n".join(errs))
        print(f"\n{len(errs)} MISMATCH")
    else:
        print("SEMUA PASANGAN COCOK")
    sys.exit(0)

for rel, prs in P:
    apply_pairs(ROOT / rel, prs, rel)

print("\n".join(report))
print("\nSELESAI — semua harga jasa × 1,5")
