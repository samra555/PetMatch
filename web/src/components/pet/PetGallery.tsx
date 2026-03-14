'use client'

import Image from 'next/image'

export default function PetGallery({ petId }: { petId: string }) {
  // TODO: fetch photos from API
  const photos: string[] = []

  return (
    <div className="grid grid-cols-3 gap-2">
      {photos.map((url, i) => (
        <div key={i} className="relative h-32 bg-gray-100 rounded-xl overflow-hidden">
          <Image src={url} alt="" fill className="object-cover" />
        </div>
      ))}
      {photos.length === 0 && (
        <div className="col-span-3 h-48 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400">
          No photos yet
        </div>
      )}
    </div>
  )
}

