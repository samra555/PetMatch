'use client'

import { useMatches } from '@/lib/hooks/useMatches'
import Link from 'next/link'

export default function MatchesPage() {
  const { matches, isLoading } = useMatches()

  return (
    <div className="p-6">
      <h1 className="text-2xl font-bold mb-6">Matches 💞</h1>
      {isLoading ? <p>Loading...</p> : (
        <div className="grid grid-cols-2 gap-4">
          {matches.map(match => (
            <Link key={match.id} href={`/chat/${match.conversation_id}`}
              className="bg-white rounded-2xl p-4 shadow-sm hover:shadow-md transition">
              <p className="font-semibold">{match.pet_name}</p>
              <p className="text-sm text-gray-500">Matched {match.matched_at}</p>
            </Link>
          ))}
        </div>
      )}
    </div>
  )
}

