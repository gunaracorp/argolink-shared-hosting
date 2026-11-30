import Link from "next/link";
import {
  ArrowLeft,
  ArrowRight,
  BadgeDollarSign,
  CheckCircle2,
  Clock,
  FileText,
  MessageCircle,
  Scale,
  ShieldCheck,
  X,
} from "lucide-react";
import { Badge } from "@/components/ui/badge";
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from "@/components/ui/accordion";
import { WHATSAPP_NUMBER } from "@/lib/landing-data";
import { fmtRupiah } from "@/lib/pricing";
import { SITE_URL } from "@/lib/site";
import { FLAGSHIP_TRIO, fmtJuta, type FlagshipProduct } from "@/lib/flagship";

// ============================================================
// ARGOLINK — RENDERER HALAMAN PRODUK UNGGULAN (FLAGSHIP)
// Satu komponen untuk IATA GoLite / PPIU / PIHK — data dari
// src/lib/flagship.ts (SSOT). Full SEO: JSON-LD Service + Offer +
// FAQPage + BreadcrumbList. CTA checkout memakai id paket resmi
// dari pricing.ts (harga tidak pernah dikirim dari client).
// ============================================================

function waLink(text: string) {
  return `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(text)}`;
}

function JsonLd({ product }: { product: FlagshipProduct }) {
  const serviceSchema = {
    "@context": "https://schema.org",
    "@type": "Service",
    "@id": `${SITE_URL}/layanan/${product.slug}#service`,
    name: product.name,
    description: product.metaDescription,
    serviceType: product.shortName,
    provider: {
      "@type": "LegalService",
      name: "Argolink — PT Arofah Global Sistem Link",
      url: SITE_URL,
      telephone: "+62-812-2234-5856",
      address: {
        "@type": "PostalAddress",
        streetAddress: "Andalusia Garden Cluster Granada No.11, Jl. Abdi Negara II, Mangkubumi",
        addressLocality: "Kota Tasikmalaya",
        addressRegion: "Jawa Barat",
        postalCode: "46181",
        addressCountry: "ID",
      },
    },
    areaServed: { "@type": "Country", name: "Indonesia" },
    offers: {
      "@type": "Offer",
      price: product.priceFrom,
      priceCurrency: "IDR",
      url: `${SITE_URL}/layanan/${product.slug}`,
      availability: "https://schema.org/InStock",
      description: `Jasa konsultan ${product.shortName} — biaya resmi negara/lembaga ditagih terpisah.`,
    },
  };

  const faqSchema = {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    mainEntity: product.faq.map((f) => ({
      "@type": "Question",
      name: f.q,
      acceptedAnswer: { "@type": "Answer", text: f.a },
    })),
  };

  const breadcrumbSchema = {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: [
      { "@type": "ListItem", position: 1, name: "Beranda", item: SITE_URL },
      { "@type": "ListItem", position: 2, name: "Layanan", item: `${SITE_URL}/layanan` },
      {
        "@type": "ListItem",
        position: 3,
        name: product.shortName,
        item: `${SITE_URL}/layanan/${product.slug}`,
      },
    ],
  };

  return (
    <>
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(serviceSchema) }} />
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(faqSchema) }} />
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(breadcrumbSchema) }} />
    </>
  );
}

