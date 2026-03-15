import type { NextConfig } from 'next'

const nextConfig: NextConfig = {
  // Включает standalone-режим: в Docker-образ попадает только server.js + минимальный node_modules
  output: 'standalone',
  images: {
    domains: ['localhost', 's3.amazonaws.com'],
  },
  async rewrites() {
    return [
      {
        source: '/api/v1/:path*',
        destination: `${process.env.NEXT_PUBLIC_API_URL}/api/v1/:path*`,
      },
    ]
  },
}

export default nextConfig

