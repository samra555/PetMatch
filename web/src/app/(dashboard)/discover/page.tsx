'use client'

import SwipeCard from '@/components/pet/SwipeCard'
import { useDiscover } from '@/lib/hooks/useDiscover'

export default function DiscoverPage() {
  const { currentPet, isLoading, error, matchResult, swipe, clearMatch } = useDiscover()

  if (isLoading) {
    return (
      <div className="flex items-center justify-center h-full">
        <div className="text-center">
          <p className="text-5xl mb-4 animate-bounce">🐾</p>
          <p className="text-gray-400 animate-pulse">Ищем питомцев...</p>
        </div>
      </div>
    )
  }

  if (error) {
    return (
      <div className="flex flex-col items-center justify-center h-full text-center p-6">
        <p className="text-5xl mb-4">⚠️</p>
        <h2 className="text-lg font-semibold mb-2">Ошибка загрузки</h2>
        <p className="text-gray-500 text-sm">{error}</p>
      </div>
    )
  }

  if (!currentPet) {
    return (
      <div className="flex flex-col items-center justify-center h-full text-center p-6">
        <p className="text-6xl mb-4">🐾</p>
        <h2 className="text-xl font-bold mb-2">Питомцы закончились</h2>
        <p className="text-gray-500 text-sm">Загляни позже — появятся новые!</p>
      </div>
    )
  }

  return (
    <div className="flex flex-col items-center justify-center h-full p-6 gap-4">
      <h1 className="text-2xl font-bold self-start">Знакомства 🔥</h1>
      <SwipeCard pet={currentPet} onSwipe={swipe} />

      {/* Баннер совпадения */}
      {matchResult && (
        <div className="fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4"
          onClick={clearMatch}>
          <div className="bg-white rounded-3xl p-8 text-center shadow-2xl max-w-sm w-full"
            onClick={e => e.stopPropagation()}>
            <p className="text-6xl mb-4">🎉</p>
            <h2 className="text-2xl font-bold mb-2">Это совпадение!</h2>
            <p className="text-gray-500 mb-6">Вы понравились друг другу</p>
            <button onClick={clearMatch}
              className="w-full py-3 bg-primary text-white rounded-xl font-semibold hover:bg-primary-dark transition">
              Отлично!
            </button>
          </div>
        </div>
      )}
    </div>
  )
}
