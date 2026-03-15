'use client'

import Link from 'next/link'
import { usePathname } from 'next/navigation'
import { cn } from '@/lib/utils/cn'

const links = [
  { href: '/discover',      label: 'Discover',       icon: '🔥' },
  { href: '/matches',       label: 'Matches',         icon: '💞' },
  { href: '/chat',          label: 'Chat',            icon: '💬' },
  { href: '/pets',          label: 'My Pets',         icon: '🐾' },
  { href: '/notifications', label: 'Notifications',   icon: '🔔' },
  { href: '/search',        label: 'Search',          icon: '🔍' },
  { href: '/profile',       label: 'Profile',         icon: '👤' },
]

export default function Sidebar() {
  const pathname = usePathname()

  return (
    <aside className="hidden md:flex flex-col w-64 bg-white border-r h-full p-4">
      <div className="text-2xl font-bold mb-8 px-2">🐾 PetMatch</div>
      <nav className="space-y-1">
        {links.map(link => (
          <Link key={link.href} href={link.href}
            className={cn(
              'flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition',
              pathname.startsWith(link.href) ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50'
            )}>
            <span className="text-xl">{link.icon}</span>
            {link.label}
          </Link>
        ))}
      </nav>
    </aside>
  )
}