export function FlagshipProductPage({ product }: { product: FlagshipProduct }) {
  const Icon = product.icon;
  const others = FLAGSHIP_TRIO.filter((p) => p.slug !== product.slug);

  return (
    <main className="min-h-screen bg-background">
      <JsonLd product={product} />

      {/* Header mini */}
      <div className="border-b bg-card/50">
        <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
          <Link href="/" className="flex items-center gap-2.5" aria-label="Kembali ke beranda">
            <img src="/logo-icon.png" alt="Logo Argolink" className="h-8 w-8" />
            <span className="font-bold text-[15px] tracking-tight">
              Argo<span className="text-primary">link</span>
            </span>
          </Link>
          <Link
            href="/layanan"
            className="flex items-center gap-1.5 text-sm font-medium text-muted-foreground hover:text-primary transition-colors"
          >
            <ArrowLeft className="h-4 w-4" aria-hidden />
            Semua Layanan
          </Link>
        </div>
      </div>

      {/* Hero */}
      <section className="border-b bg-gradient-to-b from-primary/5 to-transparent">
        <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-12 md:py-16">
          <nav aria-label="Breadcrumb" className="mb-6">
            <ol className="flex flex-wrap items-center gap-1.5 text-sm text-muted-foreground">
              <li>
                <Link href="/" className="hover:text-primary transition-colors">Beranda</Link>
              </li>
              <li aria-hidden>/</li>
              <li>
                <Link href="/layanan" className="hover:text-primary transition-colors">Layanan</Link>
              </li>
              <li aria-hidden>/</li>
              <li className="font-medium text-foreground" aria-current="page">{product.shortName}</li>
            </ol>
          </nav>

          <Badge variant="outline" className="rounded-full border-primary/30 bg-primary/5 text-primary font-semibold px-4 py-1">
            <Icon className="mr-1.5 h-3.5 w-3.5" aria-hidden />
            {product.eyebrow}
          </Badge>
          <h1 className="mt-4 text-3xl md:text-4xl lg:text-[2.75rem] font-extrabold tracking-tight text-balance leading-tight">
            {product.heroAccent}{" "}
            <span className="text-gradient-brand">{product.heroRest.split(" — ")[0]}</span>
            {product.heroRest.includes(" — ") ? ` — ${product.heroRest.split(" — ").slice(1).join(" — ")}` : ""}
          </h1>
          <p className="mt-4 text-base md:text-lg text-muted-foreground leading-relaxed max-w-3xl">
            {product.metaDescription.split(". ").slice(0, 2).join(". ")}.
          </p>

          <div className="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm">
            <span className="flex items-center gap-1.5">
              <BadgeDollarSign className="h-4 w-4 text-primary" aria-hidden />
              <span className="text-muted-foreground">Jasa mulai</span>
              <strong>{fmtJuta(product.priceFrom)}</strong>
            </span>
            <span className="flex items-center gap-1.5">
              <Clock className="h-4 w-4 text-primary" aria-hidden />
              <strong>{product.timeline}</strong>
            </span>
            <span className="flex items-center gap-1.5">
              <ShieldCheck className="h-4 w-4 text-primary" aria-hidden />
              <span className="text-muted-foreground">Garansi 100% uang kembali</span>
            </span>
          </div>

          <div className="mt-8 flex flex-wrap gap-3">
            <a
              href={`https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(
                `Halo Argolink, saya tertarik ${product.shortName} (mulai ${fmtJuta(product.priceFrom)}). Mohon info kelayakan & roadmap-nya.`
              )}`}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 rounded-xl bg-primary px-6 py-3.5 font-semibold text-primary-foreground shadow-lg transition-all hover:brightness-110 min-h-[44px]"
            >
              <MessageCircle className="h-5 w-5" aria-hidden />
              Konsultasi Kelayakan — Gratis
            </a>
            <a
              href={`/checkout?paket=${product.tiers[0].paketId}`}
              className="inline-flex items-center gap-2 rounded-xl border bg-card px-6 py-3.5 font-semibold text-foreground transition-all hover:border-primary hover:text-primary min-h-[44px]"
            >
              Pesan Langsung — Bayar Aman
              <ArrowRight className="h-4 w-4" aria-hidden />
            </a>
          </div>
        </div>
      </section>

      {/* Tentang */}
      <section className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-12" aria-labelledby="tentang">
        <h2 id="tentang" className="text-2xl font-bold tracking-tight">{product.about.heading}</h2>
        <div className="mt-5 space-y-4 text-[15px] leading-relaxed text-foreground/85">
          {product.about.paras.map((p, i) => (
            <p key={i}>{p}</p>
          ))}
        </div>
        <div className="mt-6 flex items-start gap-3 rounded-xl border border-emerald-600/30 bg-emerald-600/5 p-4 text-sm">
          <FileText className="h-4.5 w-4.5 shrink-0 mt-0.5 text-emerald-700" aria-hidden />
          <p className="leading-relaxed text-foreground/85">
            <strong>Dasar acuan:</strong> {product.legalBasis}
          </p>
        </div>
      </section>

      {/* Manfaat */}
      <section className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-6" aria-labelledby="manfaat">
        <h2 id="manfaat" className="text-2xl font-bold tracking-tight">Apa yang Anda Dapatkan</h2>
        <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          {product.benefits.map((b) => (
            <article key={b.title} className="rounded-2xl border bg-card p-5 shadow-sm transition-all hover:border-primary/30 hover:shadow-md">
              <div className="inline-flex rounded-lg bg-primary/10 p-2.5 text-primary">
                <b.icon className="h-5 w-5" aria-hidden />
              </div>
              <h3 className="mt-3.5 text-[15px] font-bold leading-snug">{b.title}</h3>
              <p className="mt-1.5 text-sm text-muted-foreground leading-relaxed">{b.desc}</p>
            </article>
          ))}
        </div>
      </section>

      {/* Harga & paket */}
      <section className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-12" aria-labelledby="harga">
        <h2 id="harga" className="text-2xl font-bold tracking-tight">Paket & Harga Transparan</h2>
        <p className="mt-2 text-sm text-muted-foreground max-w-3xl leading-relaxed">
          Harga di bawah adalah <strong>jasa konsultan Argolink</strong>. Biaya resmi{" "}
          {product.authority.startsWith("IATA") ? "IATA (registration & annual, USD)" : "negara/notaris/bank"}
          ditagih <strong>terpisah</strong> dan transparan — tidak pernah digabung, tidak ada biaya kejutan.
        </p>
        <div className="mt-6 grid gap-5 md:grid-cols-2">
          {product.tiers.map((tier) => (
            <article
              key={tier.paketId}
              className={`relative flex flex-col rounded-2xl border bg-card p-6 shadow-sm transition-all hover:shadow-md ${
                tier.popular ? "border-primary/50 ring-1 ring-primary/20" : ""
              }`}
            >
              {tier.popular && (
                <span className="absolute -top-3 left-6 rounded-full bg-primary px-3 py-1 text-[11px] font-bold text-primary-foreground shadow">
                  REKOMENDASI
                </span>
              )}
              <h3 className="text-lg font-bold leading-snug">{tier.name}</h3>
              <p className="mt-1.5 text-sm text-muted-foreground leading-relaxed">{tier.desc}</p>
              <div className="mt-4 flex items-end gap-2">
                <span className="text-3xl font-extrabold tracking-tight">{fmtRupiah(tier.price)}</span>
                {tier.strike && <span className="text-sm text-muted-foreground line-through">{fmtRupiah(tier.strike)}</span>}
              </div>
              <p className="mt-1 inline-flex items-center gap-1.5 text-xs font-semibold text-primary">
                <Clock className="h-3.5 w-3.5" aria-hidden />
                {tier.timeline}
              </p>
              <ul className="mt-4 space-y-2 flex-1">
                {tier.features.map((f) => (
                  <li key={f} className="flex items-start gap-2 text-sm text-foreground/85 leading-relaxed">
                    <CheckCircle2 className="h-4 w-4 shrink-0 mt-0.5 text-primary" aria-hidden />
                    {f}
                  </li>
                ))}
              </ul>
              {tier.isBundle ? (
                <a
                  href={`/checkout?paket=${tier.paketId}`}
                  className="mt-5 inline-flex items-center justify-center gap-2 rounded-xl border bg-background px-5 py-3 text-sm font-semibold transition-all hover:border-primary hover:text-primary min-h-[44px]"
                >
                  Lihat Paket {tier.paketId === "bpw" ? "BPW" : tier.paketId === "ppi-u" ? "GO UMRAH" : "GO HAJI PLUS"}
                  <ArrowRight className="h-4 w-4" aria-hidden />
                </a>
              ) : (
                <a
                  href={`/checkout?paket=${tier.paketId}`}
                  className="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-bold text-primary-foreground shadow-lg transition-all hover:brightness-110 min-h-[44px]"
                >
                  Pesan Sekarang — {fmtRupiah(tier.price)}
                </a>
              )}
            </article>
          ))}
        </div>
      </section>

      {/* Proses */}
      <section className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-6" aria-labelledby="proses">
        <h2 id="proses" className="text-2xl font-bold tracking-tight">Alur Proses — {product.timeline}</h2>
        <ol className="mt-6 space-y-0">
          {product.process.map((step, i) => (
            <li key={step.title} className="relative flex gap-4 pb-8 last:pb-0">
              {i < product.process.length - 1 && (
                <span aria-hidden className="absolute left-[19px] top-10 bottom-0 w-px bg-border" />
              )}
              <span className="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-sm font-bold text-primary ring-1 ring-primary/20">
                {i + 1}
              </span>
              <div className="pt-1.5">
                <h3 className="text-[15px] font-bold">{step.title}</h3>
                <p className="mt-1 text-sm text-muted-foreground leading-relaxed">{step.desc}</p>
              </div>
            </li>
          ))}
        </ol>
      </section>

      {/* Syarat */}
      <section className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-12" aria-labelledby="syarat">
        <h2 id="syarat" className="text-2xl font-bold tracking-tight">Syarat & Dokumen yang Disiapkan</h2>
        <div className="mt-6 grid gap-3 sm:grid-cols-2">
          {product.requirements.map((r) => (
            <div key={r} className="flex items-start gap-2.5 rounded-xl border bg-card px-4 py-3.5">
              <CheckCircle2 className="h-4.5 w-4.5 shrink-0 mt-0.5 text-primary" aria-hidden />
              <p className="text-sm text-foreground/85 leading-relaxed">{r}</p>
            </div>
          ))}
        </div>
        <p className="mt-4 text-sm text-muted-foreground leading-relaxed">
          Belum punya beberapa di atas? Tenang — itu pekerjaan kami. Konsultasi kelayakan gratis akan
          memetakan apa yang ada dan apa yang harus dibenahi.
        </p>
      </section>

      {/* Perbandingan */}
      <section className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-6" aria-labelledby="bandingkan">
        <h2 id="bandingkan" className="text-2xl font-bold tracking-tight">Argolink vs Jasa Umumnya</h2>
        <div className="mt-6 overflow-x-auto rounded-2xl border">
          <table className="w-full min-w-[640px] text-sm">
            <thead>
              <tr className="bg-muted/50 text-left">
                <th className="px-4 py-3 font-bold">Aspek</th>
                <th className="px-4 py-3 font-bold text-primary">Argolink</th>
                <th className="px-4 py-3 font-bold text-muted-foreground">Jasa Umumnya</th>
              </tr>
            </thead>
            <tbody className="divide-y">
              {product.compare.map((row) => (
                <tr key={row.aspek} className="align-top">
                  <td className="px-4 py-3.5 font-semibold">{row.aspek}</td>
                  <td className="px-4 py-3.5 text-foreground/85 leading-relaxed">
                    <span className="flex items-start gap-2">
                      <CheckCircle2 className="h-4 w-4 shrink-0 mt-0.5 text-primary" aria-hidden />
                      {row.argolink}
                    </span>
                  </td>
                  <td className="px-4 py-3.5 text-muted-foreground leading-relaxed">
                    <span className="flex items-start gap-2">
                      <X className="h-4 w-4 shrink-0 mt-0.5 text-destructive/70" aria-hidden />
                      {row.umum}
                    </span>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>

      {/* FAQ */}
      <section className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-12" aria-labelledby="faq">
        <h2 id="faq" className="text-xl font-bold mb-4">
          Pertanyaan Seputar {product.shortName}
        </h2>
        <Accordion type="single" collapsible className="w-full">
          {product.faq.map((f, i) => (
            <AccordionItem key={i} value={`faq-${i}`}>
              <AccordionTrigger className="text-left text-[15px] font-semibold hover:text-primary hover:no-underline">
                {f.q}
              </AccordionTrigger>
              <AccordionContent className="text-sm leading-relaxed text-muted-foreground">
                {f.a}
              </AccordionContent>
            </AccordionItem>
          ))}
        </Accordion>
      </section>

      {/* Trio cross-sell */}
      <section className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-6" aria-labelledby="trio">
        <h2 id="trio" className="text-xl font-bold tracking-tight">Lengkapi Jalannya — Trio Produk Unggulan Argolink</h2>
        <div className="mt-5 grid gap-4 md:grid-cols-2">
          {others.map((o) => (
            <Link
              key={o.slug}
              href={`/layanan/${o.slug}`}
              className="group flex items-start gap-4 rounded-2xl border bg-card p-5 transition-all hover:border-primary/40 hover:shadow-md"
            >
              <span className="inline-flex rounded-lg bg-primary/10 p-2.5 text-primary">
                <o.icon className="h-5 w-5" aria-hidden />
              </span>
              <span className="min-w-0 flex-1">
                <span className="flex items-center justify-between gap-2">
                  <span className="text-[15px] font-bold">{o.shortName}</span>
                  <ArrowRight className="h-4 w-4 text-muted-foreground transition-transform group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden />
                </span>
                <span className="mt-1 block text-xs text-muted-foreground">
                  {o.eyebrow.split(" — ").slice(1).join(" — ") || o.eyebrow}
                </span>
                <span className="mt-2 block text-xs font-semibold text-primary">
                  Mulai {fmtJuta(o.priceFrom)} · {o.timeline}
                </span>
              </span>
            </Link>
          ))}
        </div>
      </section>

      {/* CTA */}
      <section className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 pb-16">
        <div className="rounded-2xl bg-[oklch(0.23_0.03_78)] p-8 md:p-10 text-emerald-50 text-center">
          <h2 className="text-2xl font-bold">Siap Kirim {product.shortName} Anda ke Kami?</h2>
          <p className="mt-3 text-sm md:text-base text-emerald-100/85 max-w-2xl mx-auto leading-relaxed">
            Mulai dari audit kelayakan gratis — tanpa komitmen. Anda tahu posisi, biaya, dan
            timeline persisnya sebelum memutuskan apa pun.
          </p>
          <div className="mt-6 flex flex-wrap justify-center gap-3">
            <a
              href={waLink(`Halo Argolink, saya ingin audit kelayakan ${product.shortName}.`)}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 rounded-xl bg-[#25D366] px-6 py-3.5 font-semibold text-white shadow-lg transition-all hover:brightness-105 min-h-[44px]"
            >
              <MessageCircle className="h-5 w-5" aria-hidden />
              Chat WhatsApp — Balas Cepat
            </a>
            <a
              href="/konsultasi"
              className="inline-flex items-center gap-2 rounded-xl border border-emerald-100/30 px-6 py-3.5 font-semibold text-emerald-50 transition-all hover:bg-emerald-100/10 min-h-[44px]"
            >
              <Scale className="h-5 w-5" aria-hidden />
              Form Konsultasi Terstruktur
            </a>
          </div>
        </div>
      </section>
    </main>
  );
}
