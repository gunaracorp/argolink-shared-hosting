import type { Metadata } from "next";
import { FLAGSHIP_BY_SLUG } from "@/lib/flagship";
import { FlagshipProductPage } from "@/components/landing/flagship-product";
import { SITE_URL } from "@/lib/site";

// ============================================================
// /layanan/iata-golite — PRODUK UNGGULAN #1
// Registrasi IATA GoLite (akreditasi agen tiket internasional).
// Data & konten: src/lib/flagship.ts · harga checkout: pricing.ts.
// ============================================================

const product = FLAGSHIP_BY_SLUG["iata-golite"];

export const metadata: Metadata = {
  title: product.metaTitle,
  description: product.metaDescription,
  keywords: product.keywords,
  alternates: { canonical: `/layanan/${product.slug}` },
  openGraph: {
    title: product.metaTitle,
    description: product.metaDescription,
    url: `/layanan/${product.slug}`,
    type: "website",
    siteName: "Argolink",
    locale: "id_ID",
  },
  twitter: {
    card: "summary_large_image",
    title: product.metaTitle,
    description: product.metaDescription,
    images: ["/og-argolink.png"],
  },
  robots: { index: true, follow: true },
};

export default function IataGolitePage() {
  return <FlagshipProductPage product={product} />;
}
