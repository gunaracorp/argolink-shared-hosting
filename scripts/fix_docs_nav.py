#!/usr/bin/env python
"""Kembalikan nav-links atas ke 9 tautan asli (tambahan tetap di footer saja)."""
import re
from pathlib import Path

DOCS = Path("/home/z/my-project/docs")
ROOT_LINKS = ('<a href="index.html">Beranda</a><a href="katalog.html">Layanan</a><a href="kbli.html">KBLI</a>'
              '<a href="kalkulator.html">Kalkulator</a><a href="paket.html">Paket</a><a href="wilayah.html">Wilayah</a>'
              '<a href="blog.html">Blog</a><a href="faq.html">FAQ</a><a href="tentang.html">Tentang</a>')
SUB_LINKS = ROOT_LINKS.replace('href="', 'href="../')

def fix(t, links):
    return re.sub(r'(<div class="nav-links"[^>]*>).*?(</div>)',
                  lambda m: m.group(1) + links + m.group(2), t, count=1, flags=re.S)

n1 = n2 = 0
for f in list(DOCS.glob("*.html")) + list((DOCS / "blog").glob("*.html")) + list((DOCS / "panduan").glob("*.html")):
    t = f.read_text(encoding="utf-8")
    t2 = fix(t, ROOT_LINKS if f.parent == DOCS else SUB_LINKS)
    if t2 != t:
        f.write_text(t2, encoding="utf-8"); n1 += 1
for f in (DOCS / "kbli").glob("*.html"):
    t = f.read_text(encoding="utf-8")
    t2 = fix(t, SUB_LINKS)
    if t2 != t:
        f.write_text(t2, encoding="utf-8"); n2 += 1
print(f"nav dikembalikan: {n1} halaman umum + {n2} kbli")
