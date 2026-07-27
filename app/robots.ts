import type { MetadataRoute } from "next";

const siteUrl = "https://el-zaguan-granada.fernando-velarde.chatgpt.site";

export default function robots(): MetadataRoute.Robots {
  return {
    rules: {
      userAgent: "*",
      allow: "/",
    },
    sitemap: siteUrl + "/sitemap.xml",
    host: siteUrl,
  };
}
