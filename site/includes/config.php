<?php
/* ============================================================
   ARGOLINK — Konfigurasi Situs (shared hosting)
   ------------------------------------------------------------
   EDIT BAGIAN DATABASE di bawah ini sesuai data dari cPanel:
   - Buat database MySQL di cPanel → "MySQL® Databases"
   - Buat user + password, beri ALL PRIVILEGES
   - Isi DB_NAME, DB_USER, DB_PASS di bawah
   Import database/argolink.sql lewat phpMyAdmin (lihat
   PANDUAN-INSTALL.md). Kalau MySQL belum siap, situs tetap
   jalan memakai file JSON di folder data/ (mode fallback).
   ============================================================ */

/* ---------- DATABASE ---------- */
define('DB_HOST', 'localhost');
define('DB_NAME', 'argolink_db');      // ← ganti: nama database cPanel Anda
define('DB_USER', 'argolink_user');    // ← ganti: username database
define('DB_PASS', 'GANTI_PASSWORD');   // ← ganti: password database
define('DB_FALLBACK_JSON', true);      // true = pakai data/*.json bila MySQL gagal

/* ---------- IDENTITAS SITUS ---------- */
define('SITE_NAME', 'Argolink');
define('SITE_TAGLINE', 'Licensing, Certification & PPIU/PIHK Accreditation');
define('SITE_URL', 'https://argolink.web.id');       // ← ganti: domain Anda (tanpa slash di akhir). Dipakai utk canonical, sitemap & robots.txt
define('CONTACT_PHONE', '+62 812-2234-5856');
define('CONTACT_WA', '6281222345856');                // format internasional tanpa +
define('CONTACT_EMAIL', 'halo@argolink.com');
define('CONTACT_ADDR', 'PT Arofah Global Sistem Link — NIB 2503250053856 · KBLI 79121 & 79122');
define('CONTACT_JAM', 'Senin–Sabtu 08.00–20.00 WIB · Konsultan siaga 24/7 via WhatsApp');

/* ---------- SOCIAL ---------- */
define('SOC_IG', 'https://instagram.com/argolink');
define('SOC_TT', 'https://tiktok.com/@argolink');
define('SOC_LI', 'https://linkedin.com/company/argolink');
define('SOC_YT', 'https://youtube.com/@argolink');

/* ---------- LAINNYA ---------- */
define('ENV_DEBUG', false);           // true saat development (tampilkan error)
date_default_timezone_set('Asia/Jakarta');
if (ENV_DEBUG) { ini_set('display_errors', '1'); error_reporting(E_ALL); }
