#!/usr/bin/env python
"""Tambah halaman-halaman yang hilang ke docs/ (demo GitHub Pages) dari data hasil scrape.
Memakai shell/templat demo yang ada (faq.html) agar konsisten dengan desain demo lama."""
import json, re
from pathlib import Path

ROOT = Path("/home/z/my-project")
DOCS = ROOT / "docs"
SITE = ROOT / "site" / "data"
tpl = (DOCS / "faq.html").read_text(encoding="utf-8")

def jload(name):
    return json.loads((SITE / f"{name}.json").read_text(encoding="utf-8"))

def esc(s): return re.sub(r"\s+", " ", str(s or "")).strip()

# pisah templat: PRE (sebelum hero), FOOTER (dari <footer>)
m_hero = tpl.find('<header class="page-hero">')
m_foot = tpl.find('<footer>')
PRE = tpl[:m_hero]
FOOT = tpl[m_foot:]

def shell(title, desc, rel_prefix, body):
    """rel_prefix: '' utk root, '../' utk subfolder"""
    p = PRE
    p = re.sub(r"<title>.*?</title>", f"<title>{esc(title)} | Demo Argolink</title>", p)
    p = re.sub(r'<meta name="description" content="[^"]*">', f'<meta name="description" content="{esc(desc)}">', p, count=1)
    p = re.sub(r'href="((?:\.\./)?(?:index|katalog|kbli|kalkulator|paket|wilayah|blog|faq|tentang)\.html)"', rf'href="{rel_prefix}\1"', p)
    p = re.sub(r'<link rel="stylesheet" href="assets/style.css">', f'<link rel="stylesheet" href="{rel_prefix}assets/style.css">', p)
    p = re.sub(r'<a href="(assets/|img/)', rf'<a href="{rel_prefix}\1', p)
    p = re.sub(r'aria-current="page"', '', p)
    return p + body + "\n\n" + FOOT

def hero(title, sub, crumb2="Halaman"):
    return f'''<header class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="index.html">Beranda</a><span class="sep">/</span><b>{esc(crumb2)}</b></div>
    <h1>{title}</h1>
    <p>{esc(sub)}</p>
  </div>
</header>'''

def section(inner, alt=False):
    cls = "section alt" if alt else "section"
    return f'<section class="{cls}"><div class="container">{inner}</div></section>'

def card(icon, t, d, href=None, meta=None):
    inner = f'<div class="ico">{icon}</div><h3>{esc(t)}</h3><p>{esc(d)}</p>' + (f'<div class="meta">{meta}</div>' if meta else '')
    if href: return f'<a class="card link" href="{href}">{inner}</a>'
    return f'<div class="card">{inner}</div>'

def grid(items):
    return '<div class="grid g3">' + "".join(items) + '</div>'

def kv_sections(sections, max_len=10000):
    out, n = [], 0
    for s in sections:
        h = esc(s.get("h2", "")); paras = [esc(x) for x in s.get("paras", [])]; lis = [esc(x) for x in s.get("list", [])]
        if not (h or paras or lis): continue
        out.append(f'<h2>{h}</h2>' if h else '')
        out += [f'<p>{p}</p>' for p in paras]
        if lis: out.append('<ul>' + ''.join(f'<li>{x}</li>' for x in lis) + '</ul>')
        n += len(h) + sum(len(x) for x in paras)
        if n > max_len: break
    return "".join(out)

# ---------- 1) glosarium ----------
glos = jload("glossary")
body = hero('Glosarium <em>Perizinan</em> — 215 Istilah', 'Semua istilah dunia perizinan & legalitas usaha Indonesia, dijelaskan singkat.', 'Glosarium')
body += section('<div class="grid g2">' + "".join(f'<div class="card"><h3>{esc(g["term"])}</h3><p>{esc(g["definition"])}</p></div>' for g in glos) + '</div>')
(DOCS / "glosarium.html").write_text(shell("Glosarium Perizinan — 215 Istilah", "Pengertian NIB, OSS-RBA, SRL, PKP, AMDAL dan 210+ istilah perizinan lain.", "", body), encoding="utf-8")

