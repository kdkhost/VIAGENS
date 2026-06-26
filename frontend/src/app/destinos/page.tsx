import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { fetchCMSData, getBackendUrl } from "@/lib/cms";
import Link from "next/link";
import { Metadata } from "next";

export const metadata: Metadata = {
  title: "Destinos | Role Carioca Viagens",
  description: "Explore os melhores destinos turísticos nacionais e internacionais.",
};

export default async function DestinosPage() {
  let destinations: any[] = [];
  let cmsData = null;
  
  try {
    cmsData = await fetchCMSData();
    destinations = cmsData?.destinations || [];
  } catch (error) {
    console.error("Erro ao carregar destinos:", error);
  }

  const backendUrl = getBackendUrl();

  return (
    <>
      <PublicHeader logo={cmsData?.appearance?.logo} appName={cmsData?.appearance?.app_name} />
      <main className="public-with-fixed-header">
        <section className="relative min-h-[40vh] overflow-hidden bg-slate-900 flex items-center">
          <div className="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1920&q=85" alt="Destinos" className="h-full w-full object-cover opacity-40" />
          </div>
          <div className="public-container relative min-w-0 py-20 text-white z-10">
            <p className="font-bold text-[#d4af37]">Explore o Mundo</p>
            <h1 className="public-hero-title mt-3 max-w-3xl text-4xl font-black md:text-6xl">Destinos Incríveis</h1>
            <p className="mt-5 max-w-2xl text-lg leading-8 text-white/90">
              Descubra lugares mágicos, culturas únicas e experiências inesquecíveis em cada canto do planeta.
            </p>
          </div>
        </section>
        
        <section className="public-band public-band-surface min-h-[400px]">
          <div className="public-container py-14">
            {destinations.length > 0 ? (
              <div className="mobile-safe-grid grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                {destinations.map((item: any) => {
                  const itemImage = item.data?.imagem 
                    ? `${backendUrl}/storage/${item.data.imagem}`
                    : item.data?.imagens && item.data.imagens.length > 0
                      ? `${backendUrl}/storage/${item.data.imagens[0]}`
                      : "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80";
                  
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
                        <span className="rounded-md bg-purple-100 px-3 py-1 text-xs font-bold text-purple-800">{item.data?.pais || 'Destino'}</span>
                        <span className="text-sm font-bold text-slate-500">{item.data?.regiao || ''}</span>
                      </div>
                      <h3 className="mb-2 text-xl font-black text-slate-900 dark:text-white leading-tight">{item.title}</h3>
                      <p className="mb-4 text-sm text-slate-600 dark:text-slate-400 line-clamp-3 flex-1">
                        {item.data?.descricao || 'Destino incrível para sua próxima viagem.'}
                      </p>
                      
                      <div className="mt-auto flex items-end justify-between border-t border-slate-100 pt-4 dark:border-slate-800">
                        <div>
                          <p className="text-xs text-slate-500">Melhor época</p>
                          <p className="text-sm font-bold text-[#0f766e]">{item.data?.melhor_epoca || 'Consulte'}</p>
                        </div>
                        <Link href={`/destinos/${item.id}`} className="rounded bg-[#0f766e] px-4 py-2 text-sm font-bold text-white hover:bg-[#0f766e]/90 transition-colors">
                          Ver detalhes
                        </Link>
                      </div>
                    </div>
                  </article>
                  );
                })}
              </div>
            ) : (
               <div className="text-center py-20">
                 <h2 className="text-2xl font-bold text-slate-600">Nenhum destino disponível no momento.</h2>
                 <p className="mt-2 text-slate-500">Entre em contato para conhecer nossos destinos exclusivos.</p>
               </div>
            )}
          </div>
        </section>
      </main>
      <PublicFooter />
    </>
  );
}
