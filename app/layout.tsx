import type { Metadata } from "next";
import { Cormorant_Garamond, Manrope } from "next/font/google";
import "./globals.css";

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
  title: "El Zaguán | Parrilla nicaragüense en Granada",
  description:
    "Carnes a la parrilla y cocina nicaragüense en una casa colonial a un costado de la Catedral de Granada.",
  openGraph: {
    title: "El Zaguán · Granada, Nicaragua",
    description: "El arte del fuego. El alma de Granada.",
    type: "website",
    locale: "es_NI",
    images: [{ url: "/og.png", width: 1680, height: 945, alt: "El Zaguán · El arte del fuego, el alma de Granada" }],
  },
  twitter: {
    card: "summary_large_image",
    title: "El Zaguán · Granada, Nicaragua",
    description: "El arte del fuego. El alma de Granada.",
    images: ["/og.png"],
  },
};

export default function RootLayout({ children }: Readonly<{ children: React.ReactNode }>) {
  return (
    <html lang="es">
      <body className={[display.variable, sans.variable].join(" ")}>{children}</body>
    </html>
  );
}