# ---------- 2) bandingkan ----------
comp = jload("comparisons")
body = hero('Perbandingan <em>X vs Y</em>', f'{len(comp)} perbandingan izin & badan usaha: biaya, waktu, syarat, rekomendasi.', 'Perbandingan')
body += section(grid([card('⚖️', c["title"], c.get("summary") or "Perbandingan lengkap dua pilihan perizinan.", f'katalog.html?q={c["slug"].replace("-", "+")}') for c in comp]))
(DOCS / "bandingkan.html").write_text(shell("Perbandingan Izin — X vs Y", "Beda PT vs CV, UKL-UPL vs AMDAL, ITAS vs ITAP — perbandingan jelas.", "", body), encoding="utf-8")

# ---------- 3) testimoni ----------
testi = jload("testimonials")
body = hero('Testimoni <em>Klien Kami</em>', 'Rating 4,9/5 dari 880+ ulasan — cerita asli pemilik usaha.', 'Testimoni')
body += section('<div class="grid g3">' + "".join(
    f'<div class="card"><p style="font-style:italic">“{esc(t["quote"][:260])}”</p><div class="meta"><b style="color:var(--green-900)">{esc(t["name"])}</b> · <span style="color:var(--gold)">★★★★★</span></div></div>' for t in testi) + '</div>')
(DOCS / "testimoni.html").write_text(shell("Testimoni Klien — 880+ Ulasan, Rating 4.9", "Kisah nyata klien Argolink: travel umroh, kafe, tambang, klinik, PMI.", "", body), encoding="utf-8")

# ---------- 4) biaya (daftar harga) ----------
svc = jload("services")
priced = sorted([s for s in svc if s.get("price_num", 0) > 0], key=lambda s: s["price_num"])[:240]
cats = {}
for s in priced: cats.setdefault(s["category"] or "Layanan Umum", []).append(s)
body = hero('Daftar Biaya <em>Transparan</em>', f'{len(priced)}+ layanan dengan harga jelas — tanpa biaya tersembunyi.', 'Daftar Biaya')
inner = ""
for cat, items in list(cats.items())[:14]:
    inner += f'<h2 style="margin:26px 0 12px">{esc(cat)}</h2><div class="kbli-grid">' + "".join(
        f'<a class="kbli-card" href="katalog.html?q={s["title"][:40].replace(" ", "+")}"><span class="kode">{esc(s["price_text"])}</span><b>{esc(s["title"])}</b><span>{esc(s["duration"] or "estimasi cepat")} → katalog</span></a>' for items_ in [items] for s in items_[:12]) + '</div>'
body += section(inner + '<div class="infobox" style="margin-top:24px">💰 Harga = biaya jasa (biaya resmi instansi terpisah bila ada). Lihat versi penuh di situs produksi.</div>')
(DOCS / "biaya.html").write_text(shell("Daftar Biaya Layanan — Harga Transparan", "Daftar harga jasa pengurusan perizinan & sertifikasi Argolink.", "", body), encoding="utf-8")

# ---------- 5) kontak ----------
body = hero('Hubungi <em>Kami</em>', 'Konsultan siaga 24/7 via WhatsApp — respon rata-rata di bawah 5 menit.', 'Kontak')
body += section('<div class="grid g2">' +
    card('💬', 'WhatsApp — tercepat', 'Respon rata-rata < 5 menit di jam kerja.', 'https://wa.me/6281222345856', '<span>+62 812-2234-5856</span>') +
    card('✉', 'Email', 'Proposal, kerja sama & kebutuhan korporat.', 'mailto:halo@argolink.com', '<span>halo@argolink.com</span>') +
    card('🏢', 'Legalitas & Alamat', 'PT Arofah Global Sistem Link — NIB 2503250053856 · KBLI 79121 & 79122. Senin–Sabtu 08.00–20.00 WIB.') +
    card('📱', 'Sosial Media', 'Instagram · TikTok · LinkedIn · YouTube — @argolink.') + '</div>')
