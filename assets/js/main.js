// ARGOLINK — interaksi ringan (tanpa dependensi)
(function () {
  'use strict';

  // Navigasi mobile
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('siteNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Filter katalog: submit otomatis saat kategori/sumber diganti
  var autoForm = document.getElementById('catalogFilter');
  if (autoForm) {
    autoForm.querySelectorAll('select').forEach(function (sel) {
      sel.addEventListener('change', function () { autoForm.submit(); });
    });
  }

  // Highlight hasil pencarian sederhana (opsional)
  var qInput = document.querySelector('#catalogFilter input[name="q"]');
  if (qInput) qInput.focus();
})();
