import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import {
  PlusIcon,
  PencilIcon,
  TrashIcon,
  EyeIcon,
  BriefcaseIcon,
  CheckCircleIcon,
  XCircleIcon,
} from '@heroicons/react/24/outline'
import { getEmployerJobs, deleteJob, updateJobStatus } from '../../api/employer'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

const jobTypeBadge = {
  'full-time': 'badge-blue',
  'part-time': 'badge-yellow',
  'contract': 'badge-purple',
  'freelance': 'badge-purple',
  'internship': 'badge-green',
}

export default function EmployerJobs() {
  const [jobs, setJobs] = useState([])
  const [loading, setLoading] = useState(true)
  const [togglingId, setTogglingId] = useState(null)

  useEffect(() => {
    loadJobs()
  }, [])

  const loadJobs = () => {
    setLoading(true)
    getEmployerJobs()
      .then((res) => setJobs(res.data?.data || res.data || []))
      .catch(() => toast.error('Failed to load jobs'))
      .finally(() => setLoading(false))
  }

  const handleToggleStatus = async (job) => {
    setTogglingId(job.id)
    const newStatus = job.status == 1 ? 0 : 1
    try {
      await updateJobStatus(job.id, { status: newStatus })
      setJobs((prev) =>
        prev.map((j) => (j.id === job.id ? { ...j, status: newStatus } : j))
      )
      toast.success(`Job ${newStatus == 1 ? 'activated' : 'deactivated'}`)
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to update status')
    } finally {
      setTogglingId(null)
    }
  }

  const handleDelete = async (id) => {
    if (!window.confirm('Are you sure you want to delete this job?')) return
    try {
      await deleteJob(id)
      setJobs((prev) => prev.filter((j) => j.id !== id))
      toast.success('Job deleted')
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to delete job')
    }
  }

  if (loading) {
    return (
      <div className="flex justify-center py-16">
        <Spinner />
      </div>
    )
  }

  return (
    <div className="space-y-5">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="page-title">Manage Jobs</h1>
          <p className="text-sm text-slate-500 mt-1">{jobs.length} job{jobs.length !== 1 ? 's' : ''} posted</p>
        </div>
        <Link to="/employer/jobs/new" className="btn-primary flex items-center gap-2 text-sm">
          <PlusIcon className="h-4 w-4" />
          Post Job
        </Link>
      </div>

      {jobs.length === 0 ? (
        <div className="card text-center py-16">
          <BriefcaseIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
          <p className="text-slate-500 font-medium">No jobs posted yet</p>
          <p className="text-slate-400 text-sm mt-1">Create your first job listing to start finding candidates</p>
          <Link to="/employer/jobs/new" className="btn-primary mt-4 inline-block">
            Post First Job
          </Link>
        </div>
      ) : (
        <div className="table-wrapper">
          <table className="table">
            <thead>
              <tr>
                <th>Job Title</th>
                <th className="hidden sm:table-cell">Type</th>
                <th className="hidden md:table-cell">Location</th>
                <th className="hidden lg:table-cell">Applicants</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {jobs.map((job) => {
                const typeKey = (job.job_type || job.type || '').toLowerCase().replace(' ', '-')
                const badgeClass = jobTypeBadge[typeKey] || 'badge-gray'

                return (
                  <tr key={job.id}>
                    <td>
                      <div>
                        <p className="font-medium text-slate-800 text-sm">{job.title}</p>
                        <p className="text-xs text-slate-400 mt-0.5">
                          Posted {new Date(job.created_at).toLocaleDateString('en-IN')}
                        </p>
                      </div>
                    </td>
                    <td className="hidden sm:table-cell">
                      {typeKey && (
                        <span className={`badge text-xs ${badgeClass}`}>
                          {job.job_type || job.type}
                        </span>
                      )}
                    </td>
                    <td className="hidden md:table-cell">
                      <span className="text-slate-600 text-sm">
                        {[job.city, job.state].filter(Boolean).join(', ') || '—'}
                      </span>
                    </td>
                    <td className="hidden lg:table-cell">
                      <span className="font-medium text-slate-700">
                        {job.applicants_count || 0}
                      </span>
                    </td>
                    <td>
                      <button
                        onClick={() => handleToggleStatus(job)}
                        disabled={togglingId === job.id}
                        className={`flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full transition-colors ${
                          job.status == 1
                            ? 'bg-green-100 text-green-700 hover:bg-green-200'
                            : 'bg-slate-100 text-slate-500 hover:bg-slate-200'
                        }`}
                      >
                        {togglingId === job.id ? (
                          <Spinner size="sm" />
                        ) : job.status == 1 ? (
                          <CheckCircleIcon className="h-3.5 w-3.5" />
                        ) : (
                          <XCircleIcon className="h-3.5 w-3.5" />
                        )}
                        {job.status == 1 ? 'Active' : 'Inactive'}
                      </button>
                    </td>
                    <td>
                      <div className="flex items-center gap-1.5">
                        <Link
                          to={`/jobs/${job.id}`}
                          target="_blank"
                          className="p-1.5 text-slate-400 hover:text-sky-600 hover:bg-sky-50 rounded-lg transition-colors"
                          title="View"
                        >
                          <EyeIcon className="h-4 w-4" />
                        </Link>
                        <Link
                          to={`/employer/jobs/${job.id}/edit`}
                          className="p-1.5 text-slate-400 hover:text-sky-600 hover:bg-sky-50 rounded-lg transition-colors"
                          title="Edit"
                        >
                          <PencilIcon className="h-4 w-4" />
                        </Link>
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
                )
              })}
            </tbody>
          </table>
        </div>
      )}
    </div>
  )
}
