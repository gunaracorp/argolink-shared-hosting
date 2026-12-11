#!/usr/bin/env python3
"""Generate versi PENUH KBLI 2025: 1 kode = 1 halaman detail + indeks pencarian.

Input : scripts/kbli_full.json (ekstraksi resmi PerBPS 7/2025)
Output: docs/kbli/<kode>-<slug>.html (1.559 halaman) + docs/kbli.html (indeks)
"""
import json
import re
from pathlib import Path

ROOT = Path("/home/z/my-project")
DOCS = ROOT / "docs"
DATA = json.loads((ROOT / "scripts" / "kbli_full.json").read_text(encoding="utf-8"))
ENT = DATA["entries"]
SECTIONS = DATA["sections"]

WA = "https://wa.me/6281222345856"
WA_NUM = "+62 812-2234-5856"
EMAIL = "halo@argolink.com"
EDISI = "KBLI 2025 · Peraturan Kepala BPS No. 7 Tahun 2025"

NAV_ITEMS = [
    ("index.html", "Beranda"), ("katalog.html", "Layanan"), ("kbli.html", "KBLI"),
    ("kalkulator.html", "Kalkulator"), ("paket.html", "Paket"), ("wilayah.html", "Wilayah"),
    ("blog.html", "Blog"), ("faq.html", "FAQ"), ("tentang.html", "Tentang"),
]


def esc(s: str) -> str:
    return (s.replace("&", "&amp;").replace("<", "&lt;").replace(">", "&gt;")
             .replace('"', "&quot;"))


def slug_of(kode: str, judul: str) -> str:
    base = re.sub(r"[^a-z0-9]+", "-", judul.lower()).strip("-")
    return f"{kode}-{base[:80]}"


def nav_html(current: str, base: str = "") -> str:
    out = ""
    for href, label in NAV_ITEMS:
        cur = ' aria-current="page"' if href == current else ""
        out += f'<a href="{base}{href}"{cur}>{label}</a>'
    return out


def rupiah_placeholder(x):  # keep import simple; unused
    return x