(DOCS / "kontak.html").write_text(shell("Kontak Argolink — WhatsApp +62 812-2234-5856", "Hubungi tim Argolink via WhatsApp, telepon, atau email.", "", body), encoding="utf-8")

# ---------- 6) halaman statis dari pages.json ----------
PAGE_SLUGS = {
    "mitra": ("Program Mitra & Kemitraan", "Program kemitraan & reseller Argolink."),
    "garansi": ("Garansi Uang Kembali", "Komitmen garansi Argolink jika izin gagal terbit."),
    "kebijakan-privasi": ("Kebijakan Privasi", "Bagaimana Argolink melindungi data pribadi Anda."),
    "syarat-ketentuan": ("Syarat & Ketentuan", "Ketentuan penggunaan layanan Argolink."),
    "kanal-resmi": ("Kanal Resmi Pemerintah", "Daftar kanal resmi instansi — hindari penipuan."),
    "virtual-office": ("Virtual Office & Penyewaan Alamat", "Alamat bisnis resmi untuk legalitas usaha."),
    "bumdes": ("Layanan BUMDes", "Pendirian & pengelolaan badan usaha milik desa."),
    "kepatuhan-pro": ("Kepatuhan Pro — Langganan", "Pengingat & pendampingan kepatuhan bulanan."),
    "solusi-korporat": ("Solusi Korporat", "Perizinan skala korporat & multi-badan usaha."),
    "roadmap": ("Roadmap Legalitas Usaha", "Peta jalan legalitas dari nol sampai ekspansi."),
    "roadmap-perizinan": ("Roadmap Perizinan", "Peta jalan perizinan bertahap."),
    "industri": ("Perizinan per Industri", "Peta izin per industri: kuliner, tambang, kesehatan, dll."),
}
pages_data = {p["slug"]: p for p in jload("pages")}
built = []
for slug, (title, desc) in PAGE_SLUGS.items():
    p = pages_data.get(slug)
    if not p: continue
    body = hero(esc(p.get("h1") or title), p.get("meta_desc") or desc, title)
    body += section('<div class="content-shell" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:34px">' + kv_sections(json.loads(p.get("sections") or "[]")) + '</div>')
    (DOCS / f"{slug}.html").write_text(shell(title, desc, "", body), encoding="utf-8")
    built.append(slug)
print("halaman statis dibuat:", built)

# ---------- 7) cek-izin / cek-dokumen / kalender / kalkulator-pajak ----------
body = hero('Cek Izin dengan <em>AI</em> — 60 Detik', 'Jawab 4 pertanyaan, dapatkan rekomendasi izin & KBLI yang tepat — via WhatsApp.', 'Cek Izin')
body += section('<div class="grid g2">' +
    card('1️⃣', 'Ceritakan bidang usaha', 'Kuliner, retail, travel, tambang, klinik — apa saja.') +
    card('2️⃣', 'Sebutkan status badan usaha', 'Belum punya / perorangan / CV / PT.') +
    card('3️⃣', 'Target pasar', 'Lokal, nasional, atau ekspor.') +
    card('4️⃣', 'Terima rekomendasi', 'Izin + KBLI + estimasi biaya & waktu — gratis.', 'https://wa.me/6281222345856', '<span>Mulai cek via WhatsApp →</span>') + '</div>')
(DOCS / "cek-izin.html").write_text(shell("Cek Izin Usaha dengan AI — 60 Detik", "Rekomendasi izin & KBLI instan via WhatsApp.", "", body), encoding="utf-8")

