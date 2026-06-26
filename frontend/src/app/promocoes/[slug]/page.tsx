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
  const dbSlugs = data?.promotions?.map((p: any) => ({ slug: String(p.id) })) || [];
  return dbSlugs;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const data = await fetchCMSData();
  const item = data?.promotions?.find((p: any) => String(p.id) === slug);
  if (!item) return {};
  return { title: `${item.title} | Promoções | Role Carioca` };
}

export default async function PromocaoDetailsPage({ params }: Props) {
  const { slug } = await params;
  const data = await fetchCMSData();
  const item = data?.promotions?.find((p: any) => String(p.id) === slug);

  if (!item) {
    notFound();
  }

  // Define se é próprio ou de terceiros (promoções podem ser de ambos)
  const isProprio = !item.data?.operador || item.data?.operador === "Role Carioca";

  // Obter URL do backend para imagens
  const backendUrl = getBackendUrl();
  
  // Imagem principal do item ou fallback
  const itemImage = item.data?.imagem 
    ? `${backendUrl}/storage/${item.data.imagem}`
    : item.data?.imagens && item.data.imagens.length > 0
      ? `${backendUrl}/storage/${item.data.imagens[0]}`
      : "https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1920&q=85";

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
              <span className="rounded-md bg-red-600 px-3 py-1 text-xs font-bold text-white uppercase tracking-wider">
                {item.data?.desconto || 'PROMOÇÃO ESPECIAL'}
              </span>
            </div>
            <h1 className="public-hero-title mt-3 max-w-4xl text-4xl font-black md:text-5xl lg:text-6xl leading-tight">{item.title}</h1>
            {item.data?.validade && (
              <p className="mt-4 text-xl font-medium text-white/90">
                Oferta válida até {new Date(item.data.validade).toLocaleDateString('pt-BR')}
              </p>
            )}
          </div>
        </section>
        
        <section className="public-band">
          <div className="public-container py-12 lg:py-16">
            <div className="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-8 items-start">
              <div className="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-8">
                <h2 className="text-2xl font-black text-slate-900 dark:text-white mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">Detalhes da Promoção</h2>
                
                <div className="prose prose-slate dark:prose-invert max-w-none text-slate-700 dark:text-slate-300 space-y-6">
                  <div>
                     <h3 className="text-lg font-bold">Descrição</h3>
                     <div dangerouslySetInnerHTML={{ __html: item.data?.descricao || "<p>Detalhes da promoção.</p>" }} />
                  </div>
                  {item.data?.condicoes && (
                    <div>
                       <h3 className="text-lg font-bold">Condições</h3>
                       <div dangerouslySetInnerHTML={{ __html: item.data.condicoes }} />
                    </div>
                  )}
                </div>

                {item.data?.preco_original && (
                  <div className="mt-8 bg-red-50 dark:bg-red-900/30 p-5 rounded-lg border border-red-100 dark:border-red-800">
                     <h4 className="font-bold text-red-900 dark:text-red-100 mb-2">Economia Garantida</h4>
                     <p className="text-sm text-red-800 dark:text-red-200">
                       De {item.data.preco_original} por {item.data.preco_promocional || (item.amount ? parseFloat(item.amount).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : 'Consulte')}
                     </p>
                    </div>
                )}
              </div>

              <div className="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 sticky top-24">
                <p className="text-sm font-bold text-slate-500 mb-2 uppercase tracking-wide">Preço Promocional</p>
                <div className="text-4xl font-black text-[#0f766e] mb-6">
                  {item.data?.preco_promocional || (item.amount ? parseFloat(item.amount).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : 'Consulte')}
                </div>

                {isProprio ? (
                  <Link href={`/checkout?tipo=promocoes&id=${item.id}`} className="block w-full text-center rounded-lg bg-[#0f766e] px-6 py-4 text-lg font-black text-white hover:bg-[#0f766e]/90 transition-transform hover:-translate-y-1 shadow-md shadow-[#0f766e]/30">
                    Aproveitar Oferta
                  </Link>
                ) : (
                  <Link href={`/orcamento?interesse=${encodeURIComponent('Promoção: ' + item.title)}`} className="block w-full text-center rounded-lg bg-slate-900 dark:bg-slate-100 px-6 py-4 text-lg font-black text-white dark:text-slate-900 hover:bg-slate-800 dark:hover:bg-white transition-transform hover:-translate-y-1 shadow-md">
                    Solicitar Orçamento
                  </Link>
                )}
                
                <div className="mt-6 text-sm text-slate-500 space-y-3">
                  <p className="flex items-center gap-2"><i className="bi bi-clock text-[#0f766e]"></i> Oferta por tempo limitado.</p>
                  <p className="flex items-center gap-2"><i className="bi bi-percent text-[#0f766e]"></i> Desconto exclusivo online.</p>
                  <p className="flex items-center gap-2"><i className="bi bi-shield-check text-[#0f766e]"></i> Garantia de melhor preço.</p>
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
