import { useState, useEffect } from 'react'
import {
  BriefcaseIcon,
  BuildingOfficeIcon,
  UsersIcon,
  EyeIcon,
} from '@heroicons/react/24/outline'
import { getAdminDashboard } from '../../api/admin'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'
import { Link } from 'react-router-dom'

export default function AdminDashboard() {
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    getAdminDashboard()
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
      value: data?.total_jobs || 0,
      icon: BriefcaseIcon,
      color: 'text-sky-600 bg-sky-50',
      link: '/admin/jobs',
      change: data?.new_jobs_today,
    },
    {
      label: 'Employers',
      value: data?.total_employers || 0,
      icon: BuildingOfficeIcon,
      color: 'text-violet-600 bg-violet-50',
      link: '/admin/employers',
      change: data?.new_employers_today,
    },
    {
      label: 'Job Seekers',
      value: data?.total_seekers || 0,
      icon: UsersIcon,
      color: 'text-green-600 bg-green-50',
      link: '/admin/seekers',
      change: data?.new_seekers_today,
    },
    {
      label: 'Total Applications',
      value: data?.total_applications || 0,
      icon: EyeIcon,
      color: 'text-amber-600 bg-amber-50',
      link: '/admin/jobs',
    },
  ]

  const recentJobs = data?.recent_jobs || []
  const recentUsers = data?.recent_users || []

  return (
    <div className="space-y-6">
      <div>
        <h1 className="page-title">Dashboard</h1>
        <p className="text-sm text-slate-500 mt-1">Platform overview and statistics</p>
      </div>

      {/* Stats */}
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {stats.map(({ label, value, icon: Icon, color, link, change }) => (
          <Link key={label} to={link} className="stat-card hover:border-sky-200 transition-colors">
            <div className={`p-3 rounded-xl ${color}`}>
              <Icon className="h-6 w-6" />
            </div>
            <div>
              <p className="text-xl font-bold text-slate-800">{value.toLocaleString()}</p>
              <p className="text-xs text-slate-500">{label}</p>
              {change !== undefined && change > 0 && (
                <p className="text-xs text-green-600 mt-0.5">+{change} today</p>
              )}
            </div>
          </Link>
        ))}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Recent Jobs */}
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h2 className="section-title">Recent Jobs</h2>
            <Link to="/admin/jobs" className="text-sm text-sky-600 hover:text-sky-700">
              View all
            </Link>
          </div>
          {recentJobs.length === 0 ? (
            <div className="text-center py-8">
              <BriefcaseIcon className="h-10 w-10 text-slate-300 mx-auto mb-2" />
              <p className="text-slate-400 text-sm">No recent jobs</p>
            </div>
          ) : (
            <div className="space-y-3">
              {recentJobs.slice(0, 5).map((job) => (
                <div key={job.id} className="flex items-center justify-between gap-3 py-1.5">
                  <div className="flex-1 min-w-0">
                    <p className="text-sm font-medium text-slate-800 truncate">{job.title}</p>
                    <p className="text-xs text-slate-400">{job.company_name || job.employer_name}</p>
                  </div>
                  <div className="flex items-center gap-2 flex-shrink-0">
                    {job.is_featured == 1 && (
                      <span className="badge bg-amber-100 text-amber-700 text-xs">Featured</span>
                    )}
                    <span className={`badge text-xs ${job.status == 1 ? 'badge-green' : 'badge-gray'}`}>
                      {job.status == 1 ? 'Active' : 'Inactive'}
                    </span>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>

        {/* Recent Users */}
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h2 className="section-title">Recent Registrations</h2>
          </div>
          {recentUsers.length === 0 ? (
            <div className="text-center py-8">
              <UsersIcon className="h-10 w-10 text-slate-300 mx-auto mb-2" />
              <p className="text-slate-400 text-sm">No recent registrations</p>
            </div>
          ) : (
            <div className="space-y-3">
              {recentUsers.slice(0, 5).map((user) => (
                <div key={user.id} className="flex items-center gap-3 py-1.5">
                  <div className="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center flex-shrink-0">
                    <span className="text-slate-600 font-semibold text-xs">
                      {(user.name || user.cname || 'U').charAt(0).toUpperCase()}
                    </span>
                  </div>
                  <div className="flex-1 min-w-0">
                    <p className="text-sm font-medium text-slate-800 truncate">
                      {user.name || user.cname}
                    </p>
                    <p className="text-xs text-slate-400">
                      {user.created_at ? new Date(user.created_at).toLocaleDateString('en-IN') : ''}
                    </p>
                  </div>
                  <span className={`badge text-xs capitalize ${
                    user.user_type === 'seeker' ? 'badge-blue' :
                    user.user_type === 'employer' ? 'badge-purple' :
                    'badge-gray'
                  }`}>
                    {user.user_type}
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
