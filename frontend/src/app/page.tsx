import type { CSSProperties } from "react";
import Link from "next/link";
import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { QuoteForm } from "@/components/QuoteForm";
import { fetchCMSData, getBackendUrl } from "@/lib/cms";
import { pages as fallbackPages } from "@/lib/site-data";

const schema = {
  "@context": "https://schema.org",
  "@type": "TravelAgency",
  name: "Role Carioca Viagens",
  areaServed: "Brasil",
  address: {
    "@type": "PostalAddress",
    addressLocality: "Rio de Janeiro",
    addressRegion: "RJ",
    addressCountry: "BR",
  },
  sameAs: ["https://www.instagram.com/rolecariocaviagens"],
};

export default async function Home() {
  const suggestions = ["Rio de Janeiro", "Buzios", "Arraial do Cabo", "Cruzeiro", "Resort", "Lua de mel"];

  let cmsData = null;
  try {
    cmsData = await fetchCMSData();
  } catch (error) {
    console.error("Erro ao carregar dados do CMS na Home:", error);
  }

  // Obter imagem de hero (se tiver banner ativo, usa a imagem do primeiro banner ativo)
  const activeBanners = cmsData?.banners || [];
  const backendUrl = getBackendUrl();
  
  const heroImage = activeBanners.length > 0
    ? `${backendUrl}/storage/${activeBanners[0].image_path}`
    : "https://images.unsplash.com/photo-1483729558449-99ef09a8c325?auto=format&fit=crop&w=1920&q=85";

  const appName = cmsData?.appearance?.app_name || "Role Carioca Viagens";

  // Obter pacotes em destaque reais cadastrados no ERP
  const dbPackages = cmsData?.packages || [];
  const dbExcursions = cmsData?.excursions || [];
  
  // Mescla excursões e pacotes ou mapeia para exibição na vitrine
  const itemsToShow = [...dbPackages, ...dbExcursions].slice(0, 3);
  
  const defaultFeatured = [
    { name: "Rio Essencial Luxo", price: "R$ 4.900,00", tag: "4 dias", image: "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=85" },
    { name: "Arraial do Cabo Premium", price: "R$ 349,90", tag: "bate-volta", image: "https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1400&q=85" },
    { name: "Cruzeiro Costa Brasileira", price: "R$ 3.200,00", tag: "cabine dupla", image: "https://images.unsplash.com/photo-1548574505-5e239809ee19?auto=format&fit=crop&w=1400&q=85" },
  ];

  const displayFeatured = itemsToShow.length > 0 
    ? itemsToShow.map(item => {
        // Encontra uma imagem de fallback se não houver
        const image = "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=85";
        const price = item.data.preco || item.data.valor || item.amount || "Sob consulta";
        const tag = item.module_slug === "excursoes" ? "Excursão" : "Pacote";
        const formattedPrice = typeof price === 'number' 
          ? price.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
          : price;
        return {
          name: item.title,
          price: formattedPrice,
          tag: tag,
          image: image
        };
      })
    : defaultFeatured;

  // Obter as páginas dinâmicas ou mesclar com as do fallback
  const menuPages = cmsData?.pages && cmsData.pages.length > 0 
    ? cmsData.pages 
    : fallbackPages.slice(0, 9);

  return (
    <>
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(schema) }} />
      <PublicHeader logo={cmsData?.appearance?.logo} appName={cmsData?.appearance?.app_name} />

      <main>
        <section className="hero-photo public-hero-offset min-h-[92svh] w-full overflow-hidden text-white" style={{ "--hero-image": `url(${heroImage})` } as CSSProperties}>
          <div className="public-container grid min-w-0 gap-8 py-10 sm:py-16 lg:grid-cols-[1.1fr_.9fr] lg:items-end">
            <div className="min-w-0 max-w-3xl">
              <p className="mb-4 inline-flex rounded-md border border-white/25 px-3 py-1 text-sm text-white/85">Agencia + operadora de turismo</p>
              <h1 className="public-hero-title text-4xl font-black leading-tight md:text-6xl">
                {activeBanners.length > 0 && activeBanners[0].title ? activeBanners[0].title : appName}
              </h1>
              <p className="mt-5 max-w-2xl text-lg leading-8 text-white/88">
                {activeBanners.length > 0 && activeBanners[0].subtitle 
                  ? activeBanners[0].subtitle 
                  : "Viagens premium com curadoria local, operacao auditavel, suporte pelo WhatsApp e experiencias sob medida no Brasil e no exterior."
                }
              </p>
              <div className="public-hero-actions mt-8 flex flex-wrap gap-3">
                {activeBanners.length > 0 && activeBanners[0].link_url ? (
                  <a href={activeBanners[0].link_url} className="inline-flex min-w-0 items-center justify-center rounded-md bg-[#d4af37] px-4 py-3 text-center font-bold text-slate-950 sm:px-5">
                    Saiba mais
                  </a>
                ) : (
                  <Link href="/orcamento" className="inline-flex min-w-0 items-center justify-center rounded-md bg-[#d4af37] px-4 py-3 text-center font-bold text-slate-950 sm:px-5">Solicitar orcamento</Link>
                )}
                <a href="https://wa.me/5521999990000" className="inline-flex min-w-0 items-center justify-center rounded-md border border-white/35 px-4 py-3 text-center font-bold text-white sm:px-5">WhatsApp</a>
              </div>
            </div>
            <div className="glass min-w-0 rounded-lg p-4 text-slate-950 dark:text-white">
              <label className="text-sm font-bold">Busca inteligente</label>
              <div className="public-search-row mt-2 flex min-w-0 flex-col gap-2 sm:flex-row">
                <input className="min-w-0 w-full flex-1 rounded-md border border-slate-200 px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" placeholder="Destino, data ou experiencia" />
                <button className="w-full rounded-md bg-[#0f766e] px-4 py-3 font-bold text-white sm:w-auto">Buscar</button>
              </div>
              <div className="mt-3 flex flex-wrap gap-2">
                {suggestions.map((item) => (
                  <Link key={item} href={`/destinos?busca=${encodeURIComponent(item)}`} className="min-w-0 rounded-md bg-white/80 px-3 py-2 text-center text-sm text-slate-800">
                    {item}
                  </Link>
                ))}
              </div>
            </div>
          </div>
        </section>

        <section className="public-band public-band-surface">
          <div className="public-container public-section py-14">
            <div className="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
              <div>
                <p className="font-bold text-[#0f766e]">Vitrine</p>
                <h2 className="text-3xl font-black">Pacotes e experiencias em destaque</h2>
              </div>
              <Link href="/pacotes" className="font-bold text-[#0f766e]">Ver pacotes</Link>
            </div>
            <div className="mobile-safe-grid grid gap-5 md:grid-cols-3">
              {displayFeatured.map((item) => (
                <article key={item.name} className="overflow-hidden rounded-lg bg-white shadow-xl shadow-slate-200/70 dark:bg-slate-900 dark:shadow-none">
                  <img src={item.image} alt={item.name} className="h-56 w-full object-cover" loading="lazy" />
                  <div className="p-5">
                    <span className="rounded-md bg-amber-100 px-3 py-1 text-sm font-bold text-amber-900">{item.tag}</span>
                    <h3 className="mt-4 text-xl font-black">{item.name}</h3>
                    <p className="mt-2 text-slate-600 dark:text-slate-300">A partir de {item.price}</p>
                  </div>
                </article>
              ))}
            </div>
          </div>
        </section>

        <section className="public-band public-band-dark text-white">
          <div className="public-container public-section py-14">
            <div className="mobile-safe-grid grid gap-5 md:grid-cols-3">
              {menuPages.map((page: any) => (
                <Link key={page.slug} href={`/${page.slug}`} className="rounded-lg border border-white/10 p-5 transition hover:border-[#d4af37]">
                  <p className="text-sm font-bold text-[#d4af37]">{page.eyebrow || "Página"}</p>
                  <h3 className="mt-2 text-xl font-black">{page.title}</h3>
                  <p className="mt-3 text-sm leading-6 text-white/72">{page.description || page.meta_description}</p>
                </Link>
              ))}
            </div>
          </div>
        </section>

        <section className="public-band">
          <div className="public-container public-section grid gap-8 py-14 lg:grid-cols-[.9fr_1.1fr]">
            <div className="min-w-0">
              <p className="font-bold text-[#0f766e]">Solicitacao de orcamento</p>
              <h2 className="mt-2 text-3xl font-black">Planeje sua proxima viagem com consultoria especializada</h2>
              <p className="mt-4 text-slate-600 dark:text-slate-300">
                Dados enviados podem ser capturados pelo backend para CRM, funil comercial, templates de e-mail e WhatsApp Evolution GO.
              </p>
            </div>
            <QuoteForm />
          </div>
        </section>
      </main>

      <PublicFooter />
    </>
  );
}
