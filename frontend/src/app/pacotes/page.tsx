import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { fetchCMSData, getBackendUrl } from "@/lib/cms";
import Link from "next/link";
import { Metadata } from "next";

export const metadata: Metadata = {
  title: "Pacotes de Viagens | Role Carioca Viagens",
  description: "Pacotes nacionais e internacionais com roteiros cuidadosamente planejados.",
};

export default async function PacotesPage() {
  let packages: any[] = [];
  let cmsData = null;
  
  try {
    cmsData = await fetchCMSData();
    packages = cmsData?.packages || [];
  } catch (error) {
    console.error("Erro ao carregar pacotes:", error);
  }

  const backendUrl = getBackendUrl();

  return (
    <>
      <PublicHeader logo={cmsData?.appearance?.logo} appName={cmsData?.appearance?.app_name} />
      <main className="public-with-fixed-header">
        <section className="relative min-h-[40vh] overflow-hidden bg-slate-900 flex items-center">
          <div className="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1920&q=85" alt="Pacotes de Viagem" className="h-full w-full object-cover opacity-40" />
          </div>
          <div className="public-container relative min-w-0 py-20 text-white z-10">
            <p className="font-bold text-[#d4af37]">Roteiros Selecionados</p>
            <h1 className="public-hero-title mt-3 max-w-3xl text-4xl font-black md:text-6xl">Pacotes de Viagem</h1>
            <p className="mt-5 max-w-2xl text-lg leading-8 text-white/90">
              Aproveite nossas ofertas de pacotes completos com hospedagem, transfer e passeios. O melhor do Brasil e do mundo.
            </p>
          </div>
        </section>
        
        <section className="public-band public-band-surface min-h-[400px]">
          <div className="public-container py-14">
            {packages.length > 0 ? (
              <div className="mobile-safe-grid grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                {packages.map((item: any) => {
                  const itemImage = item.data?.imagem 
                    ? `${backendUrl}/storage/${item.data.imagem}`
                    : item.data?.imagens && item.data.imagens.length > 0
                      ? `${backendUrl}/storage/${item.data.imagens[0]}`
                      : "https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=800&q=80";
                  
                  return (
                  <article key={item.id} className="flex flex-col overflow-hidden rounded-lg bg-white shadow-lg shadow-slate-200/60 transition-transform hover:-translate-y-1 dark:bg-slate-900 dark:shadow-none">
                    <img 
                      src={itemImage}
                      alt={item.title} 
                      className="h-48 w-full object-cover" 
                      loading="lazy" 
                    />
                    <div className="flex flex-1 flex-col p-6">
                      <div className="mb-3 flex items-center justify-between">
                        <span className="rounded-md bg-blue-100 px-3 py-1 text-xs font-bold text-blue-800">{item.data?.destino || 'Destino Incrível'}</span>
                      </div>
                      <h3 className="mb-2 text-xl font-black text-slate-900 dark:text-white leading-tight">{item.title}</h3>
                      <div className="mb-4 text-sm text-slate-600 dark:text-slate-400 line-clamp-3 flex-1" dangerouslySetInnerHTML={{ __html: item.data?.descricao || 'Pacote completo.' }}></div>
                      
                      <div className="mt-auto flex items-end justify-between border-t border-slate-100 pt-4 dark:border-slate-800">
                        <div>
                          <p className="text-xs text-slate-500">Valor</p>
                          <p className="text-lg font-black text-[#0f766e]">{item.data?.preco || (item.amount ? parseFloat(item.amount).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : 'Sob consulta')}</p>
                        </div>
                        <Link href={`/pacotes/${item.id}`} className="rounded bg-[#0f766e] px-4 py-2 text-sm font-bold text-white hover:bg-[#0f766e]/90 transition-colors">
                          Saber mais
                        </Link>
                      </div>
                    </div>
                  </article>
                  );
                })}
              </div>
            ) : (
               <div className="text-center py-20">
                 <h2 className="text-2xl font-bold text-slate-600">Nenhum pacote disponível no momento.</h2>
                 <p className="mt-2 text-slate-500">Entre em contato e montamos um pacote sob medida para você.</p>
               </div>
            )}
          </div>
        </section>
      </main>
      <PublicFooter />
    </>
  );
}
