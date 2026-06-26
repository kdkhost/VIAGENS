import { PublicFooter } from "@/components/PublicFooter";
import { PublicHeader } from "@/components/PublicHeader";
import { QuoteForm } from "@/components/QuoteForm";
import { fetchCMSData } from "@/lib/cms";
import { Metadata } from "next";

export const metadata: Metadata = {
  title: "Solicitar Orçamento | Role Carioca Viagens",
  description: "Solicite um orçamento personalizado para sua viagem dos sonhos.",
};

export default async function OrcamentoPage() {
  let cmsData = null;
  try {
    cmsData = await fetchCMSData();
  } catch (error) {
    console.error("Erro ao carregar dados do CMS:", error);
  }

  return (
    <>
      <PublicHeader logo={cmsData?.appearance?.logo} appName={cmsData?.appearance?.app_name} />
      <main className="public-with-fixed-header">
        <section className="relative min-h-[40vh] overflow-hidden bg-slate-900 flex items-center">
          <div className="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1920&q=85" alt="Orçamento" className="h-full w-full object-cover opacity-40" />
          </div>
          <div className="public-container relative min-w-0 py-20 text-white z-10">
            <p className="font-bold text-[#d4af37]">Consultoria Gratuita</p>
            <h1 className="public-hero-title mt-3 max-w-3xl text-4xl font-black md:text-6xl">Solicite seu Orçamento</h1>
            <p className="mt-5 max-w-2xl text-lg leading-8 text-white/90">
              Nossa equipe especializada irá preparar uma proposta personalizada para sua viagem. Preencha o formulário abaixo e entraremos em contato em até 24 horas.
            </p>
          </div>
        </section>
        
        <section className="public-band public-band-surface">
          <div className="public-container py-14">
            <div className="grid grid-cols-1 lg:grid-cols-[1fr_1fr] gap-8 items-start">
              <div>
                <h2 className="text-2xl font-black text-slate-900 dark:text-white mb-6">Por que solicitar um orçamento?</h2>
                
                <div className="space-y-6">
                  <div className="flex gap-4">
                    <div className="flex-shrink-0 w-12 h-12 rounded-full bg-[#0f766e] flex items-center justify-center">
                      <i className="bi bi-person-check text-white text-xl"></i>
                    </div>
                    <div>
                      <h3 className="font-bold text-slate-900 dark:text-white mb-1">Atendimento Personalizado</h3>
                      <p className="text-slate-600 dark:text-slate-400">Cada orçamento é elaborado por especialistas que conhecem cada destino.</p>
                    </div>
                  </div>
                  
                  <div className="flex gap-4">
                    <div className="flex-shrink-0 w-12 h-12 rounded-full bg-[#0f766e] flex items-center justify-center">
                      <i className="bi bi-currency-dollar text-white text-xl"></i>
                    </div>
                    <div>
                      <h3 className="font-bold text-slate-900 dark:text-white mb-1">Melhores Condições</h3>
                      <p className="text-slate-600 dark:text-slate-400">Temos acesso a tarifas exclusivas e condições especiais de parcelamento.</p>
                    </div>
                  </div>
                  
                  <div className="flex gap-4">
                    <div className="flex-shrink-0 w-12 h-12 rounded-full bg-[#0f766e] flex items-center justify-center">
                      <i className="bi bi-shield-check text-white text-xl"></i>
                    </div>
                    <div>
                      <h3 className="font-bold text-slate-900 dark:text-white mb-1">Segurança Total</h3>
                      <p className="text-slate-600 dark:text-slate-400">Todas as reservas são garantidas e você conta com suporte durante toda a viagem.</p>
                    </div>
                  </div>
                </div>

                <div className="mt-8 bg-blue-50 dark:bg-blue-900/30 p-6 rounded-lg border border-blue-100 dark:border-blue-800">
                  <h4 className="font-bold text-blue-900 dark:text-blue-100 mb-2 flex items-center gap-2">
                    <i className="bi bi-info-circle-fill"></i> Como funciona?
                  </h4>
                  <ol className="text-sm text-blue-800 dark:text-blue-200 space-y-2 list-decimal list-inside">
                    <li>Você preenche o formulário com suas preferências</li>
                    <li>Nossa equipe analisa e prepara uma proposta personalizada</li>
                    <li>Receba o orçamento por e-mail ou WhatsApp</li>
                    <li>Ajuste os detalhes e finalize sua reserva</li>
                  </ol>
                </div>
              </div>

              <div>
                <div className="bg-white dark:bg-slate-800 rounded-xl shadow-xl p-6 md:p-8">
                  <h3 className="text-xl font-black text-slate-900 dark:text-white mb-6">Formulário de Solicitação</h3>
                  <QuoteForm />
                  
                  <div className="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <p className="text-sm text-slate-500 text-center">
                      <i className="bi bi-clock"></i> Resposta em até 24 horas úteis
                    </p>
                  </div>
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
