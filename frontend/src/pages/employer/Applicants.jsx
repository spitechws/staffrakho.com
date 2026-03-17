import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import {
  UsersIcon,
  MagnifyingGlassIcon,
  MapPinIcon,
  DocumentArrowDownIcon,
} from '@heroicons/react/24/outline'
import { getApplicants } from '../../api/employer'
import { API_BASE_URL } from '../../api/axios'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

const statusBadge = {
  applied: 'badge-gray',
  shortlisted: 'badge-green',
  rejected: 'badge-red',
  hired: 'badge-blue',
  interview: 'badge-yellow',
}

export default function Applicants() {
  const [applicants, setApplicants] = useState([])
  const [filtered, setFiltered] = useState([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')

  useEffect(() => {
    getApplicants()
      .then((res) => {
        const data = res.data?.data || res.data || []
        setApplicants(data)
        setFiltered(data)
      })
      .catch(() => toast.error('Failed to load applicants'))
      .finally(() => setLoading(false))
  }, [])

  useEffect(() => {
    if (!search.trim()) {
      setFiltered(applicants)
      return
    }
    const q = search.toLowerCase()
    setFiltered(
      applicants.filter(
        (a) =>
          (a.name || a.seeker_name || '').toLowerCase().includes(q) ||
          (a.job_title || a.title || '').toLowerCase().includes(q) ||
          (a.email || '').toLowerCase().includes(q)
      )
    )
  }, [search, applicants])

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
        <h1 className="page-title">Applicants</h1>
        <p className="text-sm text-slate-500 mt-1">{applicants.length} total applicant{applicants.length !== 1 ? 's' : ''}</p>
      </div>

      {/* Search */}
      <div className="relative max-w-sm">
        <MagnifyingGlassIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
        <input
          type="text"
          placeholder="Search applicants..."
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          className="input-field pl-9"
        />
      </div>

      {filtered.length === 0 ? (
        <div className="card text-center py-16">
          <UsersIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
          <p className="text-slate-500 font-medium">
            {search ? 'No applicants match your search' : 'No applicants yet'}
          </p>
          {!search && (
            <p className="text-slate-400 text-sm mt-1">
              Post jobs to start receiving applications
            </p>
          )}
        </div>
      ) : (
        <div className="space-y-3">
          {filtered.map((app) => {
            const photoSrc = app.photo ? `${API_BASE_URL}/${app.photo}` : null
            const status = app.status || 'applied'

            return (
              <div key={app.id} className="card hover:border-slate-300 transition-colors">
                <div className="flex items-start gap-4">
                  {/* Avatar */}
                  <div className="w-11 h-11 rounded-full border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                    {photoSrc ? (
                      <img src={photoSrc} alt={app.name} className="w-full h-full object-cover" />
                    ) : (
                      <span className="text-slate-500 font-semibold text-sm">
                        {(app.name || app.seeker_name || 'U').charAt(0).toUpperCase()}
                      </span>
                    )}
                  </div>

                  {/* Details */}
                  <div className="flex-1 min-w-0">
                    <div className="flex items-start justify-between gap-3">
                      <div>
                        <p className="font-semibold text-slate-800 text-sm">
                          {app.name || app.seeker_name}
                        </p>
                        <p className="text-xs text-sky-600 mt-0.5">
                          Applied for: {app.job_title || app.title}
                        </p>
                      </div>
                      <span className={`badge text-xs capitalize flex-shrink-0 ${statusBadge[status] || 'badge-gray'}`}>
                        {status}
                      </span>
                    </div>

                    <div className="flex flex-wrap items-center gap-3 mt-2 text-xs text-slate-500">
                      {(app.city || app.state) && (
                        <span className="flex items-center gap-1">
                          <MapPinIcon className="h-3.5 w-3.5" />
                          {[app.city, app.state].filter(Boolean).join(', ')}
                        </span>
                      )}
                      {app.education && (
                        <span>{app.education}</span>
                      )}
                      {app.experience && (
                        <span>{app.experience} exp</span>
                      )}
                      {app.applied_at && (
                        <span>Applied {new Date(app.applied_at).toLocaleDateString('en-IN')}</span>
                      )}
                    </div>
                  </div>
                </div>

                {/* Actions */}
                <div className="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
                  {app.resume && (
                    <a
                      href={`${API_BASE_URL}/${app.resume}`}
                      target="_blank"
                      rel="noreferrer"
                      className="flex items-center gap-1.5 text-xs text-sky-600 hover:text-sky-700 border border-sky-200 rounded-lg px-3 py-1.5 hover:bg-sky-50 transition-colors"
                    >
                      <DocumentArrowDownIcon className="h-3.5 w-3.5" />
                      View Resume
                    </a>
                  )}
                  <Link
                    to="/employer/messages"
                    state={{ seekerId: app.seeker_id || app.user_id }}
                    className="flex items-center gap-1.5 text-xs text-slate-600 border border-slate-200 rounded-lg px-3 py-1.5 hover:bg-slate-50 transition-colors"
                  >
                    Message
                  </Link>
                </div>
              </div>
            )
          })}
        </div>
      )}
    </div>
  )
}
