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
  const dbSlugs = data?.cruises?.map((p: any) => ({ slug: String(p.id) })) || [];
  return dbSlugs;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const data = await fetchCMSData();
  const item = data?.cruises?.find((p: any) => String(p.id) === slug);
  if (!item) return {};
  return { title: `${item.title} | Cruzeiros | Role Carioca` };
}

export default async function CruzeirosDetailsPage({ params }: Props) {
  const { slug } = await params;
  const data = await fetchCMSData();
  const item = data?.cruises?.find((p: any) => String(p.id) === slug);

  if (!item) {
    notFound();
  }

  // Define se é próprio ou de terceiros (cruzeiros geralmente são de terceiros)
  const isProprio = item.data?.operador === "Role Carioca";

  // Obter URL do backend para imagens
  const backendUrl = getBackendUrl();
  
  // Imagem principal do item ou fallback
  const itemImage = item.data?.imagem 
    ? `${backendUrl}/storage/${item.data.imagem}`
    : item.data?.imagens && item.data.imagens.length > 0
      ? `${backendUrl}/storage/${item.data.imagens[0]}`
      : "https://images.unsplash.com/photo-1548574505-5e239809ee19?auto=format&fit=crop&w=1920&q=85";

  return (
    <>
      <PublicHeader />
      <main className="public-with-fixed-header bg-slate-50 dark:bg-slate-900 min-h-screen">
        <section className="relative min-h-[45vh] overflow-hidden bg-slate-900 flex items-center">
          <div className="absolute inset-0">
            <img src={itemImage} alt={item.title} className="h-full w-full object-cover opacity-60" />
          </div>
          <div className="public-container relative min-w-0 py-20 text-white z-10">
            <div className="mb-4">
              <span className="rounded-md bg-blue-600 px-3 py-1 text-xs font-bold text-white uppercase tracking-wider">
                Cruzeiro Marítimo
              </span>
            </div>
            <h1 className="public-hero-title mt-3 max-w-4xl text-4xl font-black md:text-5xl lg:text-6xl leading-tight">{item.title}</h1>
            <p className="mt-4 text-xl font-medium text-white/90">Companhia: {item.data?.companhia || 'Não especificada'}</p>
          </div>
        </section>
        
        <section className="public-band">
          <div className="public-container py-12 lg:py-16">
            <div className="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-8 items-start">
              <div className="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-8">
                <h2 className="text-2xl font-black text-slate-900 dark:text-white mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">Detalhes da Navegação</h2>
                
                <div className="prose prose-slate dark:prose-invert max-w-none text-slate-700 dark:text-slate-300 space-y-6">
                  <div>
                     <h3 className="text-lg font-bold">Rota</h3>
                     <p className="text-lg text-slate-600 dark:text-slate-400">{item.data?.rota || "Rota sob consulta."}</p>
                  </div>
                  <div>
                     <h3 className="text-lg font-bold">Data de Saída</h3>
                     <p>{item.data?.data_saida ? new Date(item.data.data_saida).toLocaleDateString('pt-BR') : 'A definir'}</p>
                  </div>
                  <div dangerouslySetInnerHTML={{ __html: item.data?.descricao || "" }} />
                </div>

                <div className="mt-8 bg-blue-50 dark:bg-blue-900/30 p-5 rounded-lg border border-blue-100 dark:border-blue-800">
                   <h4 className="font-bold text-blue-900 dark:text-blue-100 mb-2 flex items-center gap-2">
                     <i className="bi bi-info-circle-fill"></i> Atendimento Especializado
                   </h4>
                   <p className="text-sm text-blue-800 dark:text-blue-200">
                     Nossos agentes ajudarão você a escolher a melhor cabine (interna, externa ou varanda), além de orientar sobre pacotes de bebidas e seguro viagem marítimo.
                   </p>
                </div>
              </div>

              <div className="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 sticky top-24">
                <p className="text-sm font-bold text-slate-500 mb-2 uppercase tracking-wide">A partir de</p>
                <div className="text-4xl font-black text-[#0f766e] mb-6">
                  {item.data?.preco || (item.amount ? parseFloat(item.amount).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : 'Sob consulta')}
                </div>

                {isProprio ? (
                  <Link href={`/checkout?tipo=cruzeiros&id=${item.id}`} className="block w-full text-center rounded-lg bg-[#0f766e] px-6 py-4 text-lg font-black text-white hover:bg-[#0f766e]/90 transition-transform hover:-translate-y-1 shadow-md shadow-[#0f766e]/30">
                    Comprar Agora
                  </Link>
                ) : (
                  <Link href={`/orcamento?interesse=${encodeURIComponent('Cruzeiro: ' + item.title)}`} className="block w-full text-center rounded-lg bg-slate-900 dark:bg-slate-100 px-6 py-4 text-lg font-black text-white dark:text-slate-900 hover:bg-slate-800 dark:hover:bg-white transition-transform hover:-translate-y-1 shadow-md">
                    Falar com Especialista
                  </Link>
                )}
                
                <div className="mt-6 text-sm text-slate-500 space-y-3">
                  <p className="flex items-center gap-2"><i className="bi bi-chat-dots text-[#0f766e]"></i> Orçamento sem compromisso.</p>
                  <p className="flex items-center gap-2"><i className="bi bi-check-circle text-[#0f766e]"></i> Assessoria para vistos e documentos.</p>
                  <p className="flex items-center gap-2"><i className="bi bi-percent text-[#0f766e]"></i> Condições de parcelamento exclusivas.</p>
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
