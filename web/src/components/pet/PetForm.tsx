'use client'

import { useState } from 'react'
import { Pet } from '@/types'
import api from '@/lib/api/generated'

interface PetFormProps {
  initialValues?: Partial<Pet>
  petId?: string
  onSuccess: () => void
}

export default function PetForm({ initialValues = {}, petId, onSuccess }: PetFormProps) {
  const [form, setForm] = useState({
    name:        initialValues.name        ?? '',
    species:     initialValues.species     ?? 'dog',
    breed:       initialValues.breed       ?? '',
    gender:      initialValues.gender      ?? 'male',
    age_months:  initialValues.age_months  ?? 0,
    description: initialValues.description ?? '',
  })
  const [isLoading, setLoading] = useState(false)
  const [error, setError]       = useState<string | null>(null)

  const set = (key: string) =>
    (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>) =>
      setForm(f => ({ ...f, [key]: e.target.value }))

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setError(null)
    try {
      if (petId) {
        await api.patch(`/pets/${petId}`, form)
      } else {
        await api.post('/pets', form)
      }
      onSuccess()
    } catch (err: any) {
      setError(err?.response?.data?.message ?? 'Что-то пошло не так')
    } finally {
      setLoading(false)
    }
  }

  const inputClass = 'w-full border border-gray-200 rounded-xl px-4 py-3 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary'

  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      {error && (
        <div className="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-sm">
          {error}
        </div>
      )}

      <div>
        <label className="text-sm font-medium text-gray-700 mb-1 block">Имя питомца</label>
        <input placeholder="Например: Барсик" value={form.name} onChange={set('name')} required
          className={inputClass} />
      </div>

      <div className="grid grid-cols-2 gap-3">
        <div>
          <label className="text-sm font-medium text-gray-700 mb-1 block">Вид</label>
          <select value={form.species} onChange={set('species')} className={inputClass}>
            <option value="dog">🐕 Собака</option>
            <option value="cat">🐈 Кошка</option>
            <option value="bird">🐦 Птица</option>
            <option value="rabbit">🐇 Кролик</option>
            <option value="other">Другое</option>
          </select>
        </div>
        <div>
          <label className="text-sm font-medium text-gray-700 mb-1 block">Пол</label>
          <select value={form.gender} onChange={set('gender')} className={inputClass}>
            <option value="male">Мальчик</option>
            <option value="female">Девочка</option>
          </select>
        </div>
      </div>

      <div>
        <label className="text-sm font-medium text-gray-700 mb-1 block">Порода</label>
        <input placeholder="Лабрадор, Мейн-кун..." value={form.breed} onChange={set('breed')}
          className={inputClass} />
      </div>

      <div>
        <label className="text-sm font-medium text-gray-700 mb-1 block">Возраст (месяцев)</label>
        <input type="number" min={0} max={240} value={form.age_months} onChange={set('age_months')}
          className={inputClass} />
      </div>

      <div>
        <label className="text-sm font-medium text-gray-700 mb-1 block">Описание</label>
        <textarea placeholder="Расскажи о своём питомце..." value={form.description}
          onChange={set('description')} rows={4} className={inputClass} />
      </div>

      <button type="submit" disabled={isLoading}
        className="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-dark transition disabled:opacity-50">
        {isLoading ? 'Сохраняем...' : petId ? 'Сохранить изменения' : 'Добавить питомца'}
      </button>
    </form>
  )
}
