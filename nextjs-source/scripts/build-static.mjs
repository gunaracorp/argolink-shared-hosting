#!/usr/bin/env node
// ============================================================
// ARGOLINK — BUILD STATIC EXPORT untuk SHARED HOSTING
// ------------------------------------------------------------
// Recreated for v3.2.0 (pipeline lama hilang saat rebrand v3.0.0).
// Alur:
//   1. Pindah-mansuh rute server-only (src/app/api, src/app/admin)
//      + patch build statis sementara (dynamic / dynamicParams).
//   2. `next build` dengan BUILD_STATIC=1 (output: export → folder out/).
//   3. RESTORE selalu dijalankan (finally) — repo tetap utuh.
//   4. Pasang glue shared hosting: .htaccess (pretty URL + rewrite API),
//      api/leads.php, api/subscribe.php, _data/ (deny-all), sitemap statis.
//   5. Verifikasi artefak kunci + ringkasan ukuran.
// Pakai: node scripts/build-static.mjs
// Env opsional: NEXT_PUBLIC_SITE_URL, DATABASE_URL, BUILD_SLUG_LIMIT.
// ============================================================
import { spawnSync } from "node:child_process";
import { copyFileSync, existsSync, mkdirSync, readFileSync, renameSync, readdirSync, rmSync, statSync, writeFileSync } from "node:fs";
import path from "node:path";

const ROOT = path.resolve(new URL("..", import.meta.url).pathname);
const EXCLUDED = path.join(ROOT, ".static-excluded");
const OUT = path.join(ROOT, "out");
const GLUE = path.join(ROOT, "scripts", "static-hosting");
const MOVE = ["src/app/api", "src/app/admin", "src/app/payment"];

// Patch literal: Next.js menolak export `dynamic` bersyarat
// (Unsupported node type "ConditionalExpression") — wajib literal.
const PATCHES = [
  {
    file: "src/app/blog/page.tsx",
    from: 'export const dynamic = "force-dynamic";',
    to: 'export const dynamic = "force-static";',
  },
];
// `dynamicParams = true` tidak kompatibel output:export — di-flip ke false
// saat build statis (halaman di luar generateStaticParams memang tak bisa
// dirender runtime di hosting statis → 404, sesuai semantik export).
const DP_FROM = "export const dynamicParams = true;";
const DP_TO = "export const dynamicParams = false;";

const moved = [];
const patched = [];
const dpFiles = [];
let envBackup = null; // { existed, content }

function writeTempEnv() {
  // src/prisma/db.ts memuat .env dengan override:true — file .env ADALAH
  // mekanisme resmi repo (lihat scripts/ensure-pg.sh). Tulis .env sementara
  // agar init Prisma lolos tanpa server PostgreSQL (koneksi tak pernah
  // terjadi saat build — semua akses DB dibungkus wrapper safe*).
  const envPath = path.join(ROOT, ".env");
  envBackup = { existed: existsSync(envPath), content: existsSync(envPath) ? readFileSync(envPath, "utf8") : null };
  if (!envBackup.existed) {
    writeFileSync(envPath, [
      "# Sementara — ditulis scripts/build-static.mjs, dihapus otomatis setelah build.",
      "DATABASE_URL=postgresql://build:build@127.0.0.1:5432/argolink",
      "NEXT_PUBLIC_SITE_URL=https://argolink.com",
      "",
    ].join("\n"));
  }
}

function restoreEnv() {
  if (!envBackup) return;
  const envPath = path.join(ROOT, ".env");
  if (envBackup.existed) writeFileSync(envPath, envBackup.content);
  else if (existsSync(envPath)) rmSync(envPath, { force: true });
  envBackup = null;
}

function restoreAll() {
  for (const rel of moved) {
    const target = path.join(ROOT, rel);
    const backup = path.join(EXCLUDED, path.basename(rel));
    if (existsSync(backup)) {
      if (existsSync(target)) rmSync(target, { recursive: true, force: true });
      renameSync(backup, target);
    }
  }
  moved.length = 0;
  for (const p of PATCHES) {
    const f = path.join(ROOT, p.file);
    const text = readFileSync(f, "utf8");
    if (text.includes(p.to)) writeFileSync(f, text.replace(p.to, p.from));
  }
  patched.length = 0;
  for (const rel of dpFiles) {
    const f = path.join(ROOT, rel);
    const text = readFileSync(f, "utf8");
    if (text.includes(DP_TO)) writeFileSync(f, text.split(DP_TO).join(DP_FROM));
  }
  dpFiles.length = 0;
}

console.log("▶ 1/5 Pemulihan-safety + pindahkan rute server-only...");
// PENTING: bila run sebelumnya crash & meninggalkan backup, PULIHKAN dulu —
// jangan pernah menghapus isi .static-excluded (berisi rute asli).
if (existsSync(EXCLUDED)) {
  for (const name of readdirSync(EXCLUDED)) {
    const target = path.join(ROOT, "src", "app", name);
    if (!existsSync(target)) renameSync(path.join(EXCLUDED, name), target);
    console.log(`   dipulihkan dari run sebelumnya: ${name}`);
  }
  rmSync(EXCLUDED, { recursive: true, force: true });
}

