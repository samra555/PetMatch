'use client'

export default function AdminReportsPage() {
  // TODO: fetch reports
  const reports: any[] = []

  return (
    <div>
      <h1 className="text-2xl font-bold mb-6">Reports</h1>
      <div className="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table className="w-full">
          <thead className="bg-gray-50 text-left text-sm text-gray-500">
            <tr>
              <th className="px-4 py-3">Type</th>
              <th className="px-4 py-3">Reason</th>
              <th className="px-4 py-3">Status</th>
              <th className="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody>
            {reports.map(r => (
              <tr key={r.id} className="border-t">
                <td className="px-4 py-3">{r.target_type}</td>
                <td className="px-4 py-3">{r.reason}</td>
                <td className="px-4 py-3"><span className="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-lg text-xs">{r.status}</span></td>
                <td className="px-4 py-3"><button className="text-primary text-sm font-medium">Resolve</button></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}

