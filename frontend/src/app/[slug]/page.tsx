import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { QuoteForm } from "@/components/QuoteForm";
import { ContactForm } from "@/components/ContactForm";
import { pages as fallbackPages } from "@/lib/site-data";
import { fetchCMSPage, fetchCMSData, getBackendUrl } from "@/lib/cms";

type Props = {
  params: Promise<{ slug: string }>;
};

export async function generateStaticParams() {
  const data = await fetchCMSData();
  const dbSlugs = data?.pages?.map((p) => ({ slug: p.slug })) || [];
  const staticSlugs = fallbackPages.map((page) => ({ slug: page.slug }));
  
  // Criar array unico de slugs para evitar duplicidade
  const allSlugs = [...dbSlugs, ...staticSlugs];
  const uniqueSlugs = allSlugs.filter((v, i, a) => a.findIndex(t => t.slug === v.slug) === i);
  
  return uniqueSlugs;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  
  // Primeiro tenta buscar do banco de dados (CMS)
  const dbPage = await fetchCMSPage(slug);
  if (dbPage) {
    return {
      title: dbPage.title,
      description: dbPage.meta_description || "",
    };
  }

  // Fallback
  const page = fallbackPages.find((item) => item.slug === slug);
  if (!page) {
    return {};
  }

  return {
    title: page.title,
    description: page.description,
    openGraph: {
      title: page.title,
      description: page.description,
      images: [page.image],
    },
  };
}

export default async function PublicPage({ params }: Props) {
  const { slug } = await params;
  const backendUrl = getBackendUrl();

  // 1. Tenta carregar a página do banco de dados (CMS)
  const dbPage = await fetchCMSPage(slug);

  if (dbPage) {
    return (
      <>
        <PublicHeader />
        <main className="public-with-fixed-header">
          <section className="relative min-h-[40vh] overflow-hidden bg-slate-900 flex items-center">
            <div className="public-container relative min-w-0 py-20 text-white">
              <p className="font-bold text-[#d4af37]">Página Institucional</p>
              <h1 className="public-hero-title mt-3 max-w-3xl text-4xl font-black md:text-6xl">{dbPage.title}</h1>
              {dbPage.meta_description && (
                <p className="mt-5 max-w-2xl text-lg leading-8 text-white/82">{dbPage.meta_description}</p>
              )}
            </div>
          </section>
          
          <section className="public-band">
            <div className="public-container py-14">
              <article 
                className="prose prose-slate dark:prose-invert max-w-none text-slate-800 dark:text-slate-100 leading-relaxed"
                dangerouslySetInnerHTML={{ __html: dbPage.content || "" }}
              />
            </div>
          </section>
        </main>
        <PublicFooter />
      </>
    );
  }

  // 2. Se não encontrar no CMS, busca nos fallbacks locais estáticos
  const page = fallbackPages.find((item) => item.slug === slug);

  if (!page) {
    notFound();
  }

  return (
    <>
      <PublicHeader />
      <main className="public-with-fixed-header">
        <section className="relative min-h-[56vh] overflow-hidden">
          <img src={page.image} alt={page.title} className="absolute inset-0 h-full w-full object-cover" />
          <div className="absolute inset-0 bg-slate-950/60" />
          <div className="public-container relative min-w-0 py-20 text-white sm:py-24">
            <p className="font-bold text-[#d4af37]">{page.eyebrow}</p>
            <h1 className="public-hero-title mt-3 max-w-3xl text-4xl font-black md:text-6xl">{page.title}</h1>
            <p className="mt-5 max-w-2xl text-lg leading-8 text-white/82">{page.description}</p>
          </div>
        </section>
        {slug === "orcamento" ? (
          <section className="public-band">
            <div className="public-container public-section grid min-w-0 gap-8 py-14 lg:grid-cols-[.85fr_1.15fr]">
              <div className="min-w-0">
                <p className="font-bold text-[#0f766e]">Atendimento consultivo</p>
                <h2 className="mt-2 text-3xl font-black">Receba uma proposta personalizada</h2>
                <p className="mt-4 text-slate-600 dark:text-slate-300">
                  O formulario envia o pedido diretamente ao CRM do ERP e gera um protocolo de acompanhamento.
                </p>
              </div>
              <QuoteForm />
            </div>
          </section>
        ) : slug === "contato" ? (
          <section className="public-band">
            <div className="public-container public-section grid min-w-0 gap-8 py-14 lg:grid-cols-[.85fr_1.15fr]">
              <div className="min-w-0">
                <p className="font-bold text-[#0f766e]">Fale conosco</p>
                <h2 className="mt-2 text-3xl font-black">Entre em contato</h2>
                <p className="mt-4 text-slate-600 dark:text-slate-300">
                  Tem alguma dúvida ou precisa de um atendimento focado? Envie sua mensagem e retornaremos em breve.
                </p>
              </div>
              <ContactForm />
            </div>
          </section>
        ) : ["area-do-cliente", "login-cliente", "cadastro-cliente", "recuperar-senha"].includes(slug) ? (
          <section className="public-band">
            <div className="public-container public-section mobile-safe-grid grid gap-5 py-14 md:grid-cols-3">
              <a href={`${backendUrl}/cliente/login`} className="rounded-lg bg-white p-6 shadow-lg shadow-slate-200/70 dark:bg-slate-900 dark:shadow-none">
                <span className="text-sm font-bold text-[#0f766e]">Acesso</span>
                <h2 className="mt-3 text-xl font-black">Entrar na area do cliente</h2>
                <p className="mt-3 text-slate-600 dark:text-slate-300">Consulte reservas, orcamentos e comunicados.</p>
              </a>
              <a href={`${backendUrl}/cliente/cadastro`} className="rounded-lg bg-white p-6 shadow-lg shadow-slate-200/70 dark:bg-slate-900 dark:shadow-none">
                <span className="text-sm font-bold text-[#0f766e]">Cadastro</span>
                <h2 className="mt-3 text-xl font-black">Criar conta</h2>
                <p className="mt-3 text-slate-600 dark:text-slate-300">Cadastre seus dados para agilizar propostas.</p>
              </a>
              <a href={`${backendUrl}/cliente/recuperar-senha`} className="rounded-lg bg-white p-6 shadow-lg shadow-slate-200/70 dark:bg-slate-900 dark:shadow-none">
                <span className="text-sm font-bold text-[#0f766e]">Seguranca</span>
                <h2 className="mt-3 text-xl font-black">Recuperar senha</h2>
                <p className="mt-3 text-slate-600 dark:text-slate-300">Solicite um link temporario de redefinicao.</p>
              </a>
            </div>
          </section>
        ) : null}
        <section className="public-band public-band-surface">
          <div className="public-container public-section mobile-safe-grid grid gap-6 py-14 md:grid-cols-3">
            {page.items.map((item) => (
              <article key={item} className="rounded-lg bg-white p-6 shadow-lg shadow-slate-200/70 dark:bg-slate-900 dark:shadow-none">
                <span className="text-sm font-bold text-[#0f766e]">Role Carioca</span>
                <h2 className="mt-3 text-xl font-black">{item}</h2>
                <p className="mt-3 text-slate-600 dark:text-slate-300">
                  Atendimento consultivo, documentacao organizada, pagamentos rastreados e suporte antes, durante e depois da viagem.
                </p>
              </article>
            ))}
          </div>
        </section>
      </main>
      <PublicFooter />
    </>
  );
}
