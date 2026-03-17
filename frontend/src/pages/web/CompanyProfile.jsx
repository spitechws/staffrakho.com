import { useState, useEffect } from 'react'
import { useParams, Link } from 'react-router-dom'
import {
  BuildingOfficeIcon,
  MapPinIcon,
  GlobeAltIcon,
  PhoneIcon,
  EnvelopeIcon,
} from '@heroicons/react/24/outline'
import { getPublicCompany } from '../../api/jobs'
import { API_BASE_URL } from '../../api/axios'
import JobCard from '../../components/JobCard'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function CompanyProfile() {
  const { id } = useParams()
  const [company, setCompany] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    getPublicCompany(id)
      .then((res) => setCompany(res.data?.data || res.data))
      .catch(() => toast.error('Failed to load company profile'))
      .finally(() => setLoading(false))
  }, [id])

  if (loading) {
    return (
      <div className="flex justify-center items-center py-24">
        <Spinner size="lg" />
      </div>
    )
  }

  if (!company) {
    return (
      <div className="max-w-3xl mx-auto px-4 py-24 text-center">
        <p className="text-slate-500 text-lg">Company not found</p>
        <Link to="/jobs" className="btn-primary mt-4 inline-block">Browse Jobs</Link>
      </div>
    )
  }

  const logoSrc = company.logo ? `${API_BASE_URL}/${company.logo}` : null
  const bannerSrc = company.banner ? `${API_BASE_URL}/${company.banner}` : null
  const jobs = company.jobs || []

  return (
    <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      {/* Banner */}
      <div className="rounded-2xl overflow-hidden border border-slate-200 bg-gradient-to-r from-sky-100 to-blue-100 h-40 sm:h-52 mb-6 relative">
        {bannerSrc ? (
          <img src={bannerSrc} alt="Company banner" className="w-full h-full object-cover" />
        ) : (
          <div className="absolute inset-0 flex items-center justify-center">
            <BuildingOfficeIcon className="h-16 w-16 text-sky-300" />
          </div>
        )}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Left: Company info */}
        <div className="space-y-5">
          <div className="card">
            {/* Logo + Name */}
            <div className="flex flex-col items-center text-center">
              <div className="w-20 h-20 rounded-xl border border-slate-200 bg-white flex items-center justify-center overflow-hidden -mt-14 shadow-sm">
                {logoSrc ? (
                  <img src={logoSrc} alt={company.cname} className="w-full h-full object-cover" />
                ) : (
                  <BuildingOfficeIcon className="h-10 w-10 text-slate-400" />
                )}
              </div>
              <h1 className="text-xl font-bold text-slate-800 mt-3">{company.cname}</h1>
              {company.industry && (
                <p className="text-sm text-sky-600 mt-1">{company.industry}</p>
              )}
              {company.established && (
                <p className="text-xs text-slate-400 mt-1">Est. {company.established}</p>
              )}
            </div>

            {/* Contact info */}
            <div className="mt-5 space-y-3">
              {(company.state || company.city) && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <MapPinIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span>{[company.city, company.state].filter(Boolean).join(', ')}</span>
                </div>
              )}
              {company.website && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <GlobeAltIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <a
                    href={company.website}
                    target="_blank"
                    rel="noreferrer"
                    className="text-sky-600 hover:text-sky-700 truncate"
                  >
                    {company.website}
                  </a>
                </div>
              )}
              {company.mobile && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <PhoneIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span>{company.mobile}</span>
                </div>
              )}
              {company.email && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <EnvelopeIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span className="truncate">{company.email}</span>
                </div>
              )}
            </div>
          </div>

          {/* Company stats */}
          {jobs.length > 0 && (
            <div className="card text-center">
              <p className="text-2xl font-bold text-sky-600">{jobs.length}</p>
              <p className="text-sm text-slate-500 mt-1">Active Jobs</p>
            </div>
          )}
        </div>

        {/* Right: About + Jobs */}
        <div className="lg:col-span-2 space-y-5">
          {company.about && (
            <div className="card">
              <h2 className="section-title mb-3">About Us</h2>
              <p className="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                {company.about}
              </p>
            </div>
          )}

          {jobs.length > 0 && (
            <div>
              <h2 className="section-title mb-4">Open Positions ({jobs.length})</h2>
              <div className="space-y-3">
                {jobs.map((job) => (
                  <JobCard key={job.id} job={job} showCompany={false} />
                ))}
              </div>
            </div>
          )}

          {jobs.length === 0 && !company.about && (
            <div className="card text-center py-12">
              <p className="text-slate-400">No information available for this company</p>
            </div>
          )}
        </div>
      </div>
    </div>
  )
}
