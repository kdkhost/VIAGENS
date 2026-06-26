import type { MetadataRoute } from "next";
import { pages } from "@/lib/site-data";

export const dynamic = "force-static";

export default function sitemap(): MetadataRoute.Sitemap {
  const base = "https://rolecariocaviagens.com.br";

  return [
    { url: base, lastModified: new Date(), changeFrequency: "daily", priority: 1 },
    ...pages.map((page) => ({
      url: `${base}/${page.slug}`,
      lastModified: new Date(),
      changeFrequency: "weekly" as const,
      priority: 0.8,
    })),
  ];
}
