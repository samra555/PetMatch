export default function AdminLayout({ children }: { children: React.ReactNode }) {
  return (
    <div className="min-h-screen bg-gray-50">
      <header className="bg-white border-b px-6 py-4">
        <h1 className="font-bold text-lg">🐾 PetMatch Admin</h1>
      </header>
      <main className="p-6">{children}</main>
    </div>
  )
}

