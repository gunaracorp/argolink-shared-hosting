// ============================================================
// ARGOLINK — Generator sitemap STATIS untuk shared hosting
// ------------------------------------------------------------
// Menulis out/sitemap.xml (index) + out/sitemap/<id>.xml langsung
// dari src/lib/sitemap-sections (data identik dengan route handler
// /api/sitemap-index + /sitemap/[id], yang tidak bisa diekspor
// sebagai file bernama di mode output:export).
// v3.2.0: hanya URL yang artefak HTML-nya ada di out/ yang dicantumkan —
// konsisten dengan BUILD_SLUG_LIMIT (halaman di luar limit = 404 statis).
// Jalankan: npx tsx scripts/gen-sitemaps.mts  (setelah next build)
// ============================================================
import { mkdirSync, writeFileSync, existsSync } from "node:fs";
import path from "node:path";
import { buildSection, SITEMAP_SECTION_IDS, type SitemapEntry } from "../src/lib/sitemap-sections";
import { SITE_URL } from "../src/lib/site";

const OUT = path.join(process.cwd(), "out");
const xmlEscape = (s: string) =>
  s.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");

function artifactExists(e: SitemapEntry): boolean {
  const u = e.url.replace(/^https?:\/\/[^/]+/, "");
  if (u === "/" || u === "") return existsSync(path.join(OUT, "index.html"));
  return existsSync(path.join(OUT, `${u}.html`)) || existsSync(path.join(OUT, u, "index.html"));
}

const entryXml = (e: SitemapEntry) =>
  `  <url><loc>${xmlEscape(e.url)}</loc><lastmod>${e.lastModified.toISOString()}</lastmod><changefreq>${e.changeFrequency}</changefreq><priority>${e.priority.toFixed(1)}</priority></url>`;

mkdirSync(path.join(OUT, "sitemap"), { recursive: true });

let totalUrls = 0;
const writtenSections: string[] = [];
for (const id of SITEMAP_SECTION_IDS) {
  const entries = (await buildSection(id)).filter(artifactExists);
  if (entries.length === 0) continue;
  totalUrls += entries.length;
  writtenSections.push(id);
  const body =
    `<?xml version="1.0" encoding="UTF-8"?>\n` +
    `<!-- Seksi "${id}" — lastmod deterministik (stableLastmod); hanya URL ter-prerender -->\n` +
    `<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n` +
    entries.map(entryXml).join("\n") +
    `\n</urlset>\n`;
  writeFileSync(path.join(OUT, "sitemap", `${id}.xml`), body);
}

const index =
  `<?xml version="1.0" encoding="UTF-8"?>\n` +
  `<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n` +
  writtenSections.map(
    (id) => `  <sitemap><loc>${xmlEscape(`${SITE_URL}/sitemap/${id}.xml`)}</loc></sitemap>`
  ).join("\n") +
  `\n</sitemapindex>\n`;
writeFileSync(path.join(OUT, "sitemap.xml"), index);
console.log(`✓ sitemap.xml (index, ${writtenSections.length} seksi) + ${totalUrls} URL ter-prerender ditulis ke out/`);