def page_shell(cur_page: str, title: str, desc: str, body: str, breadcrumb: str,
               sub: bool = False) -> str:
    P = "../" if sub else ""  # prefix jalur utk halaman di subfolder kbli/
    return f'''<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{esc(title)}</title>
<meta name="description" content="{esc(desc)}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{P}assets/style.css">
</head>
<body>

<div class="topbar">
  <div class="container">
    <span>🏆 <b>PPIU &amp; PIHK No. 1</b> — pusat sertifikasi &amp; akreditasi Indonesia</span>
    <span>☎ <a href="{WA}" target="_blank" rel="noopener">{WA_NUM}</a> · ✉ <a href="mailto:{EMAIL}">{EMAIL}</a></span>
  </div>
</div>

<nav class="nav" id="nav">
  <div class="container">
    <a class="brand" href="{P}index.html" aria-label="Argolink beranda">
      <span class="logo">A</span>
      <span>Argolink<small>Perizinan · Sertifikasi</small></span>
    </a>
    <div class="nav-links" aria-label="Menu utama">{nav_html(cur_page, P)}</div>
    <div class="nav-cta">
      <a class="btn btn-ghost" href="{P}kalkulator.html">Cek Biaya</a>
      <a class="btn btn-primary" href="{WA}" target="_blank" rel="noopener">Konsultasi Gratis</a>
    </div>
    <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false">
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <div class="mobile-menu" id="mobileMenu">
      {nav_html(cur_page, P)}
      <a class="btn btn-primary" href="{WA}" target="_blank" rel="noopener">Konsultasi Gratis via WhatsApp</a>
    </div>
  </div>
</nav>
{body}
<!-- FOOTER KBLI -->
<footer>
  <div class="container">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="brand" href="{P}index.html" style="color:#fff"><span class="logo">A</span><span>Argolink<small>Perizinan · Sertifikasi</small></span></a>
        <p>Database {EDISI}. Layanan pengurusan izin untuk semua kode ini tersedia di Argolink — legal 100%, garansi kontrak.</p>
      </div>
      <div>
        <h4>Navigasi</h4>
        <ul>
          <li><a href="{P}katalog.html">Katalog 144 Layanan</a></li>
          <li><a href="{P}kbli.html">Indeks KBLI 2025</a></li>
          <li><a href="{P}kalkulator.html">Kalkulator Biaya &amp; Pajak</a></li>
          <li><a href="{P}paket.html">Paket &amp; Bundel</a></li>
          <li><a href="{P}konsultasi.html">Konsultasi Gratis</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul class="foot-contact">
          <li><a href="{WA}" target="_blank" rel="noopener">{WA_NUM}</a></li>
          <li><a href="mailto:{EMAIL}">{EMAIL}</a></li>
          <li>Tasikmalaya · Melayani 38 Provinsi</li>
        </ul>
      </div>
    </div>
    <div class="foot-bottom">
      <div class="container">
        <span>© 2026 PT Arofah Global Sistem Link · Argolink v3.2.0</span>
        <span class="demo-note">Sumber kode &amp; deskripsi: {EDISI} (dokumen resmi BPS)</span>
      </div>
    </div>
  </div>
</footer>

<a class="wa-float" href="{WA}" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
  <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm5.4 14.1c-.2.7-1.3 1.3-1.8 1.3-.5.1-1.1.1-1.8-.1-.4-.1-.9-.3-1.6-.6a11.6 11.6 0 0 1-5.6-5c-.4-.7-.7-1.5-.7-2.2 0-.7.3-1.3.7-1.7.2-.2.4-.3.6-.3h.5c.2 0 .4 0 .6.4l.9 2c.1.2.1.4 0 .6l-.4.6c-.2.2-.3.4-.1.7.6 1 1.2 1.7 2.1 2.3.5.4 1 .6 1.3.8.3.1.5.1.7-.1l.7-.8c.2-.2.4-.3.6-.2l2 .9c.3.2.4.3.4.5s0 .7-.2 1.2Z"/></svg>
</a>
<button class="top-float" id="toTop" aria-label="Kembali ke atas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 19V5m-6 6 6-6 6 6"/></svg></button>

<div class="modal" id="searchModal" role="dialog" aria-modal="true" aria-label="Pencarian cepat">
  <div class="modal-box">
    <div class="m-head">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#0E7A55" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4-4"/></svg>
      <input id="searchInput" type="text" placeholder="Cari halaman, layanan, atau kode KBLI…" autocomplete="off">
      <kbd style="background:rgba(14,122,85,.09);border-radius:7px;padding:3px 9px;font-size:11px;font-weight:800;color:#0E7A55">ESC</kbd>
    </div>
    <div class="m-list" id="searchList"></div>
  </div>
</div>
<script src="{P}assets/app.js"></script>
</body>
</html>
'''


