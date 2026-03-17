import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import { BriefcaseIcon, MapPinIcon, CurrencyRupeeIcon, CalendarIcon } from '@heroicons/react/24/outline'
import { getAppliedJobs } from '../../api/seeker'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

const statusBadge = {
  applied: 'badge-gray',
  shortlisted: 'badge-green',
  rejected: 'badge-red',
  hired: 'badge-blue',
  interview: 'badge-yellow',
}

export default function AppliedJobs() {
  const [jobs, setJobs] = useState([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    getAppliedJobs()
      .then((res) => setJobs(res.data?.data || res.data || []))
      .catch(() => toast.error('Failed to load applied jobs'))
      .finally(() => setLoading(false))
  }, [])

  if (loading) {
    return (
      <div className="flex justify-center py-16">
        <Spinner />
      </div>
    )
  }

  return (
    <div className="space-y-5">
      <div>
        <h1 className="page-title">Applied Jobs</h1>
        <p className="text-sm text-slate-500 mt-1">{jobs.length} application{jobs.length !== 1 ? 's' : ''}</p>
      </div>

      {jobs.length === 0 ? (
        <div className="card text-center py-16">
          <BriefcaseIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
          <p className="text-slate-500 font-medium">No applications yet</p>
          <p className="text-slate-400 text-sm mt-1">Start applying to jobs to see them here</p>
          <Link to="/jobs" className="btn-primary mt-4 inline-block">
            Browse Jobs
          </Link>
        </div>
      ) : (
        <div className="space-y-3">
          {jobs.map((item) => {
            const job = item.job || item
            const appliedDate = item.created_at || item.applied_at
            const status = item.status || 'applied'

            return (
              <div key={item.id} className="card hover:border-slate-300 transition-colors">
                <div className="flex items-start justify-between gap-4">
                  <div className="flex-1 min-w-0">
                    <div className="flex items-start gap-3">
                      <div className="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0">
                        <BriefcaseIcon className="h-5 w-5 text-slate-400" />
                      </div>
                      <div className="flex-1 min-w-0">
                        <Link
                          to={`/jobs/${job.id}`}
                          className="font-semibold text-slate-800 hover:text-sky-600 text-sm transition-colors"
                        >
                          {job.title || job.job_title}
                        </Link>
                        <p className="text-xs text-slate-500 mt-0.5">
                          {job.company_name || job.employer_name}
                        </p>
                        <div className="flex flex-wrap items-center gap-3 mt-2 text-xs text-slate-500">
                          {(job.city || job.state) && (
                            <span className="flex items-center gap-1">
                              <MapPinIcon className="h-3.5 w-3.5" />
                              {[job.city, job.state].filter(Boolean).join(', ')}
                            </span>
                          )}
                          {(job.salary || job.salary_range) && (
                            <span className="flex items-center gap-1">
                              <CurrencyRupeeIcon className="h-3.5 w-3.5" />
                              {job.salary || job.salary_range}
                            </span>
                          )}
                          {appliedDate && (
                            <span className="flex items-center gap-1">
                              <CalendarIcon className="h-3.5 w-3.5" />
                              Applied {new Date(appliedDate).toLocaleDateString('en-IN')}
                            </span>
                          )}
                        </div>
                      </div>
                    </div>
                  </div>
                  <div className="flex-shrink-0">
                    <span className={`badge text-xs capitalize ${statusBadge[status] || 'badge-gray'}`}>
                      {status}
                    </span>
                  </div>
                </div>
              </div>
            )
          })}
        </div>
      )}
    </div>
  )
}
