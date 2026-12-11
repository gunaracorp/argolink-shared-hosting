#!/usr/bin/env python
"""Rebuild scripts/kbli_full.json dari PDF resmi PerBPS 7/2025 + halaman detail docs/kbli/.
Output format sama seperti sebelumnya: {"entries":[{kode, judul, section, mencakup, tidak}]}."""
import json, re
from pathlib import Path
import fitz

ROOT = Path("/home/z/my-project")

# ---------- 1) parse PDF resmi ----------
d = fitz.open('/tmp/argo/perbps7b.pdf')
full = "\n".join(p.get_text() for p in d)
full = re.sub(r"\n\s*-\s*\d{1,4}\s*-\s*\n", "\n", full)          # buang penanda halaman "- 384 -"
lines = [re.sub(r"\s+", " ", l).strip() for l in full.split("\n")]
text = "\n".join(l for l in lines if l)

code_pat = re.compile(r"^(\d{5})\s+(\S.{5,})$")
starts = []
for i, l in enumerate(lines):
    m = code_pat.match(l)
    if m:
        kode, judul = m.group(1), m.group(2).strip()
        if "lihat subgolongan" in judul.lower() or "lihat kelompok" in judul.lower():
            continue
        starts.append((i, kode, judul))
print("kode di PDF:", len(starts), "| unik:", len(set(s[1] for s in starts)))

def entry_body(i):
    end = starts[i + 1][0] if i + 1 < len(starts) else len(lines)
    return " ".join(lines[starts[i][0] + 1: end])

pdf = {}
for i in range(len(starts)):
    kode, judul = starts[i][1], starts[i][2]
    body = entry_body(i)
    low = body.lower()
    cut = None
    for marker in ("tidak mencakup", "tidak termasuk"):
        j = low.rfind(marker)
        if j > 60:
            cut = j
            break
    if cut:
        menc = re.sub(r"\s+", " ", body[:cut]).strip()
        tidak = re.sub(r"\s+", " ", body[cut:]).strip()
    else:
        excl = re.findall(r"([A-Za-z][^;{}]{8,170}?,\s*lihat\s+(?:subgolongan|kelompok|golongan|kelas)\s*[\dA-Za-z]+)", body)
        excl = [re.sub(r"\s+", " ", x).strip() for x in excl]
        tidak = "; ".join(excl)
        menc = re.sub(r"\s+", " ", body).strip()
    pdf[kode] = {"judul": judul, "mencakup": menc, "tidak": tidak}
n_tidak = sum(1 for v in pdf.values() if v["tidak"])
print("entry dgn 'tidak':", n_tidak, "/", len(pdf))
print("sample 56101:", pdf.get("56101", {}).get("judul"), "| tidak len:", len(pdf.get("56101", {}).get("tidak", "")))

# ---------- 2) ekstrak halaman detail (untuk section + judul Title Case) ----------
pages = {}
for f in (ROOT / "docs" / "kbli").glob("*.html"):
    h = f.read_text(encoding="utf-8", errors="ignore")
    t = re.search(r"<title>KBLI\s+(\d{5})\s+—\s+([^|]+)\|", h)
    if not t: continue
    kode, judul = t.group(1), t.group(2).strip()
    m = re.search(r"Seksi\s+([IVX]+)\s+—\s+([^<]+)<", h)
    section = re.sub(r"<[^>]+>", "", m.group(2)).strip() if m else ""
    menc = ""
    mm = re.search(r">Mencakup</h3>\s*<p[^>]*>(.*?)</p>", h, re.S)
    if mm:
        menc = re.sub(r"<[^>]+>", " ", mm.group(1))
        menc = re.sub(r"\s+", " ", menc).strip()
    pages[kode] = {"judul": judul, "section": section, "mencakup_page": menc}
print("halaman terbaca:", len(pages))

# ---------- 3) gabung ----------
entries = []
missing_pdf = []
for kode in sorted(pages):
    p = pages[kode]
    pf = pdf.get(kode)
    if pf:
        judul = p["judul"] or pf["judul"]
        menc = pf["mencakup"] or p["mencakup_page"]
        tidak = pf["tidak"]
    else:
        missing_pdf.append(kode)
        judul, menc, tidak = p["judul"], p["mencakup_page"], ""
    entries.append({"kode": kode, "judul": judul, "section": p["section"], "mencakup": menc, "tidak": tidak})
print("total:", len(entries), "| tidak ada di PDF:", len(missing_pdf), missing_pdf[:10])

# ---------- 4) keywords + slug (logika sama dgn build_kbli) ----------
STOP = set("""yang ini dan untuk pada dengan dalam adalah aktivitas usaha kegiatan
kelompok mencakup jenis seperti termasuk juga lainnya lain dari ke di atau lihat
kode subgolongan golongan tersebut serta bisa tidak berupa meliputi antara oleh
sampai agar karena jika bila secara baik hingga lebih hanya pula masih sebagai
akan telah tidaknya mencakupnya kategori berbagai sebagian bahan produk jasa
menghasilkan menghasilkan kegiatan yang bergerak bidang hal satu sama
""".split())
def keywords(e):
    toks = re.findall(r"[a-z0-9\-/]{4,}", (e["mencakup"] + " " + e["tidak"]).lower())
    uniq, seen = [], set()
    for t in toks:
        if t in STOP or t in seen: continue
        seen.add(t); uniq.append(t)
        if len(" ".join(uniq)) > 300: break
    return " ".join(uniq)
def slugify(s):
    s = s.lower()
    s = re.sub(r"[^a-z0-9]+", "-", s).strip("-")
    return re.sub(r"-{2,}", "-", s)
for e in entries:
    e["keywords"] = keywords(e)
    e["slug"] = f"{e['kode']}-{slugify(e['judul'])}"

out = ROOT / "scripts" / "kbli_full.json"
sections_map = {}
for e in entries:
    if e["section"]: sections_map[e["section"]] = e["section"]
out.write_text(json.dumps({"source": "PerBPS 7/2025 (PDF resmi) + halaman detail", "sections": sections_map, "entries": entries}, ensure_ascii=False), encoding="utf-8")
print("OK →", out, f"{out.stat().st_size/1048576:.2f} MB | sections:", len(sections_map))