def detail_body(e: dict, prev_e: dict | None, next_e: dict | None, siblings: list[dict]) -> str:
    kode, judul = e["kode"], e["judul"]
    sec = SECTIONS.get(e["section"], "")
    slug = slug_of(kode, judul)
    wa_msg = (f"Halo Argolink! Saya mau urus usaha dengan KBLI {kode} — {judul}. "
              "Mohon pemetaan izin yang wajib, estimasi biaya & timeline-nya. Terima kasih!")
    tidak = f'''
      <h3 style="font-size:16px;color:var(--green-900);margin:22px 0 8px">Tidak Mencakup</h3>
      <p style="color:var(--muted);font-size:14.5px;line-height:1.7">{esc(e["tidak"])}</p>''' if e["tidak"] else ""

    prev_link = (f'<a class="btn btn-ghost" href="{prev_e["slug"]}.html">← {prev_e["kode"]}</a>'
                 if prev_e else "<span></span>")
    next_link = (f'<a class="btn btn-ghost" href="{next_e["slug"]}.html">{next_e["kode"]} →</a>'
                 if next_e else "<span></span>")
    sib = "".join(
        f'<a class="chip-btn" href="{s["slug"]}.html">{s["kode"]} · {esc(s["judul"])}</a>'
        for s in siblings)
    sib_block = f'''
    <h3 style="font-size:16px;color:var(--green-900);margin:26px 0 12px">Kode lain di sektor {esc(sec)}</h3>
    <div class="chips">{sib}</div>''' if sib else ""

    return f'''
<header class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="../index.html">Beranda</a><span class="sep">/</span><a href="../kbli.html">KBLI 2025</a><span class="sep">/</span><b>{kode}</b></div>
    <h1>KBLI <em>{kode}</em></h1>
    <p style="font-size:clamp(16px,2.4vw,20px);color:#fff;font-weight:700">{esc(judul)}</p>
    <p style="margin-top:8px"><span class="chip" style="background:rgba(232,185,66,.2);color:var(--gold-soft)">Seksi {e["section"]} — {esc(sec)}</span>
    <span class="chip">Golongan Pokok {e["divisi"]}</span></p>
  </div>
</header>

<section class="section">
  <div class="container" style="max-width:860px">
    <div class="panel rv">
      <span class="tag-badge">{EDISI}</span>
      <h3 style="font-size:16px;color:var(--green-900);margin:16px 0 8px">Mencakup</h3>
      <p style="color:var(--ink);font-size:14.5px;line-height:1.75">{esc(e["mencakup"])}</p>{tidak}
      <div class="alert-note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>Judul &amp; deskripsi diambil langsung dari dokumen resmi {EDISI}. Pemetaan risiko &amp; izin turunan untuk bisnis Anda — konsultasikan gratis dengan tim Argolink.</div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px">
        <a class="btn btn-primary" target="_blank" rel="noopener" href="{WA}?text={wa_msg.replace(' ', '%20').replace('—', '%E2%80%94')}">Urus KBLI {kode} via WhatsApp</a>
        <a class="btn btn-ghost" href="../kalkulator.html">Hitung Biaya →</a>
        <a class="btn btn-ghost" href="../konsultasi.html">Form Konsultasi</a>
      </div>
    </div>
    <div style="display:flex;justify-content:space-between;margin-top:22px">{prev_link}{next_link}</div>
    {sib_block}
    <div class="cross-links">
      <a class="btn btn-ghost" href="../kbli.html">← Indeks {len(ENT)} Kode</a>
      <a class="btn btn-ghost" href="../katalog.html">Katalog Layanan</a>
    </div>
  </div>
</section>'''


