import type { Metadata } from "next";
import { FLAGSHIP_BY_SLUG } from "@/lib/flagship";
import { FlagshipProductPage } from "@/components/landing/flagship-product";

// ============================================================
// /layanan/sertifikasi-ppiu — PRODUK UNGGULAN #2
// Sertifikasi PPIU (izin umrah Kemenag). Data: src/lib/flagship.ts.
// ============================================================

const product = FLAGSHIP_BY_SLUG["sertifikasi-ppiu"];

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

export default function SertifikasiPpiuPage() {
  return <FlagshipProductPage product={product} />;
}
