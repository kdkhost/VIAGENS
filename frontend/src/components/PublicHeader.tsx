import Link from "next/link";
import { nav } from "@/lib/site-data";

interface PublicHeaderProps {
  logo?: string | null;
  appName?: string;
}

export function PublicHeader({ logo, appName }: PublicHeaderProps) {
  const backendUrl = (process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8013").replace(/\/$/, "");

  return (
    <header className="public-site-header fixed inset-x-0 top-0 z-50 max-w-full overflow-hidden border-b border-white/15 bg-slate-950/88 text-white shadow-[0_10px_40px_rgba(2,6,23,.18)] backdrop-blur">
      <div className="public-container public-header-bar flex items-center justify-between gap-2 py-3 sm:gap-3">
        <Link href="/" className="public-brand flex min-w-0 items-center gap-2 font-bold sm:gap-3" aria-label={appName || "Role Carioca Viagens"}>
          {logo ? (
            <img src={logo} alt={appName || "Logo"} className="h-9 w-auto sm:h-10" />
          ) : (
            <span className="grid h-9 w-9 shrink-0 place-items-center rounded-md bg-[#d4af37] text-sm text-slate-950 sm:h-10 sm:w-10 sm:text-base">RC</span>
          )}
          <span className="public-brand-text min-w-0 truncate">{appName || "Role Carioca Viagens"}</span>
        </Link>

        <nav className="hidden items-center gap-5 text-sm lg:flex" aria-label="Menu principal">
          {nav.map(([label, href]) => (
            <Link key={href} href={href} className="text-white/82 transition hover:text-white">
              {label}
            </Link>
          ))}
        </nav>

        <Link href="/orcamento" className="public-quote-button shrink-0 rounded-md bg-[#0f766e] px-3 py-2 text-sm font-semibold text-white shadow-lg shadow-teal-950/30 sm:px-4">
          Orcamento
        </Link>
      </div>

      <details className="public-container public-mobile-menu pb-3 lg:hidden">
        <summary className="flex cursor-pointer items-center justify-between rounded-md border border-white/15 px-3 py-2 text-sm font-semibold text-white/90">
          Menu
          <span className="public-menu-lines" aria-hidden="true" />
        </summary>
        <nav className="public-mobile-panel mt-2 grid gap-2 text-sm" aria-label="Menu principal mobile">
          {nav.map(([label, href]) => (
            <Link key={href} href={href} className="min-w-0 rounded-md border border-white/15 px-3 py-2 text-center text-white/86">
              {label}
            </Link>
          ))}
          <a href={`${backendUrl}/cliente/login`} className="min-w-0 rounded-md border border-white/15 px-3 py-2 text-center text-white/86">
            Cliente
          </a>
        </nav>
      </details>
    </header>
  );
}
