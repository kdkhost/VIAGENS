import Link from "next/link";
import { nav } from "@/lib/site-data";

const footerLinks = [
  ["Sobre", "/sobre"],
  ["Parceiros", "/parceiros"],
  ["Promocoes", "/promocoes"],
  ["Blog", "/blog"],
  ["Contato", "/contato"],
];

export function PublicFooter() {
  const backendUrl = (process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8013").replace(/\/$/, "");
  const year = new Date().getFullYear();

  return (
    <footer className="public-footer public-band text-white">
      <div className="public-container py-12">
        <div className="footer-top grid gap-8 lg:grid-cols-[1.15fr_.85fr_.85fr_.95fr]">
          <div className="min-w-0">
            <Link href="/" className="inline-flex min-w-0 items-center gap-3 font-black" aria-label="Role Carioca Viagens">
              <span className="grid h-11 w-11 shrink-0 place-items-center rounded-md bg-[#d4af37] text-slate-950">RC</span>
              <span className="truncate text-lg">Role Carioca Viagens</span>
            </Link>
            <p className="mt-4 max-w-md text-sm leading-6 text-white/72">
              Agencia e operadora de turismo com curadoria premium, atendimento consultivo, suporte por WhatsApp e operacao acompanhada em cada etapa da viagem.
            </p>
            <div className="mt-5 flex flex-wrap gap-2">
              <Link href="/orcamento" className="rounded-md bg-[#d4af37] px-4 py-2 text-sm font-bold text-slate-950">
                Solicitar orcamento
              </Link>
              <a href="https://wa.me/5521999990000" className="rounded-md border border-white/20 px-4 py-2 text-sm font-bold text-white">
                WhatsApp
              </a>
            </div>
          </div>

          <div>
            <h2 className="text-sm font-black uppercase tracking-[.12em] text-[#d4af37]">Viagens</h2>
            <nav className="mt-4 grid gap-3 text-sm" aria-label="Rodape viagens">
              {nav.slice(0, 6).map(([label, href]) => (
                <Link key={href} href={href} className="text-white/72 transition hover:text-white">
                  {label}
                </Link>
              ))}
            </nav>
          </div>

          <div>
            <h2 className="text-sm font-black uppercase tracking-[.12em] text-[#d4af37]">Empresa</h2>
            <nav className="mt-4 grid gap-3 text-sm" aria-label="Rodape institucional">
              {footerLinks.map(([label, href]) => (
                <Link key={href} href={href} className="text-white/72 transition hover:text-white">
                  {label}
                </Link>
              ))}
            </nav>
          </div>

          <div>
            <h2 className="text-sm font-black uppercase tracking-[.12em] text-[#d4af37]">Atendimento</h2>
            <div className="mt-4 grid gap-3 text-sm text-white/72">
              <p>Rio de Janeiro, RJ</p>
              <a href="mailto:atendimento@rolecarioca.com.br" className="transition hover:text-white">atendimento@rolecarioca.com.br</a>
              <a href="tel:+5521999990000" className="transition hover:text-white">+55 (21) 99999-0000</a>
              <p>Segunda a sexta, 9h as 18h</p>
            </div>
            <div className="mt-5 grid gap-2">
              <a href={`${backendUrl}/cliente/login`} className="rounded-md border border-white/18 px-4 py-2 text-center text-sm font-bold text-white transition hover:border-[#d4af37]">
                Area do cliente
              </a>
              <a href={`${backendUrl}/cliente/cadastro`} className="rounded-md border border-white/18 px-4 py-2 text-center text-sm font-bold text-white transition hover:border-[#d4af37]">
                Cadastro cliente
              </a>
            </div>
          </div>
        </div>

        <div className="mt-10 border-t border-white/10 pt-6">
          <div className="flex flex-col gap-4 text-sm text-white/60 md:flex-row md:items-center md:justify-between">
            <p>© {year} Role Carioca Viagens. Todos os direitos reservados.</p>
            <div className="flex flex-wrap gap-x-5 gap-y-2">
              <Link href="/politica-de-privacidade" className="transition hover:text-white">Privacidade</Link>
              <Link href="/termos-de-uso" className="transition hover:text-white">Termos</Link>
              <a href="https://www.instagram.com/rolecariocaviagens" className="transition hover:text-white">Instagram</a>
              <a href="https://maps.google.com/?q=Rio%20de%20Janeiro%20RJ" className="transition hover:text-white">Google Maps</a>
            </div>
          </div>
        </div>
      </div>
    </footer>
  );
}
