import type { MetadataRoute } from "next";

const siteUrl = "https://el-zaguan-granada.fernando-velarde.chatgpt.site";

export default function sitemap(): MetadataRoute.Sitemap {
  return [
    {
      url: siteUrl,
      lastModified: new Date("2026-07-27"),
      changeFrequency: "monthly",
      priority: 1,
    },
  ];
}
