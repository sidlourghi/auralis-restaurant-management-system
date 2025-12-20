import type React from "react"
import type { Metadata } from "next"
import "../styles/globale.css"

export const metadata: Metadata = {
  title: "Auralis POS",
  description: "Point of Sale system for Auralis",
  generator: "v0.dev",
}

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode
}>) {
  return (
    <html lang="en" suppressHydrationWarning>
      <body className="min-h-screen bg-background text-foreground">{children}</body>
    </html>
  )
}
