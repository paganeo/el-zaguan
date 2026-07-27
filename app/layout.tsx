import type { Metadata } from "next";
import { Cormorant_Garamond, Manrope } from "next/font/google";
import "./globals.css";

const siteUrl = "https://el-zaguan-granada.fernando-velarde.chatgpt.site";

const display = Cormorant_Garamond({
  variable: "--font-display",
  subsets: ["latin"],
  weight: ["400", "500", "600"],
  style: ["normal", "italic"],
});

const sans = Manrope({
  variable: "--font-sans",
  subsets: ["latin"],
  weight: ["400", "500", "600"],
});

export const metadata: Metadata = {
  metadataBase: new URL(siteUrl),
  applicationName: "Restaurante El Zaguán",
  title: {
    default: "Restaurante El Zaguán | Parrilla en Granada, Nicaragua",
    template: "%s | El Zaguán Granada",
  },
  description:
    "Restaurante de carnes a la parrilla y cocina nicaragüense junto a la Catedral de Granada. Descubre el menú, horarios, ubicación y pedidos en línea.",
  keywords: [
    "Restaurante El Zaguán",
    "restaurante en Granada Nicaragua",
    "parrilla en Granada",
    "carne asada Nicaragua",
    "cocina nicaragüense",
    "restaurante cerca de la Catedral de Granada",
    "churrasco Granada Nicaragua",
  ],
  authors: [{ name: "Restaurante El Zaguán", url: siteUrl }],
  creator: "Restaurante El Zaguán",
  publisher: "Restaurante El Zaguán",
  category: "Restaurante",
  alternates: { canonical: "/" },
  robots: {
    index: true,
    follow: true,
    googleBot: {
      index: true,
      follow: true,
      "max-image-preview": "large",
      "max-snippet": -1,
      "max-video-preview": -1,
    },
  },
  openGraph: {
    title: "Restaurante El Zaguán | Granada, Nicaragua",
    description:
      "El arte del fuego y el alma de Granada: carnes a la parrilla y cocina nicaragüense junto a la Catedral.",
    type: "website",
    locale: "es_NI",
    url: siteUrl,
    siteName: "Restaurante El Zaguán",
    images: [
      {
        url: "/og.png",
        width: 1680,
        height: 945,
        alt: "Restaurante El Zaguán · El arte del fuego, el alma de Granada",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: "Restaurante El Zaguán | Granada, Nicaragua",
    description:
      "Carnes a la parrilla y cocina nicaragüense junto a la Catedral de Granada.",
    images: ["/og.png"],
  },
  other: {
    "geo.region": "NI-GR",
    "geo.placename": "Granada, Nicaragua",
    "theme-color": "#171714",
  },
};

export default function RootLayout({ children }: Readonly<{ children: React.ReactNode }>) {
  return (
    <html lang="es-NI">
      <body className={[display.variable, sans.variable].join(" ")}>{children}</body>
    </html>
  );
}
