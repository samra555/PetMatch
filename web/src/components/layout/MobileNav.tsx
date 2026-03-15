'use client'

import Link from 'next/link'
import { usePathname } from 'next/navigation'
import { cn } from '@/lib/utils/cn'

const tabs = [
  { href: '/discover', icon: '🔥' },
  { href: '/matches',  icon: '💞' },
  { href: '/chat',     icon: '💬' },
  { href: '/pets',     icon: '🐾' },
  { href: '/profile',  icon: '👤' },
]

export default function MobileNav() {
  const pathname = usePathname()

  return (
    <nav className="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t flex justify-around py-2 z-10">
      {tabs.map(tab => (
        <Link key={tab.href} href={tab.href}
          className={cn('text-2xl p-2 rounded-xl transition', pathname.startsWith(tab.href) ? 'bg-primary/10' : '')}>
          {tab.icon}
        </Link>
      ))}
    </nav>
  )
}

