'use client'

import PetForm from '@/components/pet/PetForm'
import { useRouter } from 'next/navigation'
import { usePets } from '@/lib/hooks/usePets'

export default function EditPetPage({ params }: { params: { id: string } }) {
  const router = useRouter()
  const { pet } = usePets(params.id)

  return (
    <div className="p-6 max-w-xl mx-auto">
      <h1 className="text-2xl font-bold mb-6">Edit Pet</h1>
      {pet && <PetForm initialValues={pet} petId={params.id} onSuccess={() => router.push(`/pets/${params.id}`)} />}
    </div>
  )
}

