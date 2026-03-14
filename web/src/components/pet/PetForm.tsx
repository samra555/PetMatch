'use client'

import { useState } from 'react'
import { Pet } from '@/types'

interface PetFormProps {
  initialValues?: Partial<Pet>
  petId?: string
  onSuccess: () => void
}

export default function PetForm({ initialValues = {}, petId, onSuccess }: PetFormProps) {
  const [form, setForm] = useState({
    name: initialValues.name ?? '',
    species: initialValues.species ?? 'dog',
    breed: initialValues.breed ?? '',
    gender: initialValues.gender ?? 'male',
    age_months: initialValues.age_months ?? 0,
    description: initialValues.description ?? '',
  })

  const set = (key: string) => (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>) =>
    setForm(f => ({ ...f, [key]: e.target.value }))

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    // TODO: call API
    onSuccess()
  }

  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      <input placeholder="Pet name" value={form.name} onChange={set('name')} required
        className="w-full border rounded-xl px-4 py-3" />
      <select value={form.species} onChange={set('species')} className="w-full border rounded-xl px-4 py-3">
        {['dog','cat','bird','rabbit','other'].map(s => <option key={s} value={s}>{s}</option>)}
      </select>
      <input placeholder="Breed" value={form.breed} onChange={set('breed')} className="w-full border rounded-xl px-4 py-3" />
      <select value={form.gender} onChange={set('gender')} className="w-full border rounded-xl px-4 py-3">
        <option value="male">Male</option>
        <option value="female">Female</option>
      </select>
      <input type="number" placeholder="Age (months)" value={form.age_months} onChange={set('age_months')}
        className="w-full border rounded-xl px-4 py-3" />
      <textarea placeholder="Description" value={form.description} onChange={set('description')}
        className="w-full border rounded-xl px-4 py-3 h-24" />
      <button type="submit" className="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-dark transition">
        {petId ? 'Save Changes' : 'Create Pet'}
      </button>
    </form>
  )
}

