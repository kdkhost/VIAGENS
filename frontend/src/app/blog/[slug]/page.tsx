import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { fetchCMSData } from "@/lib/cms";

type Props = {
  params: Promise<{ slug: string }>;
};

export async function generateStaticParams() {
  const data = await fetchCMSData();
  const dbSlugs = data?.blog_posts?.map((p: any) => ({ slug: p.data?.slug || String(p.id) })) || [];
  return dbSlugs;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  
  const data = await fetchCMSData();
  const post = data?.blog_posts?.find((p: any) => p.data?.slug === slug || String(p.id) === slug);
  
  if (!post) {
    return {};
  }

  return {
    title: `${post.title} | Blog | Role Carioca`,
    description: post.data?.resumo || "Leia este artigo incrível no blog da Role Carioca.",
  };
}

export default async function BlogPostPage({ params }: Props) {
  const { slug } = await params;

  const data = await fetchCMSData();
  const post = data?.blog_posts?.find((p: any) => p.data?.slug === slug || String(p.id) === slug);

  if (!post) {
    notFound();
  }

  return (
    <>
      <PublicHeader />
      <main className="public-with-fixed-header">
        <section className="relative min-h-[50vh] overflow-hidden bg-slate-900 flex items-center">
          <div className="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1920&q=85" alt={post.title} className="h-full w-full object-cover opacity-30" />
          </div>
          <div className="public-container relative min-w-0 py-20 text-white z-10">
            <div className="mb-4">
              <span className="rounded-md bg-[#0f766e] px-3 py-1 text-xs font-bold text-white">
                {post.data?.publicado_em ? new Date(post.data.publicado_em).toLocaleDateString('pt-BR') : 'Publicação Recente'}
              </span>
            </div>
            <h1 className="public-hero-title mt-3 max-w-4xl text-4xl font-black md:text-5xl lg:text-6xl leading-tight">{post.title}</h1>
            {post.data?.resumo && (
              <p className="mt-5 max-w-2xl text-lg leading-8 text-white/90 font-medium">
                {post.data.resumo}
              </p>
            )}
          </div>
        </section>
        
        <section className="public-band bg-white dark:bg-slate-950">
          <div className="public-container py-16">
            <div className="mx-auto max-w-4xl">
              <article 
                className="prose prose-lg prose-slate dark:prose-invert max-w-none text-slate-800 dark:text-slate-200 leading-relaxed marker:text-[#0f766e] prose-a:text-[#0f766e] hover:prose-a:text-[#0f766e]/80"
                dangerouslySetInnerHTML={{ __html: post.data?.conteudo || "<p>Nenhum conteúdo publicado ainda.</p>" }}
              />
              
              <div className="mt-16 border-t border-slate-200 pt-8 dark:border-slate-800">
                <a href="/blog" className="inline-flex items-center text-sm font-bold text-[#0f766e] hover:underline">
                  <svg className="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                  Voltar para o Blog
                </a>
              </div>
            </div>
          </div>
        </section>
      </main>
      <PublicFooter />
    </>
  );
}
