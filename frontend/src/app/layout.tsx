import type { Metadata, Viewport } from "next";
import { Inter } from "next/font/google";
import "./globals.css";

import { fetchCMSData, getBackendUrl } from "@/lib/cms";

const inter = Inter({
  variable: "--font-inter",
  subsets: ["latin"],
});

export const metadata: Metadata = {
  metadataBase: new URL("https://rolecariocaviagens.com.br"),
  title: {
    default: "Role Carioca Viagens | Agencia e Operadora de Turismo",
    template: "%s | Role Carioca Viagens",
  },
  description:
    "Agencia e operadora de turismo com pacotes, excursoes, cruzeiros, hospedagens, atendimento WhatsApp e operacao premium.",
  openGraph: {
    title: "Role Carioca Viagens",
    description: "Turismo premium com operacao propria e atendimento consultivo.",
    type: "website",
    locale: "pt_BR",
  },
};

export const viewport: Viewport = {
  themeColor: "#0f766e",
  colorScheme: "light dark",
};

export default async function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  let cmsData = null;
  try {
    cmsData = await fetchCMSData();
  } catch (error) {
    console.error("Falha ao carregar CMS no layout raiz:", error);
  }

  const primaryColor = cmsData?.appearance?.primary_color || "#0f766e";
  const secondaryColor = cmsData?.appearance?.secondary_color || "#d4af37";
  const scriptHead = cmsData?.seo?.script_head || "";
  const scriptBody = cmsData?.seo?.script_body || "";
  const logo = cmsData?.appearance?.logo;
  const favicon = cmsData?.appearance?.favicon;
  const logoUrl = logo || "/logo.svg";
  const faviconUrl = favicon || "/favicon.ico";

  return (
    <html lang="pt-BR" data-scroll-behavior="smooth" className={`${inter.variable} scroll-smooth`}>
      <head>
        <link rel="icon" href={faviconUrl} />
        {scriptHead && <div dangerouslySetInnerHTML={{ __html: scriptHead }} />}
        <style dangerouslySetInnerHTML={{ __html: `
          :root {
            --primary-color: ${primaryColor};
            --secondary-color: ${secondaryColor};
          }
        `}} />
      </head>
      <body className="antialiased">
        {scriptBody && <div dangerouslySetInnerHTML={{ __html: scriptBody }} />}
        {children}
      </body>
    </html>
  );
}
