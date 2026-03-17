import { useState, useEffect, useCallback } from 'react'
import { UsersIcon, MagnifyingGlassIcon, TrashIcon, MapPinIcon } from '@heroicons/react/24/outline'
import { getAdminSeekers, deleteAdminUser } from '../../api/admin'
import { API_BASE_URL } from '../../api/axios'
import Pagination from '../../components/Pagination'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function AdminSeekers() {
  const [seekers, setSeekers] = useState([])
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 })
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')
  const [page, setPage] = useState(1)

  const loadSeekers = useCallback(async () => {
    setLoading(true)
    try {
      const res = await getAdminSeekers({ search, page })
      const responseData = res.data?.data || res.data || {}
      if (Array.isArray(responseData)) {
        setSeekers(responseData)
        setMeta({ current_page: 1, last_page: 1, total: responseData.length })
      } else {
        setSeekers(responseData.data || [])
        setMeta({
          current_page: responseData.current_page || 1,
          last_page: responseData.last_page || 1,
          total: responseData.total || 0,
        })
      }
    } catch {
      toast.error('Failed to load seekers')
    } finally {
      setLoading(false)
    }
  }, [search, page])

  useEffect(() => {
    const timer = setTimeout(() => loadSeekers(), 300)
    return () => clearTimeout(timer)
  }, [loadSeekers])

  const handleDelete = async (id, name) => {
    if (!window.confirm(`Delete account for "${name}"?`)) return
    try {
      await deleteAdminUser(id)
      setSeekers((prev) => prev.filter((s) => s.id !== id))
      toast.success('Seeker deleted')
    } catch {
      toast.error('Failed to delete seeker')
    }
  }

  return (
    <div className="space-y-5">
      <div>
        <h1 className="page-title">Job Seekers</h1>
        <p className="text-sm text-slate-500 mt-1">
          {loading ? 'Loading...' : `${meta.total} registered seekers`}
        </p>
      </div>

      <div className="relative max-w-sm">
        <MagnifyingGlassIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
        <input
          type="text"
          placeholder="Search job seekers..."
          value={search}
          onChange={(e) => { setSearch(e.target.value); setPage(1) }}
          className="input-field pl-9"
        />
      </div>

      {loading ? (
        <div className="flex justify-center py-16">
          <Spinner />
        </div>
      ) : seekers.length === 0 ? (
        <div className="card text-center py-16">
          <UsersIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
          <p className="text-slate-500 font-medium">No job seekers found</p>
        </div>
      ) : (
        <>
          <div className="table-wrapper">
            <table className="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th className="hidden sm:table-cell">Contact</th>
                  <th className="hidden md:table-cell">Location</th>
                  <th className="hidden lg:table-cell">Education</th>
                  <th className="hidden lg:table-cell">Joined</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                {seekers.map((seeker) => {
                  const photoSrc = seeker.photo ? `${API_BASE_URL}/${seeker.photo}` : null
                  return (
                    <tr key={seeker.id}>
                      <td>
                        <div className="flex items-center gap-3">
                          <div className="w-9 h-9 rounded-full border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                            {photoSrc ? (
                              <img src={photoSrc} alt={seeker.name} className="w-full h-full object-cover" />
                            ) : (
                              <span className="text-slate-500 font-semibold text-sm">
                                {(seeker.name || 'U').charAt(0).toUpperCase()}
                              </span>
                            )}
                          </div>
                          <div>
                            <p className="font-medium text-slate-800 text-sm">{seeker.name}</p>
                            {seeker.gender && (
                              <p className="text-xs text-slate-400 capitalize">{seeker.gender}</p>
                            )}
                          </div>
                        </div>
                      </td>
                      <td className="hidden sm:table-cell">
                        <div>
                          {seeker.email && (
                            <p className="text-sm text-slate-600 truncate max-w-[150px]">{seeker.email}</p>
                          )}
                          {seeker.mobile && (
                            <p className="text-xs text-slate-400">{seeker.mobile}</p>
                          )}
                        </div>
                      </td>
                      <td className="hidden md:table-cell">
                        <span className="text-sm text-slate-600 flex items-center gap-1">
                          <MapPinIcon className="h-3.5 w-3.5 text-slate-400" />
                          {[seeker.city, seeker.state].filter(Boolean).join(', ') || '—'}
                        </span>
                      </td>
                      <td className="hidden lg:table-cell">
                        <span className="text-sm text-slate-600">{seeker.education || '—'}</span>
                      </td>
                      <td className="hidden lg:table-cell">
                        <span className="text-sm text-slate-600">
                          {seeker.created_at ? new Date(seeker.created_at).toLocaleDateString('en-IN') : '—'}
                        </span>
                      </td>
                      <td>
                        <button
                          onClick={() => handleDelete(seeker.id, seeker.name)}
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
