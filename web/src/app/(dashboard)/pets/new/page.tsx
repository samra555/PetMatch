'use client'

import PetForm from '@/components/pet/PetForm'
import { useRouter } from 'next/navigation'

export default function NewPetPage() {
  const router = useRouter()

  return (
    <div className="p-6 max-w-xl mx-auto">
      <h1 className="text-2xl font-bold mb-6">Add New Pet</h1>
      <PetForm onSuccess={() => router.push('/pets')} />
    </div>
  )
}

