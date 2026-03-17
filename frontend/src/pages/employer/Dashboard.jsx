import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import {
  BriefcaseIcon,
  UsersIcon,
  EyeIcon,
  PlusIcon,
  ArrowRightIcon,
  MapPinIcon,
  UserIcon,
} from '@heroicons/react/24/outline'
import { getEmployerDashboard } from '../../api/employer'
import useAuthStore from '../../store/authStore'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function EmployerDashboard() {
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(true)
  const { user } = useAuthStore()

  useEffect(() => {
    getEmployerDashboard()
      .then((res) => setData(res.data?.data || res.data))
      .catch(() => toast.error('Failed to load dashboard'))
      .finally(() => setLoading(false))
  }, [])

  if (loading) {
    return (
      <div className="flex justify-center py-16">
        <Spinner />
      </div>
    )
  }

  const stats = [
    {
      label: 'Total Jobs',
      value: data?.total_jobs || data?.jobs_count || 0,
      icon: BriefcaseIcon,
      color: 'text-sky-600 bg-sky-50',
      link: '/employer/jobs',
    },
    {
      label: 'Total Applicants',
      value: data?.total_applicants || data?.applicants_count || 0,
      icon: UsersIcon,
      color: 'text-violet-600 bg-violet-50',
      link: '/employer/applicants',
    },
    {
      label: 'Active Jobs',
      value: data?.active_jobs || 0,
      icon: EyeIcon,
      color: 'text-green-600 bg-green-50',
      link: '/employer/jobs',
    },
    {
      label: 'Profile Views',
      value: data?.profile_views || 0,
      icon: UserIcon,
      color: 'text-amber-600 bg-amber-50',
      link: '/employer/profile',
    },
  ]

  const recentApplicants = data?.recent_applicants || []
  const recentJobs = data?.recent_jobs || []

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="page-title">Dashboard</h1>
          <p className="text-sm text-slate-500 mt-1">
            Welcome, <span className="font-medium text-slate-700">{user?.cname || user?.name || 'Employer'}</span>!
          </p>
        </div>
        <Link to="/employer/jobs/new" className="btn-primary flex items-center gap-2 text-sm">
          <PlusIcon className="h-4 w-4" />
          Post Job
        </Link>
      </div>

      {/* Stats */}
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {stats.map(({ label, value, icon: Icon, color, link }) => (
          <Link key={label} to={link} className="stat-card hover:border-sky-200 transition-colors">
            <div className={`p-3 rounded-xl ${color}`}>
              <Icon className="h-6 w-6" />
            </div>
            <div>
              <p className="text-xl font-bold text-slate-800">{value}</p>
              <p className="text-xs text-slate-500">{label}</p>
            </div>
          </Link>
        ))}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Recent Jobs */}
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h2 className="section-title">Recent Jobs</h2>
            <Link to="/employer/jobs" className="text-sm text-sky-600 hover:text-sky-700 flex items-center gap-1">
              View all <ArrowRightIcon className="h-4 w-4" />
            </Link>
          </div>

          {recentJobs.length === 0 ? (
            <div className="text-center py-8">
              <BriefcaseIcon className="h-10 w-10 text-slate-300 mx-auto mb-2" />
              <p className="text-slate-400 text-sm">No jobs posted yet</p>
              <Link to="/employer/jobs/new" className="btn-primary mt-3 text-sm inline-block">
                Post First Job
              </Link>
            </div>
          ) : (
            <div className="space-y-3">
              {recentJobs.slice(0, 4).map((job) => (
                <div key={job.id} className="flex items-center justify-between gap-3 py-2">
                  <div className="flex-1 min-w-0">
                    <p className="text-sm font-medium text-slate-800 truncate">{job.title}</p>
                    <div className="flex items-center gap-2 text-xs text-slate-500 mt-0.5">
                      {(job.city || job.state) && (
                        <span className="flex items-center gap-1">
                          <MapPinIcon className="h-3 w-3" />
                          {[job.city, job.state].filter(Boolean).join(', ')}
                        </span>
                      )}
                      <span className="text-slate-300">|</span>
                      <span>{job.applicants_count || 0} applicants</span>
                    </div>
                  </div>
                  <span className={`badge text-xs ${job.status == 1 ? 'badge-green' : 'badge-gray'}`}>
                    {job.status == 1 ? 'Active' : 'Inactive'}
                  </span>
                </div>
              ))}
            </div>
          )}
        </div>

        {/* Recent Applicants */}
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h2 className="section-title">Recent Applicants</h2>
            <Link to="/employer/applicants" className="text-sm text-sky-600 hover:text-sky-700 flex items-center gap-1">
              View all <ArrowRightIcon className="h-4 w-4" />
            </Link>
          </div>

          {recentApplicants.length === 0 ? (
            <div className="text-center py-8">
              <UsersIcon className="h-10 w-10 text-slate-300 mx-auto mb-2" />
              <p className="text-slate-400 text-sm">No applicants yet</p>
            </div>
          ) : (
            <div className="space-y-3">
              {recentApplicants.slice(0, 4).map((app) => (
                <div key={app.id} className="flex items-center gap-3 py-2">
                  <div className="w-8 h-8 rounded-full bg-sky-100 flex items-center justify-center flex-shrink-0">
                    <span className="text-sky-700 text-xs font-bold">
                      {(app.name || app.seeker_name || 'U').charAt(0).toUpperCase()}
                    </span>
                  </div>
                  <div className="flex-1 min-w-0">
                    <p className="text-sm font-medium text-slate-800 truncate">
                      {app.name || app.seeker_name}
                    </p>
                    <p className="text-xs text-slate-500 truncate">
                      Applied for: {app.job_title || app.title}
                    </p>
                  </div>
                  <span className={`badge text-xs ${
                    app.status === 'shortlisted' ? 'badge-green' :
                    app.status === 'rejected' ? 'badge-red' :
                    'badge-gray'
                  }`}>
                    {app.status || 'New'}
                  </span>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  )
}
