import { useState, useEffect, useCallback } from 'react'
import {
  BriefcaseIcon,
  MagnifyingGlassIcon,
  TrashIcon,
  StarIcon,
} from '@heroicons/react/24/outline'
import { StarIcon as StarSolid } from '@heroicons/react/24/solid'
import { getAdminJobs, deleteAdminJob, featureJob } from '../../api/admin'
import Pagination from '../../components/Pagination'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function AdminJobs() {
  const [jobs, setJobs] = useState([])
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 })
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')
  const [page, setPage] = useState(1)
  const [featuringId, setFeaturingId] = useState(null)

  const loadJobs = useCallback(async () => {
    setLoading(true)
    try {
      const res = await getAdminJobs({ search, page })
      const responseData = res.data?.data || res.data || {}
      if (Array.isArray(responseData)) {
        setJobs(responseData)
        setMeta({ current_page: 1, last_page: 1, total: responseData.length })
      } else {
        setJobs(responseData.data || [])
        setMeta({
          current_page: responseData.current_page || 1,
          last_page: responseData.last_page || 1,
          total: responseData.total || 0,
        })
      }
    } catch {
      toast.error('Failed to load jobs')
    } finally {
      setLoading(false)
    }
  }, [search, page])

  useEffect(() => {
    const timer = setTimeout(() => loadJobs(), 300)
    return () => clearTimeout(timer)
  }, [loadJobs])

  const handleFeature = async (job) => {
    setFeaturingId(job.id)
    try {
      await featureJob(job.id)
      setJobs((prev) =>
        prev.map((j) =>
          j.id === job.id ? { ...j, is_featured: j.is_featured == 1 ? 0 : 1 } : j
        )
      )
      toast.success(job.is_featured == 1 ? 'Removed from featured' : 'Job featured')
    } catch {
      toast.error('Failed to update feature status')
    } finally {
      setFeaturingId(null)
    }
  }

  const handleDelete = async (id) => {
    if (!window.confirm('Delete this job permanently?')) return
    try {
      await deleteAdminJob(id)
      setJobs((prev) => prev.filter((j) => j.id !== id))
      toast.success('Job deleted')
    } catch {
      toast.error('Failed to delete job')
    }
  }

  return (
    <div className="space-y-5">
      <div>
        <h1 className="page-title">Jobs Management</h1>
        <p className="text-sm text-slate-500 mt-1">
          {loading ? 'Loading...' : `${meta.total} total jobs`}
        </p>
      </div>

      {/* Search */}
      <div className="relative max-w-sm">
        <MagnifyingGlassIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
        <input
          type="text"
          placeholder="Search jobs..."
          value={search}
          onChange={(e) => { setSearch(e.target.value); setPage(1) }}
          className="input-field pl-9"
        />
      </div>

      {loading ? (
        <div className="flex justify-center py-16">
          <Spinner />
        </div>
      ) : jobs.length === 0 ? (
        <div className="card text-center py-16">
          <BriefcaseIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
          <p className="text-slate-500 font-medium">No jobs found</p>
        </div>
      ) : (
        <>
          <div className="table-wrapper">
            <table className="table">
              <thead>
                <tr>
                  <th>Job Title</th>
                  <th className="hidden sm:table-cell">Company</th>
                  <th className="hidden md:table-cell">Type</th>
                  <th className="hidden lg:table-cell">Posted</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                {jobs.map((job) => (
                  <tr key={job.id}>
                    <td>
                      <div className="flex items-center gap-2">
                        {job.is_featured == 1 && (
                          <StarSolid className="h-3.5 w-3.5 text-amber-400 flex-shrink-0" />
                        )}
                        <div>
                          <p className="font-medium text-slate-800 text-sm">{job.title}</p>
                          <p className="text-xs text-slate-400 sm:hidden">
                            {job.company_name || job.employer_name}
                          </p>
                        </div>
                      </div>
                    </td>
                    <td className="hidden sm:table-cell">
                      <span className="text-sm text-slate-600">
                        {job.company_name || job.employer_name || '—'}
                      </span>
                    </td>
                    <td className="hidden md:table-cell">
                      <span className="text-sm text-slate-600">
                        {job.job_type || job.type || '—'}
                      </span>
                    </td>
                    <td className="hidden lg:table-cell">
                      <span className="text-sm text-slate-600">
                        {job.created_at ? new Date(job.created_at).toLocaleDateString('en-IN') : '—'}
                      </span>
                    </td>
                    <td>
                      <span className={`badge text-xs ${job.status == 1 ? 'badge-green' : 'badge-gray'}`}>
                        {job.status == 1 ? 'Active' : 'Inactive'}
                      </span>
                    </td>
                    <td>
                      <div className="flex items-center gap-1.5">
                        <button
                          onClick={() => handleFeature(job)}
                          disabled={featuringId === job.id}
                          className={`p-1.5 rounded-lg transition-colors ${
                            job.is_featured == 1
                              ? 'text-amber-500 hover:bg-amber-50'
                              : 'text-slate-400 hover:text-amber-500 hover:bg-amber-50'
                          }`}
                          title={job.is_featured == 1 ? 'Remove from featured' : 'Mark as featured'}
                        >
                          {featuringId === job.id ? (
                            <Spinner size="sm" />
                          ) : (
                            <StarIcon className="h-4 w-4" />
                          )}
                        </button>
                        <button
                          onClick={() => handleDelete(job.id)}
                          className="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                          title="Delete"
                        >
                          <TrashIcon className="h-4 w-4" />
                        </button>
                      </div>
                    </td>
                  </tr>
                ))}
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