KBLI_INDEX_JS = r'''<script>
(function(){
  var D = JSON.parse(document.getElementById("kbli-data").textContent);
  var grid = document.getElementById("grid"), chips = document.getElementById("chips"),
      input = document.getElementById("q"), count = document.getElementById("count"),
      more = document.getElementById("more"), empty = document.getElementById("empty");
  var sec = "Semua", q = (new URLSearchParams(location.search)).get("q") || "", limit = 120;
  input.value = q;
  function esc(s){ var d = document.createElement("div"); d.textContent = s; return d.innerHTML; }
  function filtered(){
    var ql = q.toLowerCase().trim();
    return D.k.filter(function(x){
      var okS = sec === "Semua" || x.sec === sec;
      var okQ = !ql || (x.kode + " " + x.nama + " " + (x.d || "")).toLowerCase().indexOf(ql) > -1;
      return okS && okQ;
    });
  }
  function card(x){
    return '<a class="kbli-card" href="kbli/' + x.slug + '.html">' +
      '<span class="kode">' + esc(x.kode) + '</span><b>' + esc(x.nama) + '</b>' +
      '<span>' + esc(x.sec) + ' → halaman detail</span></a>';
  }
  function render(){
    var items = filtered(), shown = items.slice(0, limit);
    count.innerHTML = "Menampilkan <b>" + Math.min(shown.length, items.length) + "</b> dari <b>" + items.length + "</b> kode" +
      (items.length > shown.length ? " (perbanyak pencarian untuk mempersempit)" : "") +
      (sec !== "Semua" ? " · sektor <b>" + esc(sec) + "</b>" : "") +
      (q ? ' · pencarian \u201c' + esc(q) + '\u201d' : "");
    grid.innerHTML = shown.map(card).join("");
    more.style.display = items.length > shown.length ? "inline-flex" : "none";
    empty.style.display = items.length ? "none" : "block";
  }
  chips.innerHTML = ["Semua"].concat(D.s).map(function(s){
    return '<button class="chip-btn' + (s === sec ? " active" : "") + '" data-sec="' + esc(s) + '">' + esc(s) + '</button>';
  }).join("");
  chips.addEventListener("click", function(e){
    var b = e.target.closest(".chip-btn"); if (!b) return;
    sec = b.dataset.sec;
    chips.querySelectorAll(".chip-btn").forEach(function(x){ x.classList.toggle("active", x === b); });
    render();
  });
  input.addEventListener("input", function(){ q = input.value; limit = 120; render(); });
  more.addEventListener("click", function(){ limit += 240; render(); });
  render();
})();
</script>'''


def kbli_index_body(initial: list[dict] | None = None) -> str:
    n = len(ENT)
    per = {}
    for e in ENT:
        per[e["section"]] = per.get(e["section"], 0) + 1
    chips_meta = " · ".join(f"{k} {per.get(k, 0)}" for k in sorted(per))
    if initial:
        static_cards = "".join(
            f'<a class="kbli-card" href="kbli/{x["slug"]}.html">'
            f'<span class="kode">{x["kode"]}</span><b>{esc(x["nama"])}</b>'
            f'<span>{esc(x["sec"])} → halaman detail</span></a>'
            for x in initial)
        noscript = ('<noscript><p style="font-size:13px;color:#8a6d1f;margin-top:10px">'
                    'Pencarian &amp; filter sektor membutuhkan JavaScript — '
                    '120 kode pertama tetap tampil di bawah.</p></noscript>')
    else:
        static_cards, noscript = "", ""
    return f'''
<header class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="index.html">Beranda</a><span class="sep">/</span><b>KBLI 2025</b></div>
    <h1>Database <em>KBLI 2025</em> — {n} Kode Penuh</h1>
    <p>Edisi resmi yang berlaku: <b>Peraturan Kepala BPS No. 7 Tahun 2025</b> — {len(SECTIONS)} seksi (A–U), 87 golongan pokok, 519 subgolongan. Setiap kode punya halaman detail sendiri dengan deskripsi resmi BPS.</p>
    <p style="margin-top:10px;color:#9dc2b2;font-size:12.5px">Per sektor: {chips_meta}</p>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="filter-bar">
      <div class="search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4-4"/></svg>
        <input id="q" type="search" placeholder="Cari kode atau nama usaha… (mis. 56101, restoran, halal)" aria-label="Cari KBLI">
      </div>
      <div class="chips" id="chips" role="group" aria-label="Filter sektor"></div>
      {noscript}
    </div>
    <div class="result-bar" id="count"></div>
    <div class="kbli-grid" id="grid">{static_cards}</div>
    <div class="center" style="margin-top:26px"><button class="btn btn-ghost" id="more" style="display:none">Tampilkan lebih banyak ↓</button></div>
    <div class="empty-state" id="empty" style="display:none">
      <b>Kode tidak ditemukan</b>
      Coba kata kunci lain — atau konsultasi gratis, tim kami bantu cari kode KBLI 2025 yang tepat untuk bisnis Anda.
    </div>
    <div class="cross-links">
      <a class="btn btn-ghost" href="kalkulator.html">Hitung Biaya Usaha →</a>
      <a class="btn btn-primary" href="konsultasi.html">Tanya Kode KBLI yang Tepat</a>
    </div>
  </div>
</section>'''


