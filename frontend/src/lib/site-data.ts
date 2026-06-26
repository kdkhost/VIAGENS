export type PublicPage = {
  slug: string;
  title: string;
  eyebrow: string;
  description: string;
  image: string;
  items: string[];
};

export const nav = [
  ["Destinos", "/destinos"],
  ["Pacotes", "/pacotes"],
  ["Excursoes", "/excursoes"],
  ["Cruzeiros", "/cruzeiros"],
  ["Hospedagens", "/hospedagens"],
  ["Promocoes", "/promocoes"],
  ["Blog", "/blog"],
  ["Contato", "/contato"],
];

export const heroImage =
  "https://images.unsplash.com/photo-1483729558449-99ef09a8c325?auto=format&fit=crop&w=1920&q=85";

export const pages: PublicPage[] = [
  {
    slug: "destinos",
    title: "Destinos selecionados",
    eyebrow: "Curadoria premium",
    description:
      "Rio de Janeiro, Buzios, Arraial do Cabo, Paraty, Costa Verde, Nordeste, Serra Gaucha e experiencias internacionais sob medida.",
    image: "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=85",
    items: ["Rio classico com guia privativo", "Costa Verde em roteiro boutique", "Nordeste com hospedagem selecionada"],
  },
  {
    slug: "pacotes",
    title: "Pacotes turisticos",
    eyebrow: "Agencia + operadora",
    description:
      "Pacotes completos com passagem, hospedagem, transfer, passeios, seguro, suporte pelo WhatsApp e acompanhamento comercial.",
    image: "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=85",
    items: ["Rio Essencial Luxo", "Buzios romantico", "Arraial do Cabo premium"],
  },
  {
    slug: "excursoes",
    title: "Excursoes",
    eyebrow: "Saidas programadas",
    description:
      "Excursoes rodoviarias e bate-voltas com controle de vagas, embarque, roteiro, guias, documentos e comunicacao automatizada.",
    image: "https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1400&q=85",
    items: ["Arraial do Cabo", "Petropolis imperial", "Paraty historica"],
  },
  {
    slug: "cruzeiros",
    title: "Cruzeiros",
    eyebrow: "Maritimo",
    description:
      "Consultoria para cabines, rotas, seguros, documentacao, condicoes de pagamento e acompanhamento antes do embarque.",
    image: "https://images.unsplash.com/photo-1548574505-5e239809ee19?auto=format&fit=crop&w=1400&q=85",
    items: ["Costa brasileira", "Prata e Patagonia", "Caribe planejado"],
  },
  {
    slug: "hospedagens",
    title: "Hospedagens",
    eyebrow: "Hotelaria",
    description:
      "Hoteis, pousadas, resorts e flats avaliados por localizacao, conforto, reputacao, custo-beneficio e perfil da viagem.",
    image: "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&q=85",
    items: ["Hoteis de praia", "Pousadas boutique", "Resorts all inclusive"],
  },
  {
    slug: "parceiros",
    title: "Parceiros",
    eyebrow: "Rede operacional",
    description:
      "Operadoras, fornecedores, hoteis, transportadoras, guias e seguradoras integrados em processos auditaveis.",
    image: "https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1400&q=85",
    items: ["Operadoras homologadas", "Guias credenciados", "Fornecedores com SLA"],
  },
  {
    slug: "promocoes",
    title: "Promocoes",
    eyebrow: "Ofertas ativas",
    description:
      "Promocoes com validade, cupom, regras de disponibilidade e simulacao de pagamento para PIX, cartao e boleto.",
    image: "https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?auto=format&fit=crop&w=1400&q=85",
    items: ["Semana Rio premium", "Lua de mel Buzios", "Cruzeiro com upgrade"],
  },
  {
    slug: "blog",
    title: "Blog otimizado",
    eyebrow: "Conteudo SEO",
    description:
      "Guias de destino, roteiros sazonais, documentacao, dicas de embarque e conteudos estruturados para busca organica.",
    image: "https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1400&q=85",
    items: ["Quando visitar o Rio", "Checklist de viagem", "Como escolher hospedagem"],
  },
  {
    slug: "sobre",
    title: "Sobre a Role Carioca Viagens",
    eyebrow: "Quem somos",
    description:
      "Empresa de turismo que une atendimento consultivo, operacao propria, tecnologia e curadoria local para entregar viagens memoraveis.",
    image: "https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&w=1400&q=85",
    items: ["Atendimento humanizado", "Operacao auditavel", "Experiencias de alto padrao"],
  },
  {
    slug: "contato",
    title: "Contato",
    eyebrow: "Atendimento",
    description:
      "Fale com a equipe por WhatsApp, Instagram, e-mail ou solicite um orcamento personalizado para sua proxima viagem.",
    image: "https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1400&q=85",
    items: ["WhatsApp comercial", "Instagram integrado", "Google Maps"],
  },
  {
    slug: "orcamento",
    title: "Solicitacao de orcamento",
    eyebrow: "Planejamento",
    description:
      "Informe destino, datas, perfil dos viajantes, faixa de investimento e preferencias para receber uma proposta consultiva.",
    image: "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1400&q=85",
    items: ["Resposta por WhatsApp", "Proposta personalizada", "Condicoes de pagamento"],
  },
  {
    slug: "area-do-cliente",
    title: "Area do cliente",
    eyebrow: "Portal",
    description:
      "Acompanhe reservas, documentos, pagamentos, vouchers, tickets e comunicados importantes de cada viagem.",
    image: "https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1400&q=85",
    items: ["Reservas", "Documentos", "Pagamentos"],
  },
  {
    slug: "login-cliente",
    title: "Login cliente",
    eyebrow: "Acesso seguro",
    description:
      "Entre para acompanhar seus pacotes, comprovantes, vouchers, contratos e historico de atendimento.",
    image: "https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1400&q=85",
    items: ["2FA opcional", "Controle de dispositivos", "Historico de acesso"],
  },
  {
    slug: "cadastro-cliente",
    title: "Cadastro cliente",
    eyebrow: "Novo acesso",
    description:
      "Crie seu cadastro para centralizar dados de contato, documentos de viagem, preferencias e solicitacoes.",
    image: "https://images.unsplash.com/photo-1522199755839-a2bacb67c546?auto=format&fit=crop&w=1400&q=85",
    items: ["CPF/CNPJ", "CEP com ViaCEP", "WhatsApp"],
  },
  {
    slug: "recuperar-senha",
    title: "Recuperacao de senha",
    eyebrow: "Seguranca",
    description:
      "Receba um link seguro por e-mail para recuperar o acesso ao portal do cliente.",
    image: "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1400&q=85",
    items: ["Token temporario", "Auditoria", "Notificacao por e-mail"],
  },
  {
    slug: "politica-de-privacidade",
    title: "Politica de privacidade",
    eyebrow: "LGPD",
    description:
      "Tratamento de dados pessoais com finalidade clara, seguranca, controle de acesso e respeito aos direitos do titular.",
    image: "https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?auto=format&fit=crop&w=1400&q=85",
    items: ["Dados de contato", "Finalidade comercial", "Direitos do titular"],
  },
  {
    slug: "termos-de-uso",
    title: "Termos de uso",
    eyebrow: "Condicoes",
    description:
      "Regras de uso do site, solicitacoes de orcamento, atendimento, disponibilidade, pagamentos e comunicacoes digitais.",
    image: "https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1400&q=85",
    items: ["Uso do site", "Orcamentos", "Canais de atendimento"],
  },
];

export const featuredPackages = [
  { name: "Rio Essencial Luxo", price: "R$ 4.900,00", tag: "4 dias", image: pages[1].image },
  { name: "Arraial do Cabo Premium", price: "R$ 349,90", tag: "bate-volta", image: pages[2].image },
  { name: "Cruzeiro Costa Brasileira", price: "R$ 3.200,00", tag: "cabine dupla", image: pages[3].image },
];
