import { useState, useEffect } from 'react'
import { useParams, Link, useNavigate } from 'react-router-dom'
import {
  MapPinIcon,
  BriefcaseIcon,
  CurrencyRupeeIcon,
  ClockIcon,
  BuildingOfficeIcon,
  AcademicCapIcon,
  CalendarIcon,
  HeartIcon,
  ShareIcon,
  CheckCircleIcon,
} from '@heroicons/react/24/outline'
import { HeartIcon as HeartSolid } from '@heroicons/react/24/solid'
import { getPublicJob } from '../../api/jobs'
import { applyJob, addFavoriteJob } from '../../api/seeker'
import useAuthStore from '../../store/authStore'
import { API_BASE_URL } from '../../api/axios'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

const typeColors = {
  'full-time': 'badge-blue',
  'fulltime': 'badge-blue',
  'part-time': 'badge-yellow',
  'parttime': 'badge-yellow',
  'contract': 'badge-purple',
  'freelance': 'badge-purple',
  'internship': 'badge-green',
  'remote': 'badge-gray',
}

export default function JobDetail() {
  const { id } = useParams()
  const navigate = useNavigate()
  const { token, userType } = useAuthStore()
  const [job, setJob] = useState(null)
  const [loading, setLoading] = useState(true)
  const [applying, setApplying] = useState(false)
  const [applied, setApplied] = useState(false)
  const [favorited, setFavorited] = useState(false)

  useEffect(() => {
    getPublicJob(id)
      .then((res) => {
        const data = res.data?.data || res.data
        setJob(data)
        setApplied(data?.is_applied || false)
        setFavorited(data?.is_favorited || false)
      })
      .catch(() => toast.error('Failed to load job details'))
      .finally(() => setLoading(false))
  }, [id])

  const handleApply = async () => {
    if (!token) {
      toast('Please login to apply for this job', { icon: 'ℹ️' })
      navigate('/login', { state: { from: { pathname: `/jobs/${id}` } } })
      return
    }
    if (userType !== 'seeker') {
      toast.error('Only job seekers can apply for jobs')
      return
    }
    setApplying(true)
    try {
      await applyJob(id)
      setApplied(true)
      toast.success('Application submitted successfully!')
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to apply')
    } finally {
      setApplying(false)
    }
  }

  const handleFavorite = async () => {
    if (!token) {
      navigate('/login')
      return
    }
    try {
      await addFavoriteJob(id)
      setFavorited(true)
      toast.success('Job saved to favorites')
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to save job')
    }
  }

  if (loading) {
    return (
      <div className="flex justify-center items-center py-24">
        <Spinner size="lg" />
      </div>
    )
  }

  if (!job) {
    return (
      <div className="max-w-3xl mx-auto px-4 py-24 text-center">
        <p className="text-slate-500 text-lg">Job not found</p>
        <Link to="/jobs" className="btn-primary mt-4 inline-block">Browse Jobs</Link>
      </div>
    )
  }

  const typeKey = (job.job_type || job.type || '').toLowerCase().replace(' ', '-')
  const badgeClass = typeColors[typeKey] || 'badge-gray'
  const logoSrc = job.company_logo ? `${API_BASE_URL}/${job.company_logo}` : null
  const postedDate = job.created_at
    ? new Date(job.created_at).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' })
    : ''

  return (
    <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      {/* Breadcrumb */}
      <nav className="text-sm text-slate-500 mb-6">
        <Link to="/" className="hover:text-sky-600">Home</Link>
        <span className="mx-2">/</span>
        <Link to="/jobs" className="hover:text-sky-600">Jobs</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700">{job.title || job.job_title}</span>
      </nav>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Main content */}
        <div className="lg:col-span-2 space-y-5">
          {/* Job header card */}
          <div className="card">
            <div className="flex items-start gap-4">
              <div className="flex-shrink-0 w-16 h-16 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden">
                {logoSrc ? (
                  <img src={logoSrc} alt="Company" className="w-full h-full object-cover" />
                ) : (
                  <BuildingOfficeIcon className="h-8 w-8 text-slate-400" />
                )}
              </div>

              <div className="flex-1">
                <h1 className="text-xl font-bold text-slate-800 mb-1">
                  {job.title || job.job_title}
                </h1>

                {(job.company_name || job.employer_name) && (
                  <Link
                    to={`/company/${job.user_id || job.employer_id}`}
                    className="text-sky-600 hover:text-sky-700 text-sm font-medium"
                  >
                    {job.company_name || job.employer_name}
                  </Link>
                )}

                <div className="flex flex-wrap gap-2 mt-3">
                  {typeKey && (
                    <span className={`${badgeClass}`}>
                      {job.job_type || job.type}
                    </span>
                  )}
                  {job.is_featured == 1 && (
                    <span className="badge bg-amber-100 text-amber-700">Featured</span>
                  )}
                </div>
              </div>
            </div>

            {/* Meta grid */}
            <div className="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-5 pt-5 border-t border-slate-100">
              {(job.state || job.city) && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <MapPinIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span>{[job.city, job.state].filter(Boolean).join(', ')}</span>
                </div>
              )}
              {(job.salary || job.salary_range) && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <CurrencyRupeeIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span>{job.salary || job.salary_range}</span>
                </div>
              )}
              {job.experience && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <ClockIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span>{job.experience}</span>
                </div>
              )}
              {job.education && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <AcademicCapIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span>{job.education}</span>
                </div>
              )}
              {job.category && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <BriefcaseIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span>{job.category}</span>
                </div>
              )}
              {postedDate && (
                <div className="flex items-center gap-2 text-sm text-slate-600">
                  <CalendarIcon className="h-4 w-4 text-slate-400 flex-shrink-0" />
                  <span>{postedDate}</span>
                </div>
              )}
            </div>
          </div>

          {/* Job description */}
          {job.description && (
            <div className="card">
              <h2 className="section-title mb-4">Job Description</h2>
              <div
                className="prose prose-sm max-w-none text-slate-700 leading-relaxed"
                dangerouslySetInnerHTML={{ __html: job.description }}
              />
            </div>
          )}

          {/* Requirements */}
          {job.requirements && (
            <div className="card">
              <h2 className="section-title mb-4">Requirements</h2>
              <div
                className="prose prose-sm max-w-none text-slate-700 leading-relaxed"
                dangerouslySetInnerHTML={{ __html: job.requirements }}
              />
            </div>
          )}

          {/* Skills */}
          {job.skills && (
            <div className="card">
              <h2 className="section-title mb-4">Required Skills</h2>
              <div className="flex flex-wrap gap-2">
                {String(job.skills).split(',').map((skill) => (
                  <span key={skill.trim()} className="badge badge-gray">
                    {skill.trim()}
                  </span>
                ))}
              </div>
            </div>
          )}
        </div>

        {/* Sidebar */}
        <div className="space-y-5">
          {/* Apply card */}
          <div className="card">
            <div className="space-y-3">
              {applied ? (
                <div className="flex items-center gap-2 text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                  <CheckCircleIcon className="h-5 w-5 flex-shrink-0" />
                  <span className="text-sm font-medium">Application Submitted</span>
                </div>
              ) : (
                <button
                  onClick={handleApply}
                  disabled={applying}
                  className="btn-primary w-full flex items-center justify-center gap-2"
                >
                  {applying && <Spinner size="sm" />}
                  Apply Now
                </button>
              )}

              <button
                onClick={handleFavorite}
                disabled={favorited}
                className={`btn-secondary w-full flex items-center justify-center gap-2 ${
                  favorited ? 'text-red-500 border-red-200' : ''
                }`}
              >
                {favorited ? (
                  <HeartSolid className="h-4 w-4 text-red-500" />
                ) : (
                  <HeartIcon className="h-4 w-4" />
                )}
                {favorited ? 'Saved' : 'Save Job'}
              </button>

              <button
                onClick={() => {
                  navigator.clipboard.writeText(window.location.href)
                  toast.success('Link copied!')
                }}
                className="btn-secondary w-full flex items-center justify-center gap-2"
              >
                <ShareIcon className="h-4 w-4" />
                Share
              </button>
            </div>
          </div>

          {/* Company card */}
          {(job.company_name || job.employer_name) && (
            <div className="card">
              <h3 className="section-title mb-4">About Company</h3>
              <div className="flex items-center gap-3 mb-3">
                <div className="w-12 h-12 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden">
                  {logoSrc ? (
                    <img src={logoSrc} alt="Company" className="w-full h-full object-cover" />
                  ) : (
                    <BuildingOfficeIcon className="h-6 w-6 text-slate-400" />
                  )}
                </div>
                <div>
                  <p className="font-semibold text-slate-800 text-sm">
                    {job.company_name || job.employer_name}
                  </p>
                  {job.company_website && (
                    <a
                      href={job.company_website}
                      target="_blank"
                      rel="noreferrer"
                      className="text-xs text-sky-600 hover:text-sky-700"
                    >
                      Visit Website
                    </a>
                  )}
                </div>
              </div>

              {job.company_about && (
                <p className="text-sm text-slate-600 line-clamp-3">{job.company_about}</p>
              )}

              <Link
                to={`/company/${job.user_id || job.employer_id}`}
                className="mt-3 block text-center text-sm text-sky-600 hover:text-sky-700 font-medium"
              >
                View Company Profile →
              </Link>
            </div>
          )}

          {/* Job overview */}
          <div className="card">
            <h3 className="section-title mb-4">Job Overview</h3>
            <div className="space-y-3">
              {job.vacancies && (
                <div className="flex justify-between text-sm">
                  <span className="text-slate-500">Vacancies</span>
                  <span className="font-medium text-slate-700">{job.vacancies}</span>
                </div>
              )}
              {job.deadline && (
                <div className="flex justify-between text-sm">
                  <span className="text-slate-500">Deadline</span>
                  <span className="font-medium text-slate-700">
                    {new Date(job.deadline).toLocaleDateString('en-IN')}
                  </span>
                </div>
              )}
              {job.gender && (
                <div className="flex justify-between text-sm">
                  <span className="text-slate-500">Gender</span>
                  <span className="font-medium text-slate-700 capitalize">{job.gender}</span>
                </div>
              )}
              {job.status !== undefined && (
                <div className="flex justify-between text-sm">
                  <span className="text-slate-500">Status</span>
                  <span className={`font-medium ${job.status == 1 ? 'text-green-600' : 'text-red-500'}`}>
                    {job.status == 1 ? 'Active' : 'Inactive'}
                  </span>
                </div>
              )}
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
