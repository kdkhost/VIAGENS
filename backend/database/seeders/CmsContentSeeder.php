<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\ErpModule;
use App\Models\ErpRecord;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class CmsContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSeoSettings();
        $this->seedPages();
        $this->seedPackages();
        $this->seedExcursions();
        $this->seedCruises();
        $this->seedAccommodations();
        $this->seedBlogPosts();
    }

    private function seedSeoSettings(): void
    {
        $seoSettings = [
            ['seo', 'global_title', 'Role Carioca Viagens | Agência e Operadora de Turismo Premium'],
            ['seo', 'global_description', 'Agência e operadora de turismo no Rio de Janeiro. Pacotes, excursões, cruzeiros, hospedagens e experiências sob medida com atendimento consultivo.'],
            ['seo', 'global_keywords', 'viagens, turismo, pacotes, excursões, cruzeiros, hospedagens, Rio de Janeiro, agência de viagens, operadora de turismo'],
        ];

        foreach ($seoSettings as [$group, $key, $value]) {
            Setting::updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value' => ['value' => $value], 'type' => 'string', 'is_public' => true],
            );
        }
    }

    private function seedPages(): void
    {
        $pages = [
            [
                'title' => 'Sobre a Role Carioca Viagens',
                'slug' => 'sobre',
                'meta_description' => 'Conheça a Role Carioca Viagens: agência e operadora de turismo no Rio de Janeiro com atendimento consultivo e experiências premium.',
                'content' => '<h2>Quem Somos</h2>
<p>A <strong>Role Carioca Viagens</strong> é uma agência e operadora de turismo sediada no Rio de Janeiro, fundada com a missão de oferecer experiências de viagem memoráveis com atendimento consultivo, operação própria e curadoria local.</p>

<h3>Nossa Missão</h3>
<p>Transformar sonhos de viagem em experiências inesquecíveis, combinando atendimento personalizado, segurança operacional e os melhores destinos do Brasil e do mundo.</p>

<h3>O que nos diferencia</h3>
<ul>
    <li><strong>Atendimento consultivo:</strong> Cada viagem é planejada sob medida para o perfil e as necessidades de cada cliente.</li>
    <li><strong>Operação própria:</strong> Controlamos a logística de ponta a ponta, garantindo qualidade e segurança em todos os detalhes.</li>
    <li><strong>Curadoria local:</strong> Nossa equipe conhece os destinos pessoalmente e seleciona os melhores fornecedores.</li>
    <li><strong>Tecnologia integrada:</strong> Sistema ERP próprio com portal do cliente, pagamentos online e comunicação automatizada.</li>
    <li><strong>Suporte 24h:</strong> Atendimento por WhatsApp antes, durante e depois da viagem.</li>
</ul>

<h3>Nossos Valores</h3>
<p>Transparência, excelência no atendimento, compromisso com a segurança e respeito ao meio ambiente guiam todas as nossas decisões.</p>

<h3>Certificações e Parcerias</h3>
<p>Somos cadastrados no Ministério do Turismo (Cadastur), afiliados à ABAV-RJ e mantemos parcerias com as melhores operadoras, companhias aéreas, redes hoteleiras e seguradoras do mercado.</p>',
            ],
            [
                'title' => 'Destinos Selecionados',
                'slug' => 'destinos',
                'meta_description' => 'Explore os melhores destinos do Brasil e do mundo com a curadoria premium da Role Carioca Viagens.',
                'content' => '<h2>Nossos Destinos</h2>
<p>A Role Carioca Viagens oferece roteiros cuidadosamente selecionados nos mais belos destinos nacionais e internacionais.</p>

<h3>🏖️ Rio de Janeiro e Região</h3>
<p>City tours exclusivos pelo Rio, passeios pela Costa Verde, trilhas em Petrópolis e experiências gastronômicas únicas. O Rio é nosso quintal e conhecemos cada cantinho.</p>

<h3>🌊 Búzios</h3>
<p>O charme europeu em solo carioca. Praias cristalinas, gastronomia refinada e vida noturna vibrante. Oferecemos desde bate-voltas até pacotes românticos de uma semana.</p>

<h3>🏝️ Arraial do Cabo</h3>
<p>O Caribe brasileiro. Águas transparentes, mergulho e passeios de barco inesquecíveis. Nossas excursões incluem guia especializado e estrutura completa.</p>

<h3>☀️ Nordeste</h3>
<p>De Porto de Galinhas a Jericoacoara, de Fernando de Noronha a Lençóis Maranhenses. Roteiros personalizados com as melhores hospedagens e experiências locais.</p>

<h3>🏔️ Serra Gaúcha</h3>
<p>Gramado, Canela e vinícolas da região. Perfeito para casais e famílias que buscam charme, gastronomia e contato com a natureza.</p>

<h3>🌍 Destinos Internacionais</h3>
<p>Portugal, Itália, Argentina, Chile, Caribe e muito mais. Montamos roteiros sob medida para destinos internacionais com toda a documentação e suporte necessários.</p>',
            ],
            [
                'title' => 'Promoções',
                'slug' => 'promocoes',
                'meta_description' => 'Aproveite as melhores promoções de viagens, pacotes e excursões da Role Carioca Viagens.',
                'content' => '<h2>Promoções Ativas</h2>
<p>Confira nossas ofertas especiais com condições exclusivas para você viajar mais e gastar menos.</p>

<h3>🔥 Rio Essencial Luxo - 15% OFF</h3>
<p>Pacote completo de 4 dias no Rio de Janeiro com hospedagem 5 estrelas, city tour privativo, transfer e experiência gastronômica. De <s>R$ 5.760,00</s> por <strong>R$ 4.900,00</strong> por pessoa.</p>

<h3>🔥 Búzios Romântico - Saída Garantida</h3>
<p>3 noites em pousada boutique com café da manhã, passeio de barco e jantar especial. A partir de <strong>R$ 2.400,00</strong> por casal.</p>

<h3>🔥 Arraial Premium - Bate-volta</h3>
<p>Excursão com transporte executivo, passeio de barco com mergulho, almoço incluso e guia credenciado. Apenas <strong>R$ 349,90</strong> por pessoa.</p>

<h3>🔥 Cruzeiro Costa Brasileira - Parcele em 10x</h3>
<p>7 noites no Costa Serena saindo do Rio. Cabine dupla com varanda a partir de <strong>R$ 3.200,00</strong> por pessoa em até 10x sem juros no cartão.</p>

<h3>Condições</h3>
<ul>
    <li>Promoções sujeitas à disponibilidade</li>
    <li>Valores por pessoa em acomodação dupla</li>
    <li>Pagamento via PIX, cartão ou boleto</li>
    <li>Consulte condições especiais para grupos</li>
</ul>',
            ],
            [
                'title' => 'Parceiros',
                'slug' => 'parceiros',
                'meta_description' => 'Conheça a rede de parceiros homologados da Role Carioca Viagens: operadoras, hotéis, transportadoras e guias credenciados.',
                'content' => '<h2>Nossa Rede de Parceiros</h2>
<p>Trabalhamos com fornecedores rigorosamente selecionados para garantir qualidade, segurança e a melhor experiência para nossos clientes.</p>

<h3>🏨 Redes Hoteleiras</h3>
<p>Parcerias com as melhores redes hoteleiras do Brasil: Accor, Atlantica, Nacional Inn, além de pousadas boutique selecionadas por nossa equipe.</p>

<h3>✈️ Companhias Aéreas</h3>
<p>Acordos com LATAM, GOL, Azul e companhias internacionais para garantir as melhores tarifas e condições de embarque.</p>

<h3>🚢 Companhias de Cruzeiros</h3>
<p>Costa Cruzeiros, MSC, Royal Caribbean e Norwegian. Oferecemos cabines com as melhores condições de pagamento do mercado.</p>

<h3>🚌 Transportadoras</h3>
<p>Frota própria e parceiros homologados com veículos executivos, micro-ônibus e ônibus de turismo para excursões e transfers.</p>

<h3>🛡️ Seguradoras</h3>
<p>Seguros viagem com as melhores coberturas da Assist Card, GTA e Travel Ace. Proteção obrigatória em todos os nossos pacotes.</p>

<h3>🎫 Guias e Receptivos</h3>
<p>Equipe de guias credenciados no Cadastur, com formação em turismo e conhecimento local comprovado.</p>',
            ],
            [
                'title' => 'Política de Privacidade',
                'slug' => 'politica-de-privacidade',
                'meta_description' => 'Política de privacidade da Role Carioca Viagens. Tratamento de dados pessoais conforme a LGPD.',
                'content' => '<h2>Política de Privacidade</h2>
<p><em>Última atualização: Janeiro de 2026</em></p>

<h3>1. Dados Coletados</h3>
<p>Coletamos dados pessoais necessários para a prestação de nossos serviços de turismo: nome completo, CPF/CNPJ, e-mail, telefone, WhatsApp, endereço, dados de passaporte e preferências de viagem.</p>

<h3>2. Finalidade do Tratamento</h3>
<ul>
    <li>Elaboração e gestão de propostas comerciais</li>
    <li>Emissão de reservas, vouchers e documentos de viagem</li>
    <li>Processamento de pagamentos</li>
    <li>Comunicação sobre o andamento de serviços contratados</li>
    <li>Envio de promoções e ofertas (mediante consentimento)</li>
</ul>

<h3>3. Compartilhamento de Dados</h3>
<p>Seus dados poderão ser compartilhados com operadoras, companhias aéreas, hotéis, seguradoras e demais fornecedores estritamente necessários para a execução dos serviços contratados.</p>

<h3>4. Segurança</h3>
<p>Utilizamos criptografia, controle de acesso e práticas de segurança da informação para proteger seus dados. Nosso sistema ERP possui camada de WAF (Web Application Firewall) e auditoria de acessos.</p>

<h3>5. Direitos do Titular</h3>
<p>Você pode solicitar acesso, correção, exclusão ou portabilidade dos seus dados a qualquer momento entrando em contato pelo e-mail <strong>privacidade@rolecariocaviagens.com.br</strong> ou pelo WhatsApp.</p>

<h3>6. Cookies</h3>
<p>Utilizamos cookies essenciais para o funcionamento do site e cookies analíticos para melhorar sua experiência de navegação.</p>',
            ],
            [
                'title' => 'Termos de Uso',
                'slug' => 'termos-de-uso',
                'meta_description' => 'Termos de uso do site e dos serviços da Role Carioca Viagens.',
                'content' => '<h2>Termos de Uso</h2>
<p><em>Última atualização: Janeiro de 2026</em></p>

<h3>1. Aceitação</h3>
<p>Ao utilizar o site e os serviços da Role Carioca Viagens, você concorda com estes termos de uso.</p>

<h3>2. Solicitações de Orçamento</h3>
<p>Os orçamentos enviados pelo site têm validade de 48 horas e estão sujeitos à disponibilidade. Valores podem sofrer alterações sem aviso prévio até a confirmação da reserva.</p>

<h3>3. Reservas e Pagamentos</h3>
<p>A reserva é confirmada após o pagamento da entrada ou sinal conforme proposta comercial. Aceitamos PIX, cartão de crédito (até 10x), boleto bancário e transferência.</p>

<h3>4. Cancelamento e Reembolso</h3>
<p>Cancelamentos devem ser solicitados por escrito. As políticas de reembolso seguem as regras do fornecedor contratado e a legislação vigente (Código de Defesa do Consumidor).</p>

<h3>5. Responsabilidade</h3>
<p>A Role Carioca Viagens atua como intermediária entre o cliente e os fornecedores. Em caso de alterações por parte de companhias aéreas, hotéis ou operadores, nos comprometemos a buscar as melhores alternativas.</p>

<h3>6. Propriedade Intelectual</h3>
<p>Todo o conteúdo do site, incluindo textos, imagens, logotipos e design, é de propriedade da Role Carioca Viagens e protegido pela legislação de direitos autorais.</p>',
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                $pageData + ['is_published' => true],
            );
        }
    }

    private function seedPackages(): void
    {
        $module = ErpModule::where('slug', 'pacotes')->first();
        if (! $module) return;

        $packages = [
            [
                'titulo' => 'Rio Essencial Luxo',
                'destino' => 'Rio de Janeiro, RJ',
                'data_saida' => now()->addDays(20)->toDateString(),
                'data_retorno' => now()->addDays(24)->toDateString(),
                'preco' => 'R$ 4.900,00',
                'descricao' => '<p>4 dias e 3 noites em hotel 5 estrelas na orla de Copacabana. Inclui city tour privativo pelo Cristo Redentor, Pão de Açúcar, Santa Teresa, Lapa e Maracanã. Transfer aeroporto-hotel-aeroporto em veículo executivo. Experiência gastronômica em restaurante premiado com vista para a Baía de Guanabara. Seguro viagem incluso.</p>',
            ],
            [
                'titulo' => 'Búzios Romântico',
                'destino' => 'Búzios, RJ',
                'data_saida' => now()->addDays(30)->toDateString(),
                'data_retorno' => now()->addDays(33)->toDateString(),
                'preco' => 'R$ 2.400,00',
                'descricao' => '<p>3 noites em pousada boutique com café da manhã gourmet. Passeio de barco por 12 praias com mergulho. Jantar especial à luz de velas em restaurante na Rua das Pedras. Transfer saindo do Rio de Janeiro. Ideal para casais em lua de mel ou aniversário de casamento.</p>',
            ],
            [
                'titulo' => 'Nordeste Completo',
                'destino' => 'Recife, Porto de Galinhas e Maragogi',
                'data_saida' => now()->addDays(45)->toDateString(),
                'data_retorno' => now()->addDays(52)->toDateString(),
                'preco' => 'R$ 6.800,00',
                'descricao' => '<p>7 noites percorrendo o melhor do litoral pernambucano e alagoano. Hospedagem em resorts selecionados, passeio de jangada nas piscinas naturais, city tour pelo Recife Antigo e Olinda, mergulho em Maragogi e gastronomia regional. Aéreo, transfers e seguro inclusos.</p>',
            ],
            [
                'titulo' => 'Fernando de Noronha Premium',
                'destino' => 'Fernando de Noronha, PE',
                'data_saida' => now()->addDays(60)->toDateString(),
                'data_retorno' => now()->addDays(65)->toDateString(),
                'preco' => 'R$ 12.500,00',
                'descricao' => '<p>5 noites em pousada premium com vista para o Morro Dois Irmãos. Inclui taxa de preservação ambiental, passeio de barco com observação de golfinhos, mergulho com cilindro, ilha tour completo e trilhas guiadas. Aéreo saindo do Recife, transfers e seguro inclusos.</p>',
            ],
            [
                'titulo' => 'Serra Gaúcha Encantada',
                'destino' => 'Gramado e Canela, RS',
                'data_saida' => now()->addDays(35)->toDateString(),
                'data_retorno' => now()->addDays(39)->toDateString(),
                'preco' => 'R$ 3.600,00',
                'descricao' => '<p>4 noites em hotel boutique com lareira e café colonial. Roteiro completo por Gramado, Canela, Vale dos Vinhedos com degustação em 3 vinícolas, Parque do Caracol, Mini Mundo, Snowland e fondue em restaurante premiado. Transfer desde Porto Alegre.</p>',
            ],
            [
                'titulo' => 'Chapada dos Veadeiros Aventura',
                'destino' => 'Alto Paraíso e São Jorge, GO',
                'data_saida' => now()->addDays(25)->toDateString(),
                'data_retorno' => now()->addDays(29)->toDateString(),
                'preco' => 'R$ 2.800,00',
                'descricao' => '<p>4 noites em pousada ecológica. Trilhas guiadas pelo Parque Nacional com guias credenciados, cachoeiras Santa Bárbara e Almécegas, Vale da Lua, banho nas águas termais e observação de estrelas. Alimentação orgânica e transporte 4x4 inclusos.</p>',
            ],
        ];

        foreach ($packages as $data) {
            ErpRecord::updateOrCreate(
                ['module_slug' => 'pacotes', 'title' => $data['titulo']],
                [
                    'erp_module_id' => $module->id,
                    'code' => 'PAC-' . strtoupper(substr(md5($data['titulo']), 0, 5)),
                    'status' => 'ativo',
                    'amount' => $this->money($data['preco']),
                    'starts_on' => $data['data_saida'],
                    'ends_on' => $data['data_retorno'],
                    'data' => $data,
                    'created_by' => 1,
                    'updated_by' => 1,
                ],
            );
        }
    }

    private function seedExcursions(): void
    {
        $module = ErpModule::where('slug', 'excursoes')->first();
        if (! $module) return;

        $excursions = [
            [
                'titulo' => 'Arraial do Cabo Premium',
                'roteiro' => 'Praias do Pontal, Forno, Farol e Prainhas. Passeio de barco com mergulho livre.',
                'embarque' => now()->addDays(7)->format('Y-m-d 07:00'),
                'vagas' => '42',
                'valor' => 'R$ 349,90',
            ],
            [
                'titulo' => 'Petrópolis Imperial',
                'roteiro' => 'Museu Imperial, Catedral São Pedro, Cervejaria Bohemia, Palácio de Cristal e Rua Teresa.',
                'embarque' => now()->addDays(14)->format('Y-m-d 08:00'),
                'vagas' => '38',
                'valor' => 'R$ 189,90',
            ],
            [
                'titulo' => 'Paraty Histórica e Cachoeiras',
                'roteiro' => 'Centro histórico, passeio de escuna pelas ilhas, Cachoeira do Tobogã e alambique artesanal.',
                'embarque' => now()->addDays(10)->format('Y-m-d 06:00'),
                'vagas' => '44',
                'valor' => 'R$ 279,90',
            ],
            [
                'titulo' => 'Angra dos Reis e Ilha Grande',
                'roteiro' => 'Travessia para Ilha Grande, Praia de Lopes Mendes, Lagoa Azul e Vila do Abraão.',
                'embarque' => now()->addDays(21)->format('Y-m-d 06:30'),
                'vagas' => '36',
                'valor' => 'R$ 399,90',
            ],
            [
                'titulo' => 'Teresópolis e Parque Nacional',
                'roteiro' => 'Trilha do Dedo de Deus, mirante Alexandre Oliveira, Feirinha do Alto e restaurantes da serra.',
                'embarque' => now()->addDays(12)->format('Y-m-d 07:30'),
                'vagas' => '30',
                'valor' => 'R$ 159,90',
            ],
            [
                'titulo' => 'Cabo Frio e Praia do Forte',
                'roteiro' => 'Praia do Forte, Dunas de Cabo Frio, Canal do Itajuru, Fort São Mateus e compras no centro.',
                'embarque' => now()->addDays(5)->format('Y-m-d 07:00'),
                'vagas' => '42',
                'valor' => 'R$ 199,90',
            ],
        ];

        foreach ($excursions as $data) {
            ErpRecord::updateOrCreate(
                ['module_slug' => 'excursoes', 'title' => $data['titulo']],
                [
                    'erp_module_id' => $module->id,
                    'code' => 'EXC-' . strtoupper(substr(md5($data['titulo']), 0, 5)),
                    'status' => 'ativo',
                    'amount' => $this->money($data['valor']),
                    'starts_on' => $data['embarque'],
                    'data' => $data,
                    'created_by' => 1,
                    'updated_by' => 1,
                ],
            );
        }
    }

    private function seedCruises(): void
    {
        $module = ErpModule::where('slug', 'cruzeiros')->first();
        if (! $module) return;

        $cruises = [
            [
                'navio' => 'Costa Serena',
                'companhia' => 'Costa Cruzeiros',
                'rota' => 'Rio de Janeiro → Santos → Ilhabela → Búzios → Rio de Janeiro',
                'data_saida' => now()->addMonths(2)->toDateString(),
                'preco' => 'R$ 3.200,00',
            ],
            [
                'navio' => 'MSC Fantasia',
                'companhia' => 'MSC Cruzeiros',
                'rota' => 'Santos → Ilha Grande → Salvador → Ilhéus → Santos',
                'data_saida' => now()->addMonths(3)->toDateString(),
                'preco' => 'R$ 4.500,00',
            ],
            [
                'navio' => 'Costa Diadema',
                'companhia' => 'Costa Cruzeiros',
                'rota' => 'Rio de Janeiro → Buenos Aires → Montevidéu → Rio de Janeiro',
                'data_saida' => now()->addMonths(4)->toDateString(),
                'preco' => 'R$ 5.800,00',
            ],
            [
                'navio' => 'MSC Seaview',
                'companhia' => 'MSC Cruzeiros',
                'rota' => 'Santos → Maceió → Salvador → Cabo Frio → Santos',
                'data_saida' => now()->addMonths(2)->addDays(15)->toDateString(),
                'preco' => 'R$ 3.900,00',
            ],
        ];

        foreach ($cruises as $data) {
            ErpRecord::updateOrCreate(
                ['module_slug' => 'cruzeiros', 'title' => $data['navio'] . ' - ' . $data['companhia']],
                [
                    'erp_module_id' => $module->id,
                    'code' => 'CRZ-' . strtoupper(substr(md5($data['navio']), 0, 5)),
                    'status' => 'ativo',
                    'amount' => $this->money($data['preco']),
                    'starts_on' => $data['data_saida'],
                    'data' => $data,
                    'created_by' => 1,
                    'updated_by' => 1,
                ],
            );
        }
    }

    private function seedAccommodations(): void
    {
        $module = ErpModule::where('slug', 'hospedagens')->first();
        if (! $module) return;

        $accommodations = [
            [
                'nome' => 'Hotel Fasano Rio de Janeiro',
                'categoria' => 'Hotel',
                'cidade' => 'Rio de Janeiro, RJ',
                'diaria' => 'R$ 1.800,00',
                'comodidades' => 'Piscina de borda infinita com vista para Ipanema, spa, restaurante Fasano Al Mare, concierge 24h, academia, room service.',
            ],
            [
                'nome' => 'Pousada Casas Brancas',
                'categoria' => 'Pousada',
                'cidade' => 'Búzios, RJ',
                'diaria' => 'R$ 950,00',
                'comodidades' => 'Vista panorâmica, piscina com deck, restaurante mediterrâneo, spa com massagem, Wi-Fi, estacionamento.',
            ],
            [
                'nome' => 'Vila Galé Eco Resort do Cabo',
                'categoria' => 'Resort',
                'cidade' => 'Cabo de Santo Agostinho, PE',
                'diaria' => 'R$ 780,00',
                'comodidades' => 'All inclusive, parque aquático, praia privativa, kids club, quadras esportivas, shows noturnos, spa.',
            ],
            [
                'nome' => 'Hotel & Spa Nau Royal',
                'categoria' => 'Hotel',
                'cidade' => 'Camburi, SP',
                'diaria' => 'R$ 1.200,00',
                'comodidades' => 'Frente ao mar, spa completo, piscina aquecida, restaurante autoral, suítes com varanda, trilhas ecológicas.',
            ],
            [
                'nome' => 'Pousada do Sandi',
                'categoria' => 'Pousada',
                'cidade' => 'Paraty, RJ',
                'diaria' => 'R$ 680,00',
                'comodidades' => 'Centro histórico, piscina, restaurante gourmet, biblioteca, jardim tropical, café da manhã incluso.',
            ],
            [
                'nome' => 'Nannai Resort & Spa',
                'categoria' => 'Resort',
                'cidade' => 'Porto de Galinhas, PE',
                'diaria' => 'R$ 2.100,00',
                'comodidades' => 'Bangalôs com piscina privativa, spa premiado, 4 restaurantes, praia exclusiva, butler service, helipad.',
            ],
        ];

        foreach ($accommodations as $data) {
            ErpRecord::updateOrCreate(
                ['module_slug' => 'hospedagens', 'title' => $data['nome']],
                [
                    'erp_module_id' => $module->id,
                    'code' => 'HSP-' . strtoupper(substr(md5($data['nome']), 0, 5)),
                    'status' => 'ativo',
                    'amount' => $this->money($data['diaria']),
                    'data' => $data,
                    'created_by' => 1,
                    'updated_by' => 1,
                ],
            );
        }
    }

    private function seedBlogPosts(): void
    {
        $module = ErpModule::where('slug', 'blog')->first();
        if (! $module) return;

        $posts = [
            [
                'titulo' => 'Quando visitar o Rio de Janeiro: guia completo por estação',
                'slug' => 'quando-visitar-o-rio-de-janeiro',
                'resumo' => 'Descubra qual a melhor época para visitar o Rio de Janeiro, com dicas de clima, eventos, festas e o que fazer em cada estação do ano.',
                'conteudo' => '<h2>Cada estação tem seu charme no Rio</h2>
<p>O Rio de Janeiro é um destino que pode ser visitado o ano inteiro, mas cada época do ano oferece uma experiência diferente.</p>

<h3>Verão (Dezembro a Março)</h3>
<p>Alta temporada com praias lotadas, Carnaval e Réveillon. Temperaturas entre 25°C e 40°C. Ideal para quem quer curtir praia, festas e a energia carioca no auge.</p>

<h3>Outono (Abril a Junho)</h3>
<p>Temperaturas amenas entre 20°C e 30°C. Menos turistas, preços mais acessíveis. Época perfeita para trilhas, passeios culturais e gastronomia.</p>

<h3>Inverno (Julho a Setembro)</h3>
<p>Estação mais seca com dias ensolarados e noites frescas. Excelente para city tours sem calor excessivo. Festival de cinema e eventos culturais.</p>

<h3>Primavera (Outubro e Novembro)</h3>
<p>Flores, temperaturas agradáveis e menor probabilidade de chuva forte. Rock in Rio costuma acontecer nesta época.</p>',
                'publicado_em' => now()->subDays(3)->toDateTimeString(),
            ],
            [
                'titulo' => 'Checklist completo para sua viagem: o que levar na mala',
                'slug' => 'checklist-completo-viagem',
                'resumo' => 'Lista definitiva com tudo que você precisa levar na mala para viagens nacionais e internacionais, organizada por categoria.',
                'conteudo' => '<h2>Nunca mais esqueça nada</h2>

<h3>📄 Documentos Essenciais</h3>
<ul>
    <li>RG ou Passaporte (válido por pelo menos 6 meses para viagens internacionais)</li>
    <li>Carteira de vacinação</li>
    <li>Vouchers de hotel e passeios</li>
    <li>Seguro viagem impresso</li>
    <li>Cartão de crédito internacional</li>
</ul>

<h3>👕 Roupas e Acessórios</h3>
<ul>
    <li>Roupas adequadas ao clima do destino</li>
    <li>Traje de banho</li>
    <li>Calçado confortável para caminhadas</li>
    <li>Chinelo</li>
    <li>Casaco leve (mesmo para destinos quentes)</li>
</ul>

<h3>💊 Saúde e Higiene</h3>
<ul>
    <li>Protetor solar e repelente</li>
    <li>Medicamentos de uso contínuo</li>
    <li>Kit de primeiros socorros básico</li>
    <li>Adaptador de tomada</li>
</ul>

<h3>📱 Tecnologia</h3>
<ul>
    <li>Carregador e power bank</li>
    <li>Fone de ouvido</li>
    <li>Câmera fotográfica</li>
    <li>Chip internacional (se aplicável)</li>
</ul>',
                'publicado_em' => now()->subDays(7)->toDateTimeString(),
            ],
            [
                'titulo' => 'Como escolher a hospedagem ideal para cada tipo de viagem',
                'slug' => 'como-escolher-hospedagem-ideal',
                'resumo' => 'Hotel, pousada, resort ou flat? Entenda as diferenças e saiba qual tipo de hospedagem combina com o seu perfil e orçamento.',
                'conteudo' => '<h2>O guia definitivo de hospedagens</h2>

<h3>🏨 Hotéis</h3>
<p>Ideais para viagens de negócios ou urbanas. Oferecem padronização, room service, academia e localização estratégica. Classificação por estrelas ajuda na escolha.</p>

<h3>🏡 Pousadas</h3>
<p>Perfeitas para viagens românticas ou em cidades pequenas. Atmosfera acolhedora, café da manhã caseiro e decoração temática. Geralmente com poucos quartos.</p>

<h3>🏖️ Resorts</h3>
<p>A melhor opção para famílias e férias prolongadas. Estrutura completa com piscinas, restaurantes, entretenimento e, muitas vezes, sistema all inclusive.</p>

<h3>🏢 Flats e Apart-Hotéis</h3>
<p>Boa escolha para estadias mais longas. Oferecem cozinha equipada, lavanderia e mais espaço. Custo-benefício para famílias e grupos.</p>

<h3>Dicas para economizar</h3>
<ul>
    <li>Reserve com antecedência para alta temporada</li>
    <li>Compare preços em diferentes plataformas</li>
    <li>Considere a localização: economizar na diária pode significar gastar mais com transporte</li>
    <li>Leia avaliações recentes de outros viajantes</li>
    <li>Consulte sua agência de viagens para tarifas negociadas</li>
</ul>',
                'publicado_em' => now()->subDays(14)->toDateTimeString(),
            ],
            [
                'titulo' => '5 destinos de praia no Brasil que você precisa conhecer',
                'slug' => '5-destinos-praia-brasil',
                'resumo' => 'De Fernando de Noronha a Jericoacoara, conheça 5 praias brasileiras que são verdadeiros paraísos e que todo viajante precisa visitar.',
                'conteudo' => '<h2>Praias que parecem cartão postal</h2>

<h3>1. Fernando de Noronha (PE)</h3>
<p>O arquipélago mais famoso do Brasil. Águas cristalinas, golfinhos, tartarugas e paisagens de tirar o fôlego. A Baía do Sancho já foi eleita a praia mais bonita do mundo.</p>

<h3>2. Arraial do Cabo (RJ)</h3>
<p>O Caribe brasileiro fica a apenas 2h30 do Rio. A Praininha, a Praia do Forno e a Gruta Azul são pontos obrigatórios. Perfeito para bate-volta ou fim de semana.</p>

<h3>3. Porto de Galinhas (PE)</h3>
<p>Piscinas naturais formadas por recifes de corais com peixes coloridos. Jangadas tradicionais, gastronomia nordestina e resorts de altíssimo nível.</p>

<h3>4. Jericoacoara (CE)</h3>
<p>A vila de pescadores que virou destino premium. Dunas, lagoas de água doce, ventos perfeitos para kitesurf e pôr do sol na Duna do Pôr do Sol.</p>

<h3>5. Trancoso (BA)</h3>
<p>O Quadrado mais famoso do Brasil. Praia dos Nativos, Praia do Espelho e uma vida noturna sofisticada escondida entre casas coloridas e igrejinhas históricas.</p>',
                'publicado_em' => now()->subDays(21)->toDateTimeString(),
            ],
            [
                'titulo' => 'Dicas para viajar de cruzeiro pela primeira vez',
                'slug' => 'dicas-primeiro-cruzeiro',
                'resumo' => 'Tudo que você precisa saber antes de embarcar no seu primeiro cruzeiro: cabines, documentos, malas, alimentação e entretenimento.',
                'conteudo' => '<h2>Seu primeiro cruzeiro vai ser inesquecível</h2>

<h3>Escolha da Cabine</h3>
<p><strong>Cabine interna:</strong> mais econômica, ideal para quem vai passar o dia nos decks. <strong>Cabine externa com janela:</strong> bom custo-benefício. <strong>Cabine com varanda:</strong> a experiência completa, perfeita para casais. <strong>Suíte:</strong> luxo total com serviço exclusivo.</p>

<h3>O que levar</h3>
<ul>
    <li>Documentos de identificação (RG para cruzeiros nacionais, passaporte para internacionais)</li>
    <li>Roupas casual e esporte fino para jantares temáticos</li>
    <li>Protetor solar resistente à água</li>
    <li>Remédio para enjoo (por precaução)</li>
    <li>Dinheiro para gorjetas e compras em portos</li>
</ul>

<h3>Alimentação</h3>
<p>A maioria dos cruzeiros oferece pensão completa com buffet, restaurantes à la carte e lanches 24h inclusos no valor da passagem. Bebidas alcoólicas geralmente são cobradas à parte.</p>

<h3>Entretenimento</h3>
<p>Shows, musicais, cassino, piscinas, toboáguas, academia, spa, aulas de dança, festas temáticas, cinema e muito mais. Cada dia a bordo é uma surpresa.</p>',
                'publicado_em' => now()->subDays(10)->toDateTimeString(),
            ],
            [
                'titulo' => 'Turismo sustentável: como viajar com responsabilidade',
                'slug' => 'turismo-sustentavel-responsabilidade',
                'resumo' => 'Aprenda práticas de turismo sustentável para minimizar seu impacto ambiental e contribuir com as comunidades locais durante suas viagens.',
                'conteudo' => '<h2>Viaje melhor, impacte menos</h2>

<h3>Redução de Impacto Ambiental</h3>
<ul>
    <li>Prefira hospedagens com certificação ambiental</li>
    <li>Evite plásticos descartáveis: leve garrafa reutilizável</li>
    <li>Respeite trilhas demarcadas e não colete elementos da natureza</li>
    <li>Use protetor solar biodegradável em praias e rios</li>
</ul>

<h3>Apoio à Economia Local</h3>
<ul>
    <li>Compre artesanato diretamente dos artesãos</li>
    <li>Escolha restaurantes com ingredientes regionais</li>
    <li>Contrate guias locais credenciados</li>
    <li>Prefira operadores que empregam moradores da comunidade</li>
</ul>

<h3>Turismo Cultural Responsável</h3>
<p>Respeite costumes, tradições e o modo de vida das comunidades que você visita. Peça permissão antes de fotografar pessoas e contribua para a preservação do patrimônio cultural.</p>

<h3>Compromisso da Role Carioca Viagens</h3>
<p>Priorizamos fornecedores comprometidos com sustentabilidade, apoiamos projetos sociais nos destinos onde operamos e educamos nossos viajantes sobre práticas responsáveis.</p>',
                'publicado_em' => now()->subDays(5)->toDateTimeString(),
            ],
        ];

        foreach ($posts as $data) {
            ErpRecord::updateOrCreate(
                ['module_slug' => 'blog', 'title' => $data['titulo']],
                [
                    'erp_module_id' => $module->id,
                    'code' => 'BLG-' . strtoupper(substr(md5($data['titulo']), 0, 5)),
                    'status' => 'ativo',
                    'data' => $data,
                    'created_by' => 1,
                    'updated_by' => 1,
                ],
            );
        }
    }

    private function money(?string $value): ?float
    {
        if ($value === null) return null;
        $normalized = preg_replace('/[^0-9,\.-]/', '', $value);
        $normalized = str_replace('.', '', (string) $normalized);
        $normalized = str_replace(',', '.', $normalized);
        return (float) $normalized;
    }
}
