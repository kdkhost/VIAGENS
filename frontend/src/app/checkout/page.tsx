import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { fetchCMSData } from "@/lib/cms";
import { Metadata } from "next";
import { redirect } from "next/navigation";

export const metadata: Metadata = {
  title: "Checkout | Role Carioca Viagens",
  description: "Finalize sua compra de forma segura.",
};

interface CheckoutPageProps {
  searchParams: Promise<{ tipo?: string; id?: string }>;
}

export default async function CheckoutPage({ searchParams }: CheckoutPageProps) {
  const { tipo, id } = await searchParams;

  if (!tipo || !id) {
    redirect('/pacotes');
  }

  let item: any = null;
  let itemName = '';
  let itemPrice = '';
  let cmsData = null;

  try {
    cmsData = await fetchCMSData();
    
    switch (tipo) {
      case 'pacotes':
        item = cmsData?.packages?.find((p: any) => String(p.id) === id);
        break;
      case 'excursoes':
        item = cmsData?.excursions?.find((p: any) => String(p.id) === id);
        break;
      case 'cruzeiros':
        item = cmsData?.cruises?.find((p: any) => String(p.id) === id);
        break;
      case 'hospedagens':
        item = cmsData?.accommodations?.find((p: any) => String(p.id) === id);
        break;
      case 'promocoes':
        item = cmsData?.promotions?.find((p: any) => String(p.id) === id);
        break;
    }

    if (!item) {
      redirect('/pacotes');
    }

    itemName = item.title;
    itemPrice = item.data?.preco || item.data?.valor || item.data?.diaria || item.data?.preco_promocional || (item.amount ? parseFloat(item.amount).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : 'Sob consulta');
  } catch (error) {
    console.error("Erro ao carregar item para checkout:", error);
    redirect('/pacotes');
  }

  return (
    <>
      <PublicHeader logo={cmsData?.appearance?.logo} appName={cmsData?.appearance?.app_name} />
      <main className="public-with-fixed-header bg-slate-50 dark:bg-slate-900 min-h-screen">
        <section className="relative min-h-[30vh] overflow-hidden bg-slate-900 flex items-center">
          <div className="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1920&q=85" alt="Checkout" className="h-full w-full object-cover opacity-40" />
          </div>
          <div className="public-container relative min-w-0 py-16 text-white z-10">
            <p className="font-bold text-[#d4af37]">Pagamento Seguro</p>
            <h1 className="public-hero-title mt-3 max-w-3xl text-4xl font-black md:text-5xl">Finalize sua Compra</h1>
          </div>
        </section>
        
        <section className="public-band">
          <div className="public-container py-12 lg:py-16">
            <div className="grid grid-cols-1 lg:grid-cols-[1fr_400px] gap-8 items-start">
              <div className="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-8">
                <h2 className="text-2xl font-black text-slate-900 dark:text-white mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">Resumo do Pedido</h2>
                
                <div className="space-y-4">
                  <div className="flex justify-between items-start py-3 border-b border-slate-100 dark:border-slate-700">
                    <div>
                      <p className="text-sm text-slate-500 font-bold uppercase">Produto</p>
                      <p className="text-lg font-medium text-slate-900 dark:text-white">{itemName}</p>
                    </div>
                    <p className="text-lg font-bold text-[#0f766e]">{itemPrice}</p>
                  </div>
                  
                  <div className="flex justify-between items-start py-3 border-b border-slate-100 dark:border-slate-700">
                    <div>
                      <p className="text-sm text-slate-500 font-bold uppercase">Tipo</p>
                      <p className="text-lg font-medium text-slate-900 dark:text-white capitalize">{tipo}</p>
                    </div>
                  </div>

                  <div className="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-lg border border-blue-100 dark:border-blue-800 mt-6">
                    <h4 className="font-bold text-blue-900 dark:text-blue-100 mb-2 flex items-center gap-2">
                      <i className="bi bi-shield-check"></i> Garantia de Segurança
                    </h4>
                    <p className="text-sm text-blue-800 dark:text-blue-200">
                      Seu pagamento é processado através do gateway de pagamento da Role Carioca Viagens com criptografia de ponta a ponta.
                    </p>
                  </div>
                </div>
              </div>

              <div className="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 sticky top-24">
                <h3 className="text-xl font-black text-slate-900 dark:text-white mb-6">Métodos de Pagamento</h3>
                
                <div className="space-y-3 mb-6">
                  <div className="flex items-center gap-3 p-3 border border-slate-200 dark:border-slate-700 rounded-lg">
                    <i className="bi bi-credit-card text-2xl text-[#0f766e]"></i>
                    <span className="font-medium text-slate-900 dark:text-white">Cartão de Crédito</span>
                  </div>
                  <div className="flex items-center gap-3 p-3 border border-slate-200 dark:border-slate-700 rounded-lg">
                    <i className="bi bi-bank text-2xl text-[#0f766e]"></i>
                    <span className="font-medium text-slate-900 dark:text-white">PIX</span>
                  </div>
                  <div className="flex items-center gap-3 p-3 border border-slate-200 dark:border-slate-700 rounded-lg">
                    <i className="bi bi-wallet2 text-2xl text-[#0f766e]"></i>
                    <span className="font-medium text-slate-900 dark:text-white">Boleto Bancário</span>
                  </div>
                </div>

                <form action="/api/v1/public/checkout" method="POST" className="space-y-4">
                  <input type="hidden" name="tipo" value={tipo} />
                  <input type="hidden" name="id" value={id} />
                  
                  <button type="submit" className="block w-full text-center rounded-lg bg-[#0f766e] px-6 py-4 text-lg font-black text-white hover:bg-[#0f766e]/90 transition-transform hover:-translate-y-1 shadow-md shadow-[#0f766e]/30">
                    Prosseguir para Pagamento
                  </button>
                </form>

                <div className="mt-6 text-sm text-slate-500 space-y-2">
                  <p className="flex items-center gap-2"><i className="bi bi-lock text-[#0f766e]"></i> Ambiente 100% seguro</p>
                  <p className="flex items-center gap-2"><i className="bi bi-arrow-repeat text-[#0f766e]"></i> Parcelamento disponível</p>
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
