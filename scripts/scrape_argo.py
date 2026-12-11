#!/usr/bin/env python
"""Scrape argolink.web.id (Next.js SSR) -> structured JSONL per type.
Resumable: skips URLs already present in output files."""
import json, re, sys, time, threading
from pathlib import Path
from concurrent.futures import ThreadPoolExecutor, as_completed
import requests
from bs4 import BeautifulSoup

SRC = Path("/tmp/argo")
OUT = SRC / "out"; OUT.mkdir(exist_ok=True)
BASE = "https://argolink.web.id"
HDRS = {"User-Agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/126 Safari/537.36"}
lock = threading.Lock()
counts = {}
logf = open(SRC / "progress.log", "a", buffering=1)

def classify(url: str) -> str:
    p = url.split("argolink.com/")[-1].strip("/")
    if p.startswith("layanan/") and "kategori" not in p: return "service"
    if p.startswith("layanan/kategori/"): return "catalog"
    if p.startswith(("jasa-", "biaya-", "syarat-", "industri", "pma-company-registration")): return "service"
    if p.startswith("kbli/"): return "kbli"
    if p.startswith("hub"): return "hub"
    if p.startswith("glosarium"): return "glos"
    if p.startswith("bandingkan"): return "compare"
    if p.startswith("katalog"): return "catalog"
    if p.startswith("blog/"): return "blog"
    if p.startswith("panduan/"): return "guide"
    if p.startswith("testimoni"): return "testimonial"
    if p.startswith("lowongan"): return "job"
    return "static"

def clean(s: str) -> str:
    return re.sub(r"\s+", " ", s or "").strip()

def parse_page(url: str, typ: str, html: str) -> dict:
    soup = BeautifulSoup(html, "html.parser")
    for t in soup(["script", "style", "noscript", "svg", "nav", "footer", "header"]):
        t.decompose()
    main = soup.find("main") or soup.body or soup
    rec = {"url": url, "type": typ, "h1": clean(soup.h1.get_text()) if soup.h1 else "",
           "meta_desc": "", "title": clean(soup.title.get_text()) if soup.title else ""}
    md = soup.find("meta", attrs={"name": "description"})
    if md: rec["meta_desc"] = clean(md.get("content", ""))
    text = clean(main.get_text(" "))

    # structured sections by h2
    sections, cur, faqs = [], {"h2": "", "paras": [], "list": []}, []
    h3cur = None
    def flush_h3():
        nonlocal h3cur
        if h3cur and (h3cur["q"] or h3cur["a"]): faqs.append(h3cur)
        h3cur = None
    for el in main.find_all(["h2", "h3", "p", "li"], recursive=True):
        if el.name == "h2":
            flush_h3()
            if cur["h2"] or cur["paras"] or cur["list"]: sections.append(cur)
            cur = {"h2": clean(el.get_text()), "paras": [], "list": []}
        elif el.name == "h3":
            flush_h3()
            h3cur = {"q": clean(el.get_text()), "a": ""}
        elif el.name == "p":
            t = clean(el.get_text())
            if len(t) > 25 and t not in cur["paras"]:
                cur["paras"].append(t)
                if h3cur and not h3cur["a"]: h3cur["a"] = t
        elif el.name == "li":
            t = clean(el.get_text())
            if 5 < len(t) < 300: cur["list"].append(t)
    flush_h3()
    if cur["h2"] or cur["paras"] or cur["list"]: sections.append(cur)
    rec["sections"] = sections
    rec["faqs"] = faqs

    # field extraction from plain text
    m = re.search(r"[Bb]iaya [jJ]asa [^.]{0,30}?mulai[^.]{0,10}?Rp\s?[\d.,]+\s?(?:rb|ribu|juta|miliar)?", text)
    rec["price_text"] = clean(m.group(0)) if m else ""
    m = re.search(r"estimasi[^.]{0,20}?([\d]+[-–]?\d*\s*hari(?: kerja)?)", text)
    rec["duration"] = clean(m.group(1)) if m else ""
    m = re.search(r"Dasar hukum[:\s]+([^.]{10,220})", text)
    rec["legal"] = clean(m.group(1)) if m else ""
    m = re.search(r"Instansi[:\s]+([^.]{5,160})", text)
    rec["instansi"] = clean(m.group(1)) if m else ""
    rec["textlen"] = len(text)
    return rec

def done_urls() -> set:
    done = set()
    for f in OUT.glob("*.jsonl"):
        for line in f.open(encoding="utf-8"):
            try: done.add(json.loads(line)["url"])
            except Exception: pass
    return done

tasks = []
for lst in SRC.glob("*.txt"):
    for u in lst.read_text().splitlines():
        u = u.strip()
        if not u: continue
        typ = classify(u)
        if typ in ("kbli",): continue  # KBLI resmi 2025 sudah dimiliki
        tasks.append((u.replace("argolink.com", "argolink.web.id"), typ))
tasks = list(dict.fromkeys(tasks))
done = done_urls()
tasks = [(u, t) for u, t in tasks if u not in done]
print(f"total={len(done)+len(tasks)} todo={len(tasks)}", flush=True)

sess = requests.Session(); sess.headers.update(HDRS)

def work(item):
    url, typ = item
    try:
        r = sess.get(url, timeout=30)
        if r.status_code != 200 or len(r.text) < 5000:
            return (typ, url, r.status_code, "short/fail")
        rec = parse_page(url, typ, r.text)
        with lock:
            with (OUT / f"{typ}.jsonl").open("a", encoding="utf-8") as f:
                f.write(json.dumps(rec, ensure_ascii=False) + "\n")
            counts[typ] = counts.get(typ, 0) + 1
            if sum(counts.values()) % 100 == 0:
                logf.write(f"progress {sum(counts.values())}\n")
        return (typ, url, 200, "ok")
    except Exception as e:
        return (typ, url, 0, str(e)[:80])

t0 = time.time()
with ThreadPoolExecutor(max_workers=12) as ex:
    futs = [ex.submit(work, t) for t in tasks]
    for i, fu in enumerate(as_completed(futs), 1):
        typ, url, code, msg = fu.result()
        if code != 200:
            logf.write(f"FAIL {code} {url} {msg}\n")
        if i % 500 == 0:
            print(f"{i}/{len(tasks)} elapsed={int(time.time()-t0)}s", flush=True)
print("DONE", dict(counts), f"elapsed={int(time.time()-t0)}s", flush=True)
