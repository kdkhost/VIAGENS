import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { fetchCMSData, getBackendUrl } from "@/lib/cms";
import Link from "next/link";

type Props = {
  params: Promise<{ slug: string }>;
};

export async function generateStaticParams() {
  const data = await fetchCMSData();
  const dbSlugs = data?.packages?.map((p: any) => ({ slug: String(p.id) })) || [];
  return dbSlugs;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const data = await fetchCMSData();
  const item = data?.packages?.find((p: any) => String(p.id) === slug);
  if (!item) return {};
  return { title: `${item.title} | Pacotes | Role Carioca` };
}

export default async function PacoteDetailsPage({ params }: Props) {
  const { slug } = await params;
  const data = await fetchCMSData();
  const item = data?.packages?.find((p: any) => String(p.id) === slug);

  if (!item) {
    notFound();
  }

  // Define se é próprio ou de terceiros (para pacote vamos assumir próprio como padrão)
  const isProprio = !item.data?.operador || item.data?.operador === "Role Carioca";

  // Obter URL do backend para imagens
  const backendUrl = getBackendUrl();
  
  // Imagem principal do item ou fallback
  const itemImage = item.data?.imagem 
    ? `${backendUrl}/storage/${item.data.imagem}`
    : item.data?.imagens && item.data.imagens.length > 0
      ? `${backendUrl}/storage/${item.data.imagens[0]}`
      : "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1920&q=85";

  return (
    <>
      <PublicHeader />
      <main className="public-with-fixed-header bg-slate-50 dark:bg-slate-900 min-h-screen">
        <section className="relative min-h-[45vh] overflow-hidden bg-slate-900 flex items-center">
          <div className="absolute inset-0">
            <img src={itemImage} alt={item.title} className="h-full w-full object-cover opacity-50" />
          </div>
          <div className="public-container relative min-w-0 py-20 text-white z-10">
            <div className="mb-4">
              <span className="rounded-md bg-[#0f766e] px-3 py-1 text-xs font-bold text-white uppercase tracking-wider">
                Pacotes Turísticos
              </span>
            </div>
            <h1 className="public-hero-title mt-3 max-w-4xl text-4xl font-black md:text-5xl lg:text-6xl leading-tight">{item.title}</h1>
            <p className="mt-4 text-xl font-medium text-white/90">{item.data?.destino || ''}</p>
          </div>
        </section>
        
        <section className="public-band">
          <div className="public-container py-12 lg:py-16">
            <div className="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-8 items-start">
              <div className="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-8">
                <h2 className="text-2xl font-black text-slate-900 dark:text-white mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">Detalhes do Roteiro</h2>
                
                <article 
                  className="prose prose-slate dark:prose-invert max-w-none text-slate-700 dark:text-slate-300"
                  dangerouslySetInnerHTML={{ __html: item.data?.descricao || "<p>Detalhes sob consulta.</p>" }}
                />

                <div className="mt-8 grid grid-cols-2 gap-4">
                   <div className="bg-slate-50 dark:bg-slate-900 p-4 rounded-lg">
                      <p className="text-sm text-slate-500 font-bold mb-1">Data de Saída</p>
                      <p className="text-lg font-medium text-slate-900 dark:text-white">
                        {item.data?.data_saida ? new Date(item.data.data_saida).toLocaleDateString('pt-BR') : 'A definir'}
                      </p>
                   </div>
                   <div className="bg-slate-50 dark:bg-slate-900 p-4 rounded-lg">
                      <p className="text-sm text-slate-500 font-bold mb-1">Data de Retorno</p>
                      <p className="text-lg font-medium text-slate-900 dark:text-white">
                        {item.data?.data_retorno ? new Date(item.data.data_retorno).toLocaleDateString('pt-BR') : 'A definir'}
                      </p>
                   </div>
                </div>
              </div>

              <div className="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 sticky top-24">
                <p className="text-sm font-bold text-slate-500 mb-2 uppercase tracking-wide">Investimento por pessoa</p>
                <div className="text-4xl font-black text-[#0f766e] mb-6">
                  {item.data?.preco || (item.amount ? parseFloat(item.amount).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : 'Sob consulta')}
                </div>

                {isProprio ? (
                  <Link href={`/checkout?tipo=pacotes&id=${item.id}`} className="block w-full text-center rounded-lg bg-[#0f766e] px-6 py-4 text-lg font-black text-white hover:bg-[#0f766e]/90 transition-transform hover:-translate-y-1 shadow-md shadow-[#0f766e]/30">
                    Comprar Agora
                  </Link>
                ) : (
                  <Link href={`/orcamento?interesse=${encodeURIComponent(item.title)}`} className="block w-full text-center rounded-lg bg-slate-900 dark:bg-slate-100 px-6 py-4 text-lg font-black text-white dark:text-slate-900 hover:bg-slate-800 dark:hover:bg-white transition-transform hover:-translate-y-1 shadow-md">
                    Solicitar Orçamento
                  </Link>
                )}
                
                <div className="mt-6 text-sm text-slate-500 space-y-3">
                  <p className="flex items-center gap-2"><i className="bi bi-shield-check text-[#0f766e]"></i> Compra 100% segura e garantida.</p>
                  <p className="flex items-center gap-2"><i className="bi bi-credit-card text-[#0f766e]"></i> Parcelamento em até 10x s/ juros.</p>
                  <p className="flex items-center gap-2"><i className="bi bi-headset text-[#0f766e]"></i> Suporte via WhatsApp 24h.</p>
                </div>
              </div>
            </div>
          </div>
        </section>
      </main>
      <PublicFooter />
    </>
  );
}