STOP = set("""yang ini dan untuk pada dengan dalam adalah aktivitas usaha kegiatan
kelompok mencakup jenis seperti termasuk juga lainnya lain dari ke di atau lihat
kode subgolongan golongan tersebut serta bisa tidak berupa meliputi antara oleh
sampai agar karena jika bila secara baik hingga lebih hanya pula masih sebagai
akan telah tidaknya mencakupnya kategori berbagai sebagian bahan produk jasa
menghasilkan menghasilkan kegiatan yang bergerak bidang hal satu sama
""".split())


def keywords(e: dict) -> str:
    toks = re.findall(r"[a-z0-9\-/]{4,}", (e["mencakup"] + " " + e["tidak"]).lower())
    uniq, seen = [], set()
    for t in toks:
        if t in STOP or t in seen:
            continue
        seen.add(t)
        uniq.append(t)
        if len(" ".join(uniq)) > 300:
            break
    return " ".join(uniq)


def main():
    kbli_dir = DOCS / "kbli"
    kbli_dir.mkdir(exist_ok=True)
    data = [{"kode": e["kode"], "nama": e["judul"],
             "sec": SECTIONS.get(e["section"], ""), "slug": slug_of(e["kode"], e["judul"]),
             "d": keywords(e)}
            for e in ENT]
    # simpan slug kembali utk navigasi prev/next & sibling
    for e, d in zip(ENT, data):
        e["slug"] = d["slug"]

    # 1) halaman detail
    for i, e in enumerate(ENT):
        prev_e = ENT[i - 1] if i > 0 else None
        next_e = ENT[i + 1] if i + 1 < len(ENT) else None
        sib = [x for x in ENT if x["section"] == e["section"] and x["kode"] != e["kode"]]
        # 8 sibling: 4 sebelum & 4 sesudah posisi
        idx = next((j for j, x in enumerate(sib) if x["kode"] > e["kode"]), len(sib))
        siblings = sib[max(0, idx - 4): idx - 4 + 8][:8]
        body = detail_body(e, prev_e, next_e, siblings)
        page = page_shell("kbli.html",
                          f"KBLI {e['kode']} — {e['judul']} | KBLI 2025 | Demo Argolink",
                          f"Kode KBLI 2025 {e['kode']} ({e['judul']}) — deskripsi resmi BPS, sektor {SECTIONS.get(e['section'], '')}. Urus izinnya via Argolink.",
                          body, e["kode"], sub=True)
        (kbli_dir / f"{e['slug']}.html").write_text(page, encoding="utf-8")

    # 2) indeks
    payload = json.dumps({"s": [SECTIONS[k] for k in sorted(SECTIONS)], "k": data},
                         ensure_ascii=False)
    idx_page = page_shell("kbli.html",
                          f"Database KBLI 2025 — {len(ENT)} Kode Penuh + Halaman Detail | Demo Argolink",
                          f"Cari {len(ENT)} kode KBLI 2025 resmi (PerBPS 7/2025) dalam {len(SECTIONS)} sektor — tiap kode punya halaman detail berisi deskripsi resmi BPS.",
                          kbli_index_body(initial=data[:120]), "KBLI 2025")
    idx_page = idx_page.replace("</body>", f'<script id="kbli-data" type="application/json">{payload}</script>\n{KBLI_INDEX_JS}\n</body>')
    (DOCS / "kbli.html").write_text(idx_page, encoding="utf-8")

    total = sum((DOCS / "kbli" / f"{e['slug']}.html").stat().st_size for e in ENT)
    print(f"halaman detail : {len(ENT)} ({total // 1024 // 1024} MB)")
    print(f"indeks kbli.html: {(DOCS / 'kbli.html').stat().st_size // 1024} KB")
    print("sample:", data[0]["slug"], "|", data[-1]["slug"])


if __name__ == "__main__":
    main()
