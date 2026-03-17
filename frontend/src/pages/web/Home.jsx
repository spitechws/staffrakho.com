import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import {
  MagnifyingGlassIcon,
  BriefcaseIcon,
  ArrowRightIcon,
} from '@heroicons/react/24/outline'
import { getRecentJobs, getPopularCategories } from '../../api/jobs'
import JobCard from '../../components/JobCard'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

const CATEGORY_COLORS = [
  'bg-blue-50 text-blue-700 border-blue-100',
  'bg-purple-50 text-purple-700 border-purple-100',
  'bg-green-50 text-green-700 border-green-100',
  'bg-amber-50 text-amber-700 border-amber-100',
  'bg-red-50 text-red-700 border-red-100',
  'bg-sky-50 text-sky-700 border-sky-100',
  'bg-indigo-50 text-indigo-700 border-indigo-100',
  'bg-teal-50 text-teal-700 border-teal-100',
]

export default function Home() {
  const [search, setSearch] = useState('')
  const [recentJobs, setRecentJobs] = useState([])
  const [categories, setCategories] = useState([])
  const [loadingJobs, setLoadingJobs] = useState(true)
  const [loadingCats, setLoadingCats] = useState(true)
  const navigate = useNavigate()

  useEffect(() => {
    getRecentJobs()
      .then((res) => setRecentJobs(res.data?.data || res.data || []))
      .catch(() => toast.error('Failed to load recent jobs'))
      .finally(() => setLoadingJobs(false))

    getPopularCategories()
      .then((res) => setCategories(res.data?.data || res.data || []))
      .catch(() => {})
      .finally(() => setLoadingCats(false))
  }, [])

  const handleSearch = (e) => {
    e.preventDefault()
    navigate(`/jobs?search=${encodeURIComponent(search)}`)
  }

  return (
    <div>
      {/* Hero */}
      <section className="bg-gradient-to-br from-sky-600 to-sky-800 text-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
          <div className="text-center max-w-3xl mx-auto">
            <h1 className="text-3xl sm:text-4xl md:text-5xl font-bold mb-4 leading-tight">
              Find Your Dream Job <br className="hidden sm:block" />
              with <span className="text-sky-200">StaffRakho</span>
            </h1>
            <p className="text-sky-100 text-lg mb-8">
              Thousands of job opportunities from top companies. Start your career journey today.
            </p>

            {/* Search bar */}
            <form onSubmit={handleSearch} className="flex flex-col sm:flex-row gap-3 max-w-xl mx-auto">
              <div className="relative flex-1">
                <MagnifyingGlassIcon className="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" />
                <input
                  type="text"
                  placeholder="Search jobs, skills, or companies..."
                  value={search}
                  onChange={(e) => setSearch(e.target.value)}
                  className="w-full pl-11 pr-4 py-3 rounded-xl text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-white/50"
                />
              </div>
              <button
                type="submit"
                className="bg-white text-sky-700 font-semibold px-6 py-3 rounded-xl hover:bg-sky-50 transition-colors"
              >
                Search Jobs
              </button>
            </form>

            {/* Stats */}
            <div className="mt-10 flex flex-wrap justify-center gap-8">
              {[
                { label: 'Active Jobs', value: '1,000+' },
                { label: 'Companies', value: '500+' },
                { label: 'Job Seekers', value: '10,000+' },
              ].map((stat) => (
                <div key={stat.label} className="text-center">
                  <p className="text-2xl font-bold text-white">{stat.value}</p>
                  <p className="text-sky-200 text-sm">{stat.label}</p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* Popular Categories */}
      <section className="py-14 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex items-center justify-between mb-8">
            <div>
              <h2 className="text-2xl font-bold text-slate-800">Popular Categories</h2>
              <p className="text-slate-500 text-sm mt-1">Explore jobs by category</p>
            </div>
            <button
              onClick={() => navigate('/jobs')}
              className="text-sky-600 hover:text-sky-700 text-sm font-medium flex items-center gap-1"
            >
              View all <ArrowRightIcon className="h-4 w-4" />
            </button>
          </div>

          {loadingCats ? (
            <div className="flex justify-center py-10">
              <Spinner />
            </div>
          ) : categories.length === 0 ? (
            <div className="text-center py-10 text-slate-400">No categories found</div>
          ) : (
            <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
              {categories.slice(0, 8).map((cat, idx) => (
                <button
                  key={cat.id}
                  onClick={() => navigate(`/jobs?category_id=${cat.id}`)}
                  className={`flex flex-col items-center justify-center p-5 rounded-xl border text-center hover:shadow-sm transition-all duration-200 ${
                    CATEGORY_COLORS[idx % CATEGORY_COLORS.length]
                  }`}
                >
                  <BriefcaseIcon className="h-8 w-8 mb-2 opacity-70" />
                  <p className="font-semibold text-sm">{cat.name}</p>
                  {cat.jobs_count !== undefined && (
                    <p className="text-xs mt-1 opacity-70">{cat.jobs_count} jobs</p>
                  )}
                </button>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* Recent Jobs */}
      <section className="py-14 bg-slate-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex items-center justify-between mb-8">
            <div>
              <h2 className="text-2xl font-bold text-slate-800">Recent Jobs</h2>
              <p className="text-slate-500 text-sm mt-1">Latest opportunities just posted</p>
            </div>
            <button
              onClick={() => navigate('/jobs')}
              className="text-sky-600 hover:text-sky-700 text-sm font-medium flex items-center gap-1"
            >
              All jobs <ArrowRightIcon className="h-4 w-4" />
            </button>
          </div>

          {loadingJobs ? (
            <div className="flex justify-center py-10">
              <Spinner />
            </div>
          ) : recentJobs.length === 0 ? (
            <div className="text-center py-10 text-slate-400">No recent jobs found</div>
          ) : (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
              {recentJobs.slice(0, 6).map((job) => (
                <JobCard key={job.id} job={job} />
              ))}
            </div>
          )}

          {recentJobs.length > 0 && (
            <div className="text-center mt-8">
              <button
                onClick={() => navigate('/jobs')}
                className="btn-primary"
              >
                Browse All Jobs
              </button>
            </div>
          )}
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-14 bg-white border-t border-slate-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="bg-sky-50 border border-sky-100 rounded-2xl p-8 text-center">
              <div className="w-14 h-14 bg-sky-600 text-white rounded-xl flex items-center justify-center mx-auto mb-4">
                <MagnifyingGlassIcon className="h-7 w-7" />
              </div>
              <h3 className="text-xl font-bold text-slate-800 mb-2">Looking for a Job?</h3>
              <p className="text-slate-500 text-sm mb-5">
                Create your profile, upload your resume, and apply to thousands of jobs.
              </p>
              <button
                onClick={() => navigate('/register')}
                className="btn-primary"
              >
                Register as Job Seeker
              </button>
            </div>

            <div className="bg-violet-50 border border-violet-100 rounded-2xl p-8 text-center">
              <div className="w-14 h-14 bg-violet-600 text-white rounded-xl flex items-center justify-center mx-auto mb-4">
                <BriefcaseIcon className="h-7 w-7" />
              </div>
              <h3 className="text-xl font-bold text-slate-800 mb-2">Hiring Talent?</h3>
              <p className="text-slate-500 text-sm mb-5">
                Post jobs, search candidates, and find the perfect fit for your company.
              </p>
              <button
                onClick={() => navigate('/register')}
                className="bg-violet-600 hover:bg-violet-700 text-white font-medium px-4 py-2 rounded-lg transition-colors"
              >
                Register as Employer
              </button>
            </div>
          </div>
        </div>
      </section>
    </div>
  )
}
