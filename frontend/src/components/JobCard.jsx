import { Link } from 'react-router-dom'
import {
  MapPinIcon,
  CurrencyRupeeIcon,
  ClockIcon,
  BuildingOfficeIcon,
} from '@heroicons/react/24/outline'
import { API_BASE_URL } from '../api/axios'

const jobTypeBadge = {
  'full-time': 'badge-blue',
  'fulltime': 'badge-blue',
  'part-time': 'badge-yellow',
  'parttime': 'badge-yellow',
  'contract': 'badge-purple',
  'freelance': 'badge-purple',
  'internship': 'badge-green',
  'remote': 'badge-gray',
}

const jobTypeLabel = {
  'full-time': 'Full-Time',
  'fulltime': 'Full-Time',
  'part-time': 'Part-Time',
  'parttime': 'Part-Time',
  'contract': 'Contract',
  'freelance': 'Freelance',
  'internship': 'Internship',
  'remote': 'Remote',
}

export default function JobCard({ job, showCompany = true }) {
  const typeKey = (job.job_type || job.type || '').toLowerCase().replace(' ', '-')
  const badgeClass = jobTypeBadge[typeKey] || 'badge-gray'
  const typeLabel = jobTypeLabel[typeKey] || job.job_type || job.type || ''

  const logoSrc = job.company_logo
    ? `${API_BASE_URL}/${job.company_logo}`
    : null

  return (
    <Link
      to={`/jobs/${job.id}`}
      className="card block hover:border-sky-200 hover:shadow-sm transition-all duration-200 group"
    >
      <div className="flex items-start gap-3">
        {/* Company logo */}
        <div className="flex-shrink-0 w-12 h-12 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden">
          {logoSrc ? (
            <img
              src={logoSrc}
              alt={job.company_name || 'Company'}
              className="w-full h-full object-cover"
            />
          ) : (
            <BuildingOfficeIcon className="h-6 w-6 text-slate-400" />
          )}
        </div>

        <div className="flex-1 min-w-0">
          {/* Title + badge */}
          <div className="flex items-start justify-between gap-2 mb-1">
            <h3 className="font-semibold text-slate-800 group-hover:text-sky-700 transition-colors line-clamp-2 text-sm leading-snug">
              {job.title || job.job_title}
            </h3>
            {typeLabel && (
              <span className={`${badgeClass} flex-shrink-0 text-xs`}>
                {typeLabel}
              </span>
            )}
          </div>

          {/* Company */}
          {showCompany && (job.company_name || job.employer_name) && (
            <p className="text-xs text-slate-500 mb-2 flex items-center gap-1">
              <BuildingOfficeIcon className="h-3.5 w-3.5" />
              {job.company_name || job.employer_name}
            </p>
          )}

          {/* Meta */}
          <div className="flex flex-wrap items-center gap-3 text-xs text-slate-500">
            {(job.state || job.city) && (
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
            {job.experience && (
              <span className="flex items-center gap-1">
                <ClockIcon className="h-3.5 w-3.5" />
                {job.experience}
              </span>
            )}
          </div>
        </div>
      </div>

      {/* Featured badge */}
      {job.is_featured == 1 && (
        <div className="mt-3 pt-3 border-t border-slate-100 flex">
          <span className="badge bg-amber-100 text-amber-700 text-xs">Featured</span>
        </div>
      )}
    </Link>
  )
}
