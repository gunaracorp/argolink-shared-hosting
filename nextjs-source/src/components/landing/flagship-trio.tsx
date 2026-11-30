import Link from "next/link";
import { ArrowRight, Clock, Sparkles } from "lucide-react";
import { FLAGSHIP_TRIO, fmtJuta } from "@/lib/flagship";

// ============================================================
// ARGOLINK — TRIO PRODUK UNGGULAN (band beranda)
// IATA GoLite · Sertifikasi PPIU · Sertifikasi PIHK
// Data dari src/lib/flagship.ts — harga selalu sinkron dgn pricing.ts.
// ============================================================

export function FlagshipTrio() {
  return (
    <section
      id="produk-unggulan"
      className="border-y bg-gradient-to-b from-primary/5 via-transparent to-transparent"
      aria-labelledby="produk-unggulan-title"
    >
      <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-14">
        <div className="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
          <div>
            <span className="inline-flex items-center gap-1.5 rounded-full bg-gold/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-gold">
              <Sparkles className="h-3.5 w-3.5" aria-hidden />
              Produk Unggulan
            </span>
            <h2 id="produk-unggulan-title" className="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">
              Tiga Produk Paling Dicari —{" "}
              <span className="text-gradient-brand">Pesan Langsung</span>
            </h2>
          </div>
          <p className="max-w-md text-sm text-muted-foreground leading-relaxed">
            Harga jasa konsultan transparan; biaya resmi negara/lembaga terpisah.
            Semua bergaransi 100% uang kembali.
          </p>
        </div>

        <div className="mt-8 grid gap-4 md:grid-cols-3">
          {FLAGSHIP_TRIO.map((p) => (
            <Link
              key={p.slug}
              href={`/layanan/${p.slug}`}
              className="group relative flex flex-col rounded-2xl border bg-card p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md"
            >
              <span className="absolute -top-2.5 left-5 rounded-full bg-primary px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-primary-foreground shadow">
                Unggulan #{p.rank}
              </span>
              <span className="mt-2 inline-flex rounded-lg bg-primary/10 p-2.5 text-primary w-fit">
                <p.icon className="h-5 w-5" aria-hidden />
              </span>
              <h3 className="mt-3.5 text-[15px] font-bold leading-snug">{p.shortName}</h3>
              <p className="mt-1 text-xs text-muted-foreground leading-relaxed flex-1">
                {p.eyebrow.split(" — ").slice(1).join(" — ") || p.eyebrow}
              </p>
              <span className="mt-3 text-lg font-extrabold tracking-tight">
                {fmtJuta(p.priceFrom)}
              </span>
              <span className="mt-1 inline-flex items-center gap-1.5 text-xs text-muted-foreground">
                <Clock className="h-3.5 w-3.5" aria-hidden />
                {p.timeline}
              </span>
              <span className="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
                Lihat Detail
                <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden />
              </span>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}