body = hero('AI Cek <em>Dokumen</em>', 'Foto dokumen perizinan Anda — kami periksa kelengkapan & validitasnya, gratis.', 'Cek Dokumen')
body += section('<div class="content-shell" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:34px"><ol class="steps" style="margin-left:22px"><li style="margin-bottom:10px">Foto dokumen (NIB, sertifikat standar, izin, akta).</li><li style="margin-bottom:10px">Kirim via WhatsApp ke +62 812-2234-5856.</li><li style="margin-bottom:10px">Tim periksa kelengkapan, masa berlaku & potensi masalah.</li><li>Hasil + rekomendasi dikirim balik — <b>gratis</b>.</li></ol><a class="btn btn-primary" href="https://wa.me/6281222345856" target="_blank" rel="noopener">Kirim Dokumen via WhatsApp →</a></div>')
(DOCS / "cek-dokumen.html").write_text(shell("AI Cek Dokumen — Foto Langsung Diperiksa", "Periksa kelengkapan dokumen perizinan gratis via WhatsApp.", "", body), encoding="utf-8")

body = hero('Kalender <em>Kepatuhan</em>', 'Deadline pajak & laporan bulanan/tahunan usaha Indonesia.', 'Kalender Kepatuhan')
body += section('''<div class="content-shell" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:34px">
<h2 style="margin-top:0">Bulanan</h2><table style="width:100%;border-collapse:collapse"><thead><tr><th style="text-align:left;padding:10px;border-bottom:2px solid var(--border)">Kewajiban</th><th style="text-align:left;padding:10px;border-bottom:2px solid var(--border)">Deadline</th></tr></thead><tbody>
<tr><td style="padding:9px 10px;border-bottom:1px solid var(--border)">PPh 21 (setor)</td><td style="padding:9px 10px;border-bottom:1px solid var(--border)"><b>15</b> bulan berikutnya</td></tr>
<tr><td style="padding:9px 10px;border-bottom:1px solid var(--border)">PPh Final UMKM 0,5% (setor)</td><td style="padding:9px 10px;border-bottom:1px solid var(--border)"><b>15</b> bulan berikutnya</td></tr>
<tr><td style="padding:9px 10px;border-bottom:1px solid var(--border)">PPN (setor)</td><td style="padding:9px 10px;border-bottom:1px solid var(--border)"><b>Akhir bulan</b> berikutnya</td></tr>
<tr><td style="padding:9px 10px;border-bottom:1px solid var(--border)">SPT Masa PPN (lapor)</td><td style="padding:9px 10px;border-bottom:1px solid var(--border)"><b>Akhir bulan</b> berikutnya</td></tr></tbody></table>
<h2 style="margin-top:22px">Tahunan</h2><table style="width:100%;border-collapse:collapse"><tbody>
<tr><td style="padding:9px 10px;border-bottom:1px solid var(--border)">SPT Tahunan PPh Orang Pribadi</td><td style="padding:9px 10px;border-bottom:1px solid var(--border)"><b>31 Maret</b></td></tr>
<tr><td style="padding:9px 10px;border-bottom:1px solid var(--border)">SPT Tahunan PPh Badan</td><td style="padding:9px 10px;border-bottom:1px solid var(--border)"><b>30 April</b></td></tr>
<tr><td style="padding:9px 10px;border-bottom:1px solid var(--border)">Laporan tahunan OSS-RBA</td><td style="padding:9px 10px;border-bottom:1px solid var(--border)"><b>Sebelum 31 Desember</b></td></tr></tbody></table>
<p style="font-size:13px;color:#6b7f74;margin-top:14px">* Konfirmasi selalu ke kanal resmi DJP — tanggal dapat berubah.</p></div>''')
(DOCS / "kalender-kepatuhan.html").write_text(shell("Kalender Kepatuhan — Deadline Pajak & Laporan", "Deadline kepatuhan bulanan & tahunan usaha Indonesia.", "", body), encoding="utf-8")

