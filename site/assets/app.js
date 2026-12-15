/* Argolink — app.js (vanilla, tanpa dependensi) */
(function () {
  'use strict';
  // mobile nav
  var burger = document.querySelector('.burger'), menu = document.getElementById('menu');
  if (burger && menu) {
    burger.addEventListener('click', function () {
      menu.classList.toggle('open');
      burger.setAttribute('aria-expanded', menu.classList.contains('open'));
    });
    menu.querySelectorAll('div > a').forEach(function (a) {
      a.addEventListener('click', function (e) {
        if (window.innerWidth <= 880 && a.nextElementSibling && a.nextElementSibling.classList.contains('drop')) {
          e.preventDefault();
          a.parentElement.classList.toggle('open');
        }
      });
    });
  }
  // reveal on scroll
  var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: .12 }) : null;
  document.querySelectorAll('.rv').forEach(function (el) { io ? io.observe(el) : el.classList.add('in'); });
  // to-top
  var top = document.querySelector('.totop');
  if (top) top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* ---- ArgoMotion: progress bar + header shadow + totop dalam SATU rAF scroll ---- */
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var bar = document.createElement('div'); bar.className = 'am-progress'; document.body.appendChild(bar);
  var header = document.querySelector('header.site'), ticking = false;
  function onScroll() {
    if (ticking) return; ticking = true;
    requestAnimationFrame(function () {
      var h = document.documentElement, max = h.scrollHeight - window.innerHeight;
      bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, window.scrollY / max) : 0) + ')';
      if (header) header.classList.toggle('scrolled', window.scrollY > 8);
      if (top) top.classList.toggle('show', window.scrollY > 600);
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  // stagger grid: kartu berderet muncul satu per satu (delay via --i, cap 8)
  if (!reduce && io) {
    document.querySelectorAll('.g2,.g3,.g4,.tool-grid,.steps,.why-items').forEach(function (g) {
      Array.prototype.forEach.call(g.children, function (c, i) {
        if (c.classList.contains('rv')) return;
        c.classList.add('rv'); c.style.setProperty('--i', Math.min(i, 7));
        io.observe(c);
      });
    });
  }

  // counter statistik: angka berhitung naik saat terlihat (ease-out cubic)
  if (!reduce && 'IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        cio.unobserve(e.target);
        var el = e.target, to = parseInt(el.getAttribute('data-to'), 10) || 0,
            suf = el.getAttribute('data-suffix') || '', t0 = null, dur = 1100;
        function step(ts) {
          if (!t0) t0 = ts;
          var p = Math.min(1, (ts - t0) / dur); p = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(to * p).toLocaleString('id-ID') + suf;
          if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
    }, { threshold: .4 });
    document.querySelectorAll('.am-count').forEach(function (el) { cio.observe(el); });
  }
  // tahun footer
  document.querySelectorAll('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

  /* ---- indeks KBLI (data JSON dihalaman) ---- */
  var kbliData = document.getElementById('kbli-data');
  var grid = document.getElementById('grid');
  if (kbliData && grid) {
    var D = JSON.parse(kbliData.textContent);
    var chips = document.getElementById('chips'), input = document.getElementById('q'),
        count = document.getElementById('count'), more = document.getElementById('more'), empty = document.getElementById('empty');
    var sec = 'Semua', q = (new URLSearchParams(location.search)).get('q') || '', limit = 120;
    input.value = q;
    function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
    function filtered() {
      var ql = q.toLowerCase().trim();
      return D.k.filter(function (x) {
        var okS = sec === 'Semua' || x.s === sec;
        var okQ = !ql || (x.k + ' ' + x.n + ' ' + (x.d || '')).toLowerCase().indexOf(ql) > -1;
        return okS && okQ;
      });
    }
    function card(x) {
      return '<a class="kbli-card" href="/kbli/' + x.slug + '"><span class="kode">' + esc(x.k) +
        '</span><b>' + esc(x.n) + '</b><span>' + esc(x.s) + ' → halaman detail</span></a>';
    }
    function render() {
      var items = filtered(), shown = items.slice(0, limit);
      count.innerHTML = 'Menampilkan <b>' + Math.min(shown.length, items.length) + '</b> dari <b>' + items.length +
        '</b> kode' + (sec !== 'Semua' ? ' · sektor <b>' + esc(sec) + '</b>' : '') +
        (q ? ' · pencarian \u201C' + esc(q) + '\u201D' : '');
      grid.innerHTML = shown.map(card).join('');
      more.style.display = items.length > shown.length ? 'inline-flex' : 'none';
      empty.style.display = items.length ? 'none' : 'block';
    }
    chips.innerHTML = ['Semua'].concat(D.s).map(function (s) {
      return '<button class="chip-btn' + (s === sec ? ' active' : '') + '" data-sec="' + esc(s) + '">' + esc(s) + '</button>';
    }).join('');
    chips.addEventListener('click', function (e) {
      var b = e.target.closest('.chip-btn'); if (!b) return;
      sec = b.dataset.sec;
      chips.querySelectorAll('.chip-btn').forEach(function (x) { x.classList.toggle('active', x === b); });
      render();
    });
    input.addEventListener('input', function () { q = input.value; limit = 120; render(); });
    more.addEventListener('click', function () { limit += 240; render(); });
    render();
  }

  /* ---- pencarian layanan (indeks) ---- */
  var svcData = document.getElementById('svc-data');
  var svcGrid = document.getElementById('svc-grid');
  if (svcData && svcGrid) {
    var S = JSON.parse(svcData.textContent);
    // FIX: id elemen sebelumnya 'sq' tapi di halaman dirender sebagai 'svc-q'
    // — akibatnya pencarian instan /layanan mati + error JS menghentikan skrip berikutnya.
    var sq = document.getElementById('svc-q'), sCount = document.getElementById('svc-count');
    var sqv = (new URLSearchParams(location.search)).get('q') || '';
    sq.value = sqv;
    function esc2(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
    function sRender() {
      var ql = sqv.toLowerCase().trim();
      var items = S.filter(function (x) { return !ql || (x.t + ' ' + x.c + ' ' + (x.d || '')).toLowerCase().indexOf(ql) > -1; });
      var shown = items.slice(0, 96);
      sCount.innerHTML = 'Menampilkan <b>' + shown.length + '</b> dari <b>' + items.length.toLocaleString('id-ID') + '</b> layanan';
      svcGrid.innerHTML = shown.map(function (x) {
        return '<a class="kbli-card" href="/layanan/' + x.slug + '"><span class="kode">' + esc2(x.c) +
          '</span><b>' + esc2(x.t) + '</b><span>' + (x.p ? 'mulai <b class="kode">' + esc2(x.p) + '</b> · ' : '') + (x.w || 'konsultasi gratis') + '</span></a>';
      }).join('') || '';
      if (!items.length) svcGrid.innerHTML = '<div class="empty-state" style="grid-column:1/-1"><b>Layanan tidak ditemukan</b>Coba kata kunci lain, atau konsultasi gratis — tim kami carikan layanan yang tepat.</div>';
    }
    sq.addEventListener('input', function () { sqv = sq.value; sRender(); });
    sRender();
  }

  /* ---- kalkulator biaya usaha ---- */
  var calc = document.getElementById('calc');
  if (calc) {
    calc.addEventListener('submit', function (e) {
      e.preventDefault();
      var kblis = calc.kbli.value.trim(), omzet = parseFloat(String(calc.omzet.value).replace(/[^\d]/g, '')) || 0,
          badan = calc.badan.value, out = document.getElementById('calc-out');
      if (!kblis || !omzet) { out.innerHTML = '<div class="infobox amber">Lengkapi KBLI dan omzet tahunan terlebih dahulu.</div>'; return; }
      var pph = badan === 'umkm' ? omzet * 0.005 : omzet * 0.02;
      var rows = [
        ['PPh Final ' + (badan === 'umkm' ? '0,5% (PP 55/2022)' : '2% (baru memenuhi kriteria) (PP 55/2022)'), pph],
        ['NIB & Sertifikat Standar (OSS-RBA) — biaya jasa', 455000],
        ['Konsultasi & pendampingan Argolink', 0]
      ];
      if (badan === 'pt') rows.push(['Pendirian PT (aktanotaris + pengesahan)', 3000000]);
      if (badan === 'cv') rows.push(['Pendirian CV (aktanotaris + pengesahan)', 1600000]);
      var total = rows.reduce(function (a, r) { return a + r[1]; }, 0);
      var fmt = function (n) { return 'Rp ' + n.toLocaleString('id-ID'); };
      out.innerHTML = '<table><thead><tr><th>Komponen</th><th style="text-align:right">Estimasi</th></tr></thead><tbody>' +
        rows.map(function (r) { return '<tr><td>' + r[0] + '</td><td style="text-align:right">' + fmt(r[1]) + '</td></tr>'; }).join('') +
        '<tr><th>Total estimasi tahun pertama</th><th style="text-align:right">' + fmt(total) + '</th></tr></tbody></table>' +
        '<p style="font-size:13px;color:#6b7f74">* Estimasi indikatif. KBLI ' + kblis + ' — hubungi konsultan untuk rincian pasti sesuai lokasi & profil usaha.</p>';
    });
  }

  /* ---- kalkulator pajak (PPh 21 pegawai, tarif progresif UU HPP) ---- */
  var tax = document.getElementById('tax-calc');
  if (tax) {
    tax.addEventListener('submit', function (e) {
      e.preventDefault();
      var bulanan = parseFloat(String(tax.gaji.value).replace(/[^\d]/g, '')) || 0;
      var status = tax.status.value, out = document.getElementById('tax-out');
      if (!bulanan) { out.innerHTML = '<div class="infobox amber">Masukkan gaji bruto per bulan terlebih dahulu.</div>'; return; }
      var bruto = bulanan * 12;
      var bj = Math.min(bruto * 0.05, 6000000);                 // biaya jabatan 5%, maks 6 jt/th
      var neto = bruto - bj;
      var ptkp = 54000000;                                      // TK/0
      // FIX: sebelumnya += 54000000 (salah) — status kawin hanya menambah 4,5 jt
      // (K/0 = 58,5 jt; K/3 = 72 jt). Angka lama membuat pajak K/* jauh terlalu kecil.
      if (status[0] === 'K') ptkp += 4500000;                   // kawin +4,5 jt
      var tang = Math.min(parseInt(status[1]) || 0, 3);
      ptkp += tang * 4500000;
      var pk = Math.max(0, neto - ptkp), sisa = pk, pajak = 0;
      var layers = [[60000000, .05], [190000000, .15], [250000000, .25], [4500000000, .30], [Infinity, .35]];
      layers.forEach(function (L) { if (sisa > 0) { var t = Math.min(sisa, L[0]); pajak += t * L[1]; sisa -= t; } });
      var fmt = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };
      out.innerHTML = '<table><tbody>' +
        '<tr><td>Gaji bruto setahun</td><td style="text-align:right"><b>' + fmt(bruto) + '</b></td></tr>' +
        '<tr><td>Biaya jabatan (5%, maks 6 jt)</td><td style="text-align:right">-' + fmt(bj) + '</td></tr>' +
        '<tr><td>PTKP (' + status + ')</td><td style="text-align:right">-' + fmt(ptkp) + '</td></tr>' +
        '<tr><td>Penghasilan kena pajak</td><td style="text-align:right"><b>' + fmt(pk) + '</b></td></tr>' +
        '<tr><th>PPh 21 setahun</th><th style="text-align:right">' + fmt(pajak) + '</th></tr>' +
        '<tr><th>≈ per bulan (TER rata)</th><th style="text-align:right">' + fmt(pajak / 12) + '</th></tr></tbody></table>' +
        '<p style="font-size:13px;color:#6b7f74">* Simulasi tarif progresif UU HPP (Pasal 17). Pemotongan bulanan nyata memakai skema TER (PMK 168/2023) — dapat berbeda dari rata-rata ini.</p>';
    });
  }
})();
