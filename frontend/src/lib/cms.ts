export interface CMSAppearance {
  app_name: string;
  logo: string | null;
  favicon: string | null;
  primary_color: string;
  secondary_color: string;
  maps_embed: string;
}

export interface CMSSeo {
  global_title: string;
  global_description: string;
  global_keywords: string;
  script_head: string | null;
  script_body: string | null;
}

export interface CMSBanner {
  id: number;
  title: string | null;
  subtitle: string | null;
  link_url: string | null;
  image_path: string;
  mobile_image_path: string | null;
  is_active: boolean;
  order: number;
}

export interface CMSPage {
  title: string;
  slug: string;
  meta_description: string | null;
  content?: string;
}

export interface ERPRoadPackage {
  id: number;
  module_slug: string;
  title: string;
  status: string;
  amount: string;
  starts_on: string | null;
  ends_on: string | null;
  data: {
    titulo?: string;
    destino?: string;
    data_saida?: string;
    data_retorno?: string;
    preco?: string;
    descricao?: string;
    imagem?: string;
    imagens?: string[];
    // Excursão:
    roteiro?: string;
    embarque?: string;
    vagas?: string;
    valor?: string;
    // Cruzeiro:
    companhia?: string;
    rota?: string;
    operador?: string;
    // Hospedagem:
    categoria_hospedagem?: string;
    cidade?: string;
    comodidades?: string;
    diaria?: string;
    // Destino:
    pais?: string;
    regiao?: string;
    melhor_epoca?: string;
    clima?: string;
    atracoes?: string;
    // Promoção:
    desconto?: string;
    validade?: string;
    condicoes?: string;
    preco_original?: string;
    preco_promocional?: string;
    categoria_promo?: string;
  };
}

export interface CMSResponse {
  appearance: CMSAppearance;
  seo: CMSSeo;
  banners: CMSBanner[];
  pages: CMSPage[];
  packages: ERPRoadPackage[];
  excursions: ERPRoadPackage[];
  cruises: ERPRoadPackage[];
  accommodations: ERPRoadPackage[];
  blog_posts: ERPRoadPackage[];
  destinations: ERPRoadPackage[];
  promotions: ERPRoadPackage[];
}

const getApiUrl = () => {
  return (process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8013").replace(/\/$/, "");
};

export const getBackendUrl = getApiUrl;

export async function fetchCMSData(): Promise<CMSResponse> {
  const res = await fetch(`${getApiUrl()}/api/v1/public/cms`, {
    next: { revalidate: 10 }, // Cache por 10 segundos para atualizações rápidas
  });

  if (!res.ok) {
    throw new Error("Erro ao carregar dados do CMS do backend.");
  }

  const json = await res.json();
  return json.data;
}

export async function fetchCMSPage(slug: string): Promise<CMSPage | null> {
  try {
    const res = await fetch(`${getApiUrl()}/api/v1/public/cms/pages/${slug}`, {
      next: { revalidate: 60 },
    });

    if (!res.ok) {
      return null;
    }

    const json = await res.json();
    return json.data.page;
  } catch (error) {
    console.error("Erro ao buscar página dinâmica:", error);
    return null;
  }
}
