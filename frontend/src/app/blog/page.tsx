import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { fetchCMSData } from "@/lib/cms";
import Link from "next/link";
import { Metadata } from "next";

export const metadata: Metadata = {
  title: "Blog de Viagens | Role Carioca Viagens",
  description: "Dicas de viagens, roteiros, novidades e inspiracoes para o seu proximo destino.",
};

export default async function BlogPage() {
  let posts: any[] = [];
  let cmsData = null;
  
  try {
    cmsData = await fetchCMSData();
    posts = cmsData?.blog_posts || [];
  } catch (error) {
    console.error("Erro ao carregar blog:", error);
  }

  return (
    <>
      <PublicHeader logo={cmsData?.appearance?.logo} appName={cmsData?.appearance?.app_name} />
      <main className="public-with-fixed-header">
        <section className="relative min-h-[40vh] overflow-hidden bg-slate-900 flex items-center">
          <div className="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1920&q=85" alt="Blog" className="h-full w-full object-cover opacity-40" />
          </div>
          <div className="public-container relative min-w-0 py-20 text-white z-10">
            <p className="font-bold text-[#d4af37]">Conteúdo Exclusivo</p>
            <h1 className="public-hero-title mt-3 max-w-3xl text-4xl font-black md:text-6xl">Blog de Viagens</h1>
            <p className="mt-5 max-w-2xl text-lg leading-8 text-white/90">
              Dicas de turismo, novidades, checklists e roteiros perfeitos escritos pelos nossos especialistas.
            </p>
          </div>
        </section>
        
        <section className="public-band public-band-surface min-h-[400px]">
          <div className="public-container py-14">
            {posts.length > 0 ? (
              <div className="mobile-safe-grid grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                {posts.map((item: any) => (
                  <article key={item.id} className="flex flex-col group">
                    <Link href={`/blog/${item.data?.slug || item.id}`} className="block overflow-hidden rounded-lg">
                      <img 
                        src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=80" 
                        alt={item.title} 
                        className="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105" 
                        loading="lazy" 
                      />
                    </Link>
                    <div className="mt-4 flex flex-1 flex-col">
                      <div className="mb-2 flex items-center text-xs font-bold text-[#0f766e]">
                        <span>{item.data?.publicado_em ? new Date(item.data.publicado_em).toLocaleDateString('pt-BR') : 'Recente'}</span>
                      </div>
                      <Link href={`/blog/${item.data?.slug || item.id}`} className="block">
                        <h3 className="mb-2 text-xl font-black text-slate-900 transition-colors group-hover:text-[#0f766e] dark:text-white dark:group-hover:text-[#d4af37] leading-tight">
                          {item.title}
                        </h3>
                      </Link>
                      <p className="text-sm text-slate-600 dark:text-slate-400 line-clamp-3">
                        {item.data?.resumo || 'Leia mais sobre este assunto incrível em nosso blog de viagens.'}
                      </p>
                    </div>
                  </article>
                ))}
              </div>
            ) : (
               <div className="text-center py-20">
                 <h2 className="text-2xl font-bold text-slate-600">Nenhuma postagem publicada.</h2>
               </div>
            )}
          </div>
        </section>
      </main>
      <PublicFooter />
    </>
  );
}