body = hero('Kalkulator <em>PPh 21</em>', 'Simulasi tarif progresif UU HPP: bruto, biaya jabatan, PTKP, pajak terutang.', 'Kalkulator Pajak')
body += section('''<div class="content-shell" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:34px">
<p style="margin-bottom:14px">Rumus PPh 21 pegawai (UU HPP):</p>
<ul style="margin-left:22px"><li style="margin-bottom:8px">Bruto setahun = gaji bulanan × 12</li>
<li style="margin-bottom:8px">Biaya jabatan = 5% × bruto, maks <b>Rp 6 juta/tahun</b></li>
<li style="margin-bottom:8px">PTKP: TK/0 Rp 54 juta · K/0 Rp 58,5 juta · +Rp 4,5 juta per tanggungan (maks 3)</li>
<li style="margin-bottom:8px">Tarif progresif: 5% (≤60 jt) · 15% (60–250 jt) · 25% (250–500 jt) · 30% (500 jt–5 M) · 35% (&gt;5 M)</li></ul>
<p style="margin-top:14px">Contoh: gaji Rp 8,5 jt/bulan (K/0) → PKP ≈ Rp 28,5 jt → PPh 21 setahun ≈ <b>Rp 1,4 jt</b> (≈ Rp 118 rb/bulan).</p>
<a class="btn btn-primary" href="kalkulator.html">Kalkulator Biaya Usaha →</a></div>''')
(DOCS / "kalkulator-pajak.html").write_text(shell("Kalkulator PPh 21 — Simulasi Pajak Pegawai", "Simulasi PPh 21 tarif progresif UU HPP.", "", body), encoding="utf-8")

# ---------- 8) blog & panduan ----------
posts = jload("posts")
for typ in ("blog", "panduan"):
    sub = DOCS / typ
    sub.mkdir(exist_ok=True)
    for p in [x for x in posts if x["type"] == typ]:
        content = json.loads(p.get("content") or "[]")
        body = hero(esc(p["title"]), p.get("excerpt") or "", "Blog" if typ == "blog" else "Panduan")
        body += section('<div class="content-shell" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:34px">' +
                        f'<div class="meta" style="margin-bottom:16px">📖 {esc(p.get("read_min"))} menit baca · diperbarui {esc(p.get("updated"))}</div>' +
                        kv_sections(content, max_len=14000) +
                        '<div class="infobox" style="margin-top:20px">💬 <b>Punya pertanyaan?</b> <a href="https://wa.me/6281222345856" target="_blank" rel="noopener">Tanya konsultan via WhatsApp</a> — gratis.</div></div>')
        (sub / f"{p['slug']}.html").write_text(shell(p["title"], p.get("excerpt") or "", "../", body), encoding="utf-8")
print(f"blog: 13 + panduan: 16 artikel")

# ---------- 9) patch footer/nav di SEMUA halaman docs ----------
nav_new = ' <a href="glosarium.html">Glosarium</a><a href="bandingkan.html">Perbandingan</a><a href="testimoni.html">Testimoni</a><a href="biaya.html">Biaya</a><a href="kontak.html">Kontak</a>'
n1 = n2 = 0
for f in DOCS.glob("*.html"):
    t = f.read_text(encoding="utf-8")
    if 'href="glosarium.html"' in t: continue
    t2 = t.replace('<a href="tentang.html">Tentang</a>', '<a href="tentang.html">Tentang</a>' + nav_new)
    if t2 != t: n1 += 1
    f.write_text(t2, encoding="utf-8")
nav_new_sub = nav_new.replace('href="', 'href="../')
for f in (DOCS / "kbli").glob("*.html"):
    t = f.read_text(encoding="utf-8")
    if 'href="../glosarium.html"' in t: continue
    t2 = t.replace('<a href="../tentang.html">Tentang</a>', '<a href="../tentang.html">Tentang</a>' + nav_new_sub)
    if t2 != t: n2 += 1
    f.write_text(t2, encoding="utf-8")
print(f"nav patched: {n1} root + {n2} kbli pages")
print("DOCS EXTRA OK")
