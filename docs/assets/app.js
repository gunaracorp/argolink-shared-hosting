(function(){
  "use strict";
  var WA = "https://wa.me/6281222345856";
  /* ---- Mobile menu ---- */
  var burger = document.getElementById("burger"),
      menu = document.getElementById("mobileMenu");
  burger.addEventListener("click", function(){
    var open = menu.classList.toggle("open");
    burger.setAttribute("aria-expanded", open ? "true" : "false");
  });
  menu.addEventListener("click", function(e){
    if (e.target.tagName === "A") { menu.classList.remove("open"); burger.setAttribute("aria-expanded","false"); }
  });

  /* ---- Reveal on scroll ---- */
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(en){
      if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); }
    });
  }, {threshold:.12});
  document.querySelectorAll(".rv").forEach(function(el, i){
    el.style.transitionDelay = (i % 4) * 60 + "ms";
    io.observe(el);
  });

  /* ---- Count-up stats ---- */
  var counted = false;
  var statIO = new IntersectionObserver(function(en){
    if (en[0].isIntersecting && !counted) {
      counted = true;
      document.querySelectorAll("[data-count]").forEach(function(el){
        var target = parseInt(el.dataset.count, 10),
            suffix = el.dataset.suffix || "",
            start = null, dur = 1400;
        function tick(ts){
          if (!start) start = ts;
          var p = Math.min((ts - start) / dur, 1);
          el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 3))) + (p === 1 ? suffix : "");
          if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
      });
      statIO.disconnect();
    }
  }, {threshold:.4});
  var statsEl = document.querySelector(".stats");
  if (statsEl) statIO.observe(statsEl);

  /* ---- Back to top + nav shadow ---- */
  var toTop = document.getElementById("toTop"), nav = document.getElementById("nav");
  window.addEventListener("scroll", function(){
    toTop.classList.toggle("show", window.scrollY > 600);
    nav.style.boxShadow = window.scrollY > 8 ? "0 10px 30px -14px rgba(7,39,29,.35)" : "none";
  }, {passive:true});
  toTop.addEventListener("click", function(){ window.scrollTo({top:0, behavior:"smooth"}); });

  /* ---- Ctrl+K search (lintas halaman) ---- */
  var DATA = [
    {t:"Beranda", d:"Landing Argolink", h:"index.html"},
    {t:"Katalog Layanan", d:"144 layanan · 31 kategori · harga asli", h:"katalog.html"},
    {t:"Database KBLI", d:"1.559 kode KBLI 2025 · 21 sektor · halaman detail", h:"kbli.html"},
    {t:"Kalkulator Biaya & Pajak", d:"Biaya layanan · PPh 21 · UMKM · PPN", h:"kalkulator.html"},
    {t:"Paket & Bundel", d:"PPIU · PIHK · IATA · GO UMRAH · GO HAJI", h:"paket.html"},
    {t:"Wilayah Layanan", d:"38 provinsi · 514+ kota/kab", h:"wilayah.html"},
    {t:"Blog & Panduan", d:"13 artikel panduan perizinan", h:"blog.html"},
    {t:"FAQ", d:"12 pertanyaan yang sering diajukan", h:"faq.html"},
    {t:"Tentang Argolink", d:"PT Arofah Global Sistem Link", h:"tentang.html"},
    {t:"Konsultasi Gratis", d:"Form langsung terkirim ke WhatsApp", h:"konsultasi.html"},
    {t:"NIB & OSS-RBA", d:"Rp 682.500 · terbit 1 hari", h:"katalog.html?q=NIB"},
    {t:"Pendirian PT", d:"Rp 6.825.000 · 3 hari", h:"katalog.html?q=Pendirian PT"},
    {t:"Sertifikasi PPIU", d:"Biro perjalanan umrah · Rp 23.625.000", h:"paket.html"},
    {t:"Akreditasi PIHK", d:"Haji plus · Rp 39.375.000", h:"paket.html"},
    {t:"Registrasi IATA GoLite", d:"Agen tiket global · Rp 20.475.000", h:"paket.html"},
    {t:"GO UMRAH — paket penuh", d:"Bundle · Rp 67.500.000", h:"paket.html"},
    {t:"GO HAJI PLUS — paket penuh", d:"Bundle · Rp 120.000.000", h:"paket.html"},
    {t:"Virtual Office 48 Lokasi", d:"30 kota · alamat berbadan hukum", h:"katalog.html?q=virtual"},
    {t:"Kalkulator PPh 21", d:"Brackets UU HPP + PTKP", h:"kalkulator.html#pph21"},
    {t:"Kalkulator PPh Final UMKM", d:"0,5% omzet · PP 23/2018", h:"kalkulator.html#umkm"},
    {t:"Kalkulator PPN", d:"Tarif 11% + catatan barang mewah", h:"kalkulator.html#ppn"},
    {t:"KBLI 79121", d:"Aktivitas Biro Perjalanan Wisata (KBLI 2025)", h:"kbli.html?q=79121"},
    {t:"KBLI 56101", d:"Restoran", h:"kbli.html?q=56101"},
    {t:"Konsultasi Gratis via WhatsApp", d:"+62 812-2234-5856", h:WA}
  ];
  var modal = document.getElementById("searchModal"),
      input = document.getElementById("searchInput"),
      list = document.getElementById("searchList");
  function render(q){
    q = (q || "").toLowerCase();
    var res = DATA.filter(function(x){ return (x.t + " " + x.d).toLowerCase().indexOf(q) > -1; }).slice(0, 9);
    list.innerHTML = res.length
      ? res.map(function(x){ return '<a class="m-item" href="' + x.h + '"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4-4"/></svg>' + x.t + "<span>" + x.d + "</span></a>"; }).join("")
      : '<div class="m-empty">Tidak ditemukan. Coba kata kunci lain — atau chat WhatsApp kami.</div>';
  }
  function openModal(){ modal.classList.add("open"); render(""); input.value = ""; setTimeout(function(){ input.focus(); }, 40); }
  function closeModal(){ modal.classList.remove("open"); }
  document.addEventListener("keydown", function(e){
    if ((e.ctrlKey || e.metaKey) && (e.key === "k" || e.key === "K")) { e.preventDefault(); modal.classList.contains("open") ? closeModal() : openModal(); }
    if (e.key === "Escape") closeModal();
  });
  input.addEventListener("input", function(){ render(input.value); });
  list.addEventListener("click", function(){ closeModal(); });
  modal.addEventListener("click", function(e){ if (e.target === modal) closeModal(); });
})();