try {
  mkdirSync(EXCLUDED, { recursive: true });
  for (const rel of MOVE) {
    const src = path.join(ROOT, rel);
    if (existsSync(src)) {
      renameSync(src, path.join(EXCLUDED, path.basename(rel)));
      moved.push(rel);
    }
  }
  console.log(`   dipindah: ${moved.join(", ") || "(tidak ada)"}`);

  for (const p of PATCHES) {
    const f = path.join(ROOT, p.file);
    const text = readFileSync(f, "utf8");
    if (!text.includes(p.from)) throw new Error(`Patch target tidak ditemukan di ${p.file}`);
    writeFileSync(f, text.replace(p.from, p.to));
    patched.push(p.file);
  }
  console.log(`   patch: ${patched.join(", ")}`);

  const scan = (dir) => {
    for (const f of readdirSync(dir, { withFileTypes: true })) {
      const p = path.join(dir, f.name);
      if (f.isDirectory()) scan(p);
      else if (f.name.endsWith(".tsx") || f.name.endsWith(".ts")) {
        const text = readFileSync(p, "utf8");
        if (text.includes(DP_FROM)) {
          writeFileSync(p, text.split(DP_FROM).join(DP_TO));
          dpFiles.push(path.relative(ROOT, p));
        }
      }
    }
  };
  scan(path.join(ROOT, "src", "app"));
  console.log(`   dynamicParams=false pada ${dpFiles.length} file`);

  writeTempEnv();

  console.log("▶ 2/5 Menjalankan `next build --webpack` (BUILD_STATIC=1, output: export)...");
  const env = {
    ...process.env,
    BUILD_STATIC: "1",
    NODE_ENV: "production",
    NEXT_PUBLIC_SITE_URL: process.env.NEXT_PUBLIC_SITE_URL ?? "https://argolink.com",
    // Prisma 8 menolak init tanpa DATABASE_URL; koneksi nyata tak pernah
    // terjadi saat build (semua akses DB dibungkus wrapper `safe*`).
    DATABASE_URL: process.env.DATABASE_URL ?? "postgresql://build:build@127.0.0.1:5432/argolink",
    // Heap eksplisit: default ~2GB per worker terbukti OOM di host 4GB.
    NODE_OPTIONS: [process.env.NODE_OPTIONS, "--max-old-space-size=2816"].filter(Boolean).join(" "),
  };
  if (process.env.BUILD_SLUG_LIMIT) env.BUILD_SLUG_LIMIT = process.env.BUILD_SLUG_LIMIT;
  const res = spawnSync("npx", ["next", "build", "--webpack"], { cwd: ROOT, env, stdio: "inherit" });
  const status = res.status ?? (res.signal ? -1 : 1);
  if (status !== 0) throw new Error(`next build gagal (exit ${status}${res.signal ? `, signal ${res.signal}` : ""})`);
} catch (err) {
  console.error(`✖ ${err.message ?? err}`);
  process.exitCode = 1;
} finally {
  console.log("▶ 3/5 Memulihkan rute, patch & .env (selalu dijalankan)...");
  restoreAll();
  restoreEnv();
  if (existsSync(EXCLUDED)) rmSync(EXCLUDED, { recursive: true, force: true });
}

if (process.exitCode) process.exit(process.exitCode);

console.log("▶ 4/5 Memasang glue shared hosting (.htaccess, PHP API, sitemap statis)...");
copyFileSync(path.join(GLUE, ".htaccess"), path.join(OUT, ".htaccess"));
mkdirSync(path.join(OUT, "api"), { recursive: true });
copyFileSync(path.join(GLUE, "leads.php"), path.join(OUT, "api", "leads.php"));
copyFileSync(path.join(GLUE, "subscribe.php"), path.join(OUT, "api", "subscribe.php"));
mkdirSync(path.join(OUT, "_data"), { recursive: true });
copyFileSync(path.join(GLUE, "data-deny.htaccess"), path.join(OUT, "_data", ".htaccess"));
// Sitemap statis (index + 12 seksi) dari data sumber
const gen = spawnSync("npx", ["tsx", "scripts/gen-sitemaps.mts"], { cwd: ROOT, stdio: "inherit" });
if (gen.status !== 0) console.error("⚠ gen-sitemaps gagal — sitemap statis belum lengkap");

console.log("▶ 5/5 Verifikasi artefak kunci...");
const expect = [
  "index.html",
  "404.html",
  "layanan/iata-golite.html",
  "layanan/sertifikasi-ppiu.html",
  "layanan/sertifikasi-pihk.html",
  "feed.xml",
  "llms-full.txt",
  "sitemap.xml",
  "robots.txt",
  ".htaccess",
  "api/leads.php",
  "api/subscribe.php",
];
let missing = 0;
for (const rel of expect) {
  const okFile = existsSync(path.join(OUT, rel));
  if (!okFile) missing++;
  console.log(`   ${okFile ? "✓" : "✗ TIDAK ADA"} ${rel}`);
}
const sitemapDir = path.join(OUT, "sitemap");
const sitemapFiles = existsSync(sitemapDir) ? readdirSync(sitemapDir).filter((f) => f.endsWith(".xml")) : [];
console.log(`   sitemap/seksi: ${sitemapFiles.length} file XML`);

let total = 0;
let bytes = 0;
const walk = (dir) => {
  for (const f of readdirSync(dir, { withFileTypes: true })) {
    const p = path.join(dir, f.name);
    if (f.isDirectory()) walk(p);
    else {
      total++;
      bytes += statSync(p).size;
    }
  }
};
walk(OUT);
console.log(`\n📦 out/ — ${total} file, ${(bytes / 1024 / 1024).toFixed(1)} MB`);
if (missing > 0) {
  console.error(`⚠ ${missing} artefak kunci hilang — periksa daftar di atas.`);
  process.exitCode = 2;
} else {
  console.log("✅ Static export siap upload ke shared hosting.");
}
