'use client'

// TODO: integrate with Leaflet or Google Maps
export default function PetMap({ latitude, longitude }: { latitude: number; longitude: number }) {
  return (
    <div className="w-full h-64 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400">
      <span>🗺️ Map ({latitude.toFixed(4)}, {longitude.toFixed(4)})</span>
    </div>
  )
}

