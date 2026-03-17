import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import {
  BriefcaseIcon,
  HeartIcon,
  EyeIcon,
  UserIcon,
  ArrowRightIcon,
  ClockIcon,
  MapPinIcon,
} from '@heroicons/react/24/outline'
import { getSeekerDashboard } from '../../api/seeker'
import useAuthStore from '../../store/authStore'
import { API_BASE_URL } from '../../api/axios'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function SeekerDashboard() {
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(true)
  const { user } = useAuthStore()

  useEffect(() => {
    getSeekerDashboard()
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
      label: 'Applied Jobs',
      value: data?.applied_count || data?.applied_jobs || 0,
      icon: BriefcaseIcon,
      color: 'text-sky-600 bg-sky-50',
      link: '/seeker/applied-jobs',
    },
    {
      label: 'Saved Jobs',
      value: data?.favorite_count || data?.favorite_jobs || 0,
      icon: HeartIcon,
      color: 'text-red-500 bg-red-50',
      link: '/seeker/favorite-jobs',
    },
    {
      label: 'Profile Views',
      value: data?.visited_count || data?.profile_views || 0,
      icon: EyeIcon,
      color: 'text-violet-600 bg-violet-50',
      link: '/seeker/profile',
    },
    {
      label: 'Profile Complete',
      value: `${data?.profile_completion || 0}%`,
      icon: UserIcon,
      color: 'text-green-600 bg-green-50',
      link: '/seeker/profile',
    },
  ]

  const recentApplications = data?.recent_applications || data?.recent_applied || []

  return (
    <div className="space-y-6">
      {/* Header */}
      <div>
        <h1 className="page-title">Dashboard</h1>
        <p className="text-sm text-slate-500 mt-1">
          Welcome back, <span className="font-medium text-slate-700">{user?.name || 'User'}</span>!
        </p>
      </div>

      {/* Profile completion banner */}
      {data?.profile_completion !== undefined && data.profile_completion < 80 && (
        <div className="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4 flex items-center justify-between gap-4">
          <div>
            <p className="text-sm font-medium text-amber-800">
              Your profile is {data.profile_completion}% complete
            </p>
            <p className="text-xs text-amber-600 mt-0.5">
              Complete your profile to get noticed by employers
            </p>
          </div>
          <Link to="/seeker/profile" className="btn-primary text-sm whitespace-nowrap">
            Complete Profile
          </Link>
        </div>
      )}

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

      {/* Quick actions */}
      <div className="card">
        <h2 className="section-title mb-4">Quick Actions</h2>
        <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <Link
            to="/jobs"
            className="flex flex-col items-center gap-2 p-4 rounded-xl border border-slate-200 hover:border-sky-200 hover:bg-sky-50 transition-all text-center"
          >
            <BriefcaseIcon className="h-6 w-6 text-sky-600" />
            <span className="text-xs font-medium text-slate-700">Browse Jobs</span>
          </Link>
          <Link
            to="/seeker/profile"
            className="flex flex-col items-center gap-2 p-4 rounded-xl border border-slate-200 hover:border-sky-200 hover:bg-sky-50 transition-all text-center"
          >
            <UserIcon className="h-6 w-6 text-sky-600" />
            <span className="text-xs font-medium text-slate-700">Edit Profile</span>
          </Link>
          <Link
            to="/seeker/applied-jobs"
            className="flex flex-col items-center gap-2 p-4 rounded-xl border border-slate-200 hover:border-sky-200 hover:bg-sky-50 transition-all text-center"
          >
            <ClockIcon className="h-6 w-6 text-sky-600" />
            <span className="text-xs font-medium text-slate-700">My Applications</span>
          </Link>
          <Link
            to="/seeker/favorite-jobs"
            className="flex flex-col items-center gap-2 p-4 rounded-xl border border-slate-200 hover:border-sky-200 hover:bg-sky-50 transition-all text-center"
          >
            <HeartIcon className="h-6 w-6 text-sky-600" />
            <span className="text-xs font-medium text-slate-700">Saved Jobs</span>
          </Link>
        </div>
      </div>

      {/* Recent applications */}
      <div className="card">
        <div className="flex items-center justify-between mb-4">
          <h2 className="section-title">Recent Applications</h2>
          <Link
            to="/seeker/applied-jobs"
            className="text-sm text-sky-600 hover:text-sky-700 flex items-center gap-1"
          >
            View all <ArrowRightIcon className="h-4 w-4" />
          </Link>
        </div>

        {recentApplications.length === 0 ? (
          <div className="text-center py-10">
            <BriefcaseIcon className="h-10 w-10 text-slate-300 mx-auto mb-2" />
            <p className="text-slate-400 text-sm">No applications yet</p>
            <Link to="/jobs" className="btn-primary mt-3 text-sm inline-block">
              Browse Jobs
            </Link>
          </div>
        ) : (
          <div className="space-y-3">
            {recentApplications.slice(0, 5).map((app) => (
              <div
                key={app.id}
                className="flex items-center gap-3 p-3 rounded-lg border border-slate-100 hover:border-slate-200 transition-colors"
              >
                <div className="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0">
                  <BriefcaseIcon className="h-5 w-5 text-slate-400" />
                </div>
                <div className="flex-1 min-w-0">
                  <p className="text-sm font-medium text-slate-800 truncate">
                    {app.job_title || app.title}
                  </p>
                  <div className="flex items-center gap-3 text-xs text-slate-500 mt-0.5">
                    {(app.company_name || app.employer_name) && (
                      <span>{app.company_name || app.employer_name}</span>
                    )}
                    {(app.city || app.state) && (
                      <span className="flex items-center gap-1">
                        <MapPinIcon className="h-3 w-3" />
                        {[app.city, app.state].filter(Boolean).join(', ')}
                      </span>
                    )}
                  </div>
                </div>
                <span className={`badge text-xs ${
                  app.status === 'shortlisted' ? 'badge-green' :
                  app.status === 'rejected' ? 'badge-red' :
                  'badge-gray'
                }`}>
                  {app.status || 'Applied'}
                </span>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}
