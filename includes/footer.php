<?php require_once __DIR__ . '/helpers.php'; ?>
</main>

<section class="final-cta">
  <div class="container cta-box">
    <h2>Konsultasikan Legalitas Usaha Anda Hari Ini</h2>
    <p>Tim konsultan senior Argolink siap memetakan kebutuhan izin Anda — gratis, tanpa komitmen. Balasan WhatsApp maksimal 15 menit pada jam kerja.</p>
    <div class="cta-actions">
      <a class="btn btn-gold" href="<?= e(wa_link('Halo Argolink, saya mau konsultasi gratis tentang perizinan usaha.')) ?>">Chat WhatsApp Sekarang</a>
      <a class="btn btn-outline" href="<?= e(BASE_URL_PATH) ?>/layanan">Lihat 1.000 Layanan</a>
    </div>
  </div>
</section>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-col footer-about">
      <div class="brand footer-brand">
        <img src="<?= e(BASE_URL_PATH) ?>/assets/img/logo-icon.png" alt="Logo Argolink" width="36" height="36" onerror="this.style.display='none'">
        <span class="brand-name">Argo<strong>link</strong></span>
      </div>
      <p><?= e(SITE_NAME) ?> adalah merek jasa konsultan perizinan, legalitas, pajak &amp; kepatuhan bisnis yang dikelola oleh <strong><?= e(LEGAL_ENTITY) ?></strong>.</p>
      <ul class="footer-legal">
        <li>NIB: <?= e(LEGAL_NIB) ?></li>
        <li>KBLI: <?= e(LEGAL_KBLI) ?></li>
        <li><?= e(LEGAL_ISSUED_BY) ?></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Layanan</h4>
      <ul>
        <li><a href="<?= e(BASE_URL_PATH) ?>/layanan/iata-golite">IATA GoLite</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/layanan/sertifikasi-ppiu">Sertifikasi PPIU</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/layanan/sertifikasi-pihk">Sertifikasi PIHK</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/virtual-office">Virtual Office</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/harga">Paket KepatuhanPRO</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/layanan">Semua Layanan</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Perusahaan</h4>
      <ul>
        <li><a href="<?= e(BASE_URL_PATH) ?>/tentang-kami">Tentang Kami</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/kontak">Kontak</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/faq">FAQ</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/garansi">Garansi Layanan</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/kebijakan-privasi">Kebijakan Privasi</a></li>
        <li><a href="<?= e(BASE_URL_PATH) ?>/syarat-ketentuan">Syarat &amp; Ketentuan</a></li>
      </ul>
    </div>
    <div class="footer-col footer-contact">
      <h4>Kontak</h4>
      <ul>
        <li>WhatsApp: <a href="<?= e(wa_link('Halo Argolink!')) ?>">+<?= e(WA_NUMBER) ?></a></li>
        <li>Telepon: <?= e(PHONE_DISPLAY) ?></li>
        <li>Email: <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
        <li><?= e(ADDRESS) ?></li>
        <li><?= e(HOURS) ?></li>
      </ul>
    </div>
  </div>
  <div class="container footer-bottom">
    <p>&copy; <?= current_year() ?> <?= e(LEGAL_ENTITY) ?> — <?= e(SITE_NAME) ?>. Support system oleh <?= e(SUPPORT_SYSTEM) ?>.</p>
    <p class="footer-note"><?= e(PRICE_POLICY) ?></p>
  </div>
</footer>

<a class="wa-float" href="<?= e(wa_link('Halo Argolink, saya mau tanya-tanya dulu.')) ?>" aria-label="Chat WhatsApp" target="_blank" rel="noopener">
  <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.94L2 22l5.2-1.5A9.9 9.9 0 1 0 12.04 2Zm5.8 14.06c-.25.7-1.45 1.33-2 1.38-.53.05-1.17.23-3.9-.9-3.14-1.31-5.1-4.6-5.25-4.8-.15-.2-1.2-1.68-1.2-3.2 0-1.52.8-2.27 1.08-2.58.28-.3.6-.38.8-.38.2 0 .43 0 .62.01.2.01.47-.08.73.55.27.65.92 2.24 1 2.4.08.17.13.36.02.57-.1.2-.15.33-.3.5-.15.18-.32.4-.46.54-.15.15-.31.31-.13.61.18.3.79 1.3 1.7 2.1 1.16 1.04 2.14 1.36 2.44 1.51.3.15.48.13.66-.08.18-.2.75-.87.95-1.17.2-.3.4-.25.67-.15.28.1 1.75.83 2.05.98.3.15.5.22.58.35.07.13.07.75-.18 1.45Z"/></svg>
</a>

<script src="<?= e(BASE_URL_PATH) ?>/assets/js/main.js" defer></script>
</body>
</html>
