import { useState, useEffect, useCallback } from 'react'
import { BuildingOfficeIcon, MagnifyingGlassIcon, TrashIcon, MapPinIcon } from '@heroicons/react/24/outline'
import { getAdminEmployers, deleteAdminUser } from '../../api/admin'
import { API_BASE_URL } from '../../api/axios'
import Pagination from '../../components/Pagination'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function AdminEmployers() {
  const [employers, setEmployers] = useState([])
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 })
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')
  const [page, setPage] = useState(1)

  const loadEmployers = useCallback(async () => {
    setLoading(true)
    try {
      const res = await getAdminEmployers({ search, page })
      const responseData = res.data?.data || res.data || {}
      if (Array.isArray(responseData)) {
        setEmployers(responseData)
        setMeta({ current_page: 1, last_page: 1, total: responseData.length })
      } else {
        setEmployers(responseData.data || [])
        setMeta({
          current_page: responseData.current_page || 1,
          last_page: responseData.last_page || 1,
          total: responseData.total || 0,
        })
      }
    } catch {
      toast.error('Failed to load employers')
    } finally {
      setLoading(false)
    }
  }, [search, page])

  useEffect(() => {
    const timer = setTimeout(() => loadEmployers(), 300)
    return () => clearTimeout(timer)
  }, [loadEmployers])

  const handleDelete = async (id, name) => {
    if (!window.confirm(`Delete employer "${name}"? This will also remove all their job listings.`)) return
    try {
      await deleteAdminUser(id)
      setEmployers((prev) => prev.filter((e) => e.id !== id))
      toast.success('Employer deleted')
    } catch {
      toast.error('Failed to delete employer')
    }
  }

  return (
    <div className="space-y-5">
      <div>
        <h1 className="page-title">Employers</h1>
        <p className="text-sm text-slate-500 mt-1">
          {loading ? 'Loading...' : `${meta.total} registered employers`}
        </p>
      </div>

      <div className="relative max-w-sm">
        <MagnifyingGlassIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
        <input
          type="text"
          placeholder="Search employers..."
          value={search}
          onChange={(e) => { setSearch(e.target.value); setPage(1) }}
          className="input-field pl-9"
        />
      </div>

      {loading ? (
        <div className="flex justify-center py-16">
          <Spinner />
        </div>
      ) : employers.length === 0 ? (
        <div className="card text-center py-16">
          <BuildingOfficeIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
          <p className="text-slate-500 font-medium">No employers found</p>
        </div>
      ) : (
        <>
          <div className="table-wrapper">
            <table className="table">
              <thead>
                <tr>
                  <th>Company</th>
                  <th className="hidden sm:table-cell">Contact</th>
                  <th className="hidden md:table-cell">Location</th>
                  <th className="hidden lg:table-cell">Jobs Posted</th>
                  <th className="hidden lg:table-cell">Joined</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                {employers.map((emp) => {
                  const logoSrc = emp.logo ? `${API_BASE_URL}/${emp.logo}` : null
                  return (
                    <tr key={emp.id}>
                      <td>
                        <div className="flex items-center gap-3">
                          <div className="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                            {logoSrc ? (
                              <img src={logoSrc} alt={emp.cname} className="w-full h-full object-cover" />
                            ) : (
                              <BuildingOfficeIcon className="h-5 w-5 text-slate-400" />
                            )}
                          </div>
                          <div>
                            <p className="font-medium text-slate-800 text-sm">{emp.cname || emp.name}</p>
                            {emp.industry && (
                              <p className="text-xs text-slate-400">{emp.industry}</p>
                            )}
                          </div>
                        </div>
                      </td>
                      <td className="hidden sm:table-cell">
                        <div>
                          {emp.email && <p className="text-sm text-slate-600 truncate max-w-[150px]">{emp.email}</p>}
                          {emp.mobile && <p className="text-xs text-slate-400">{emp.mobile}</p>}
                        </div>
                      </td>
                      <td className="hidden md:table-cell">
                        <span className="text-sm text-slate-600 flex items-center gap-1">
                          <MapPinIcon className="h-3.5 w-3.5 text-slate-400" />
                          {[emp.city, emp.state].filter(Boolean).join(', ') || '—'}
                        </span>
                      </td>
                      <td className="hidden lg:table-cell">
                        <span className="font-medium text-slate-700">
                          {emp.jobs_count || 0}
                        </span>
                      </td>
                      <td className="hidden lg:table-cell">
                        <span className="text-sm text-slate-600">
                          {emp.created_at ? new Date(emp.created_at).toLocaleDateString('en-IN') : '—'}
                        </span>
                      </td>
                      <td>
                        <button
                          onClick={() => handleDelete(emp.id, emp.cname || emp.name)}
                          className="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                          title="Delete"
                        >
                          <TrashIcon className="h-4 w-4" />
                        </button>
                      </td>
                    </tr>
                  )
                })}
              </tbody>
            </table>
          </div>

          <Pagination
            currentPage={meta.current_page}
            lastPage={meta.last_page}
            onPageChange={setPage}
          />
        </>
      )}
    </div>
  )
}
