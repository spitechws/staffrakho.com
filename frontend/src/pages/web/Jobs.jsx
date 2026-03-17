import { useState, useEffect, useCallback } from 'react'
import { useSearchParams } from 'react-router-dom'
import { MagnifyingGlassIcon, AdjustmentsHorizontalIcon, XMarkIcon } from '@heroicons/react/24/outline'
import { getPublicJobs } from '../../api/jobs'
import useDataStore from '../../store/dataStore'
import JobCard from '../../components/JobCard'
import Pagination from '../../components/Pagination'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function Jobs() {
  const [searchParams, setSearchParams] = useSearchParams()
  const [jobs, setJobs] = useState([])
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 })
  const [loading, setLoading] = useState(true)
  const [sidebarOpen, setSidebarOpen] = useState(false)

  const { categories, states, jobType, experience, salaryRange, fetchAll } = useDataStore()

  const [filters, setFilters] = useState({
    search: searchParams.get('search') || '',
    category_id: searchParams.get('category_id') || '',
    state_id: searchParams.get('state_id') || '',
    type: searchParams.get('type') || '',
    experience: searchParams.get('experience') || '',
    salary: searchParams.get('salary') || '',
    page: parseInt(searchParams.get('page') || '1'),
  })

  useEffect(() => {
    fetchAll()
  }, [fetchAll])

  const fetchJobs = useCallback(async (f) => {
    setLoading(true)
    try {
      const params = Object.fromEntries(
        Object.entries(f).filter(([, v]) => v !== '' && v !== undefined)
      )
      const res = await getPublicJobs(params)
      const responseData = res.data?.data || res.data || {}
      if (Array.isArray(responseData)) {
        setJobs(responseData)
        setMeta({ current_page: 1, last_page: 1, total: responseData.length })
      } else {
        setJobs(responseData.data || [])
        setMeta({
          current_page: responseData.current_page || 1,
          last_page: responseData.last_page || 1,
          total: responseData.total || 0,
        })
      }
    } catch {
      toast.error('Failed to load jobs')
    } finally {
      setLoading(false)
    }
  }, [])

  useEffect(() => {
    fetchJobs(filters)
    // Sync to URL
    const params = {}
    Object.entries(filters).forEach(([k, v]) => {
      if (v !== '' && v !== 1) params[k] = v
    })
    setSearchParams(params, { replace: true })
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [filters])

  const updateFilter = (key, value) => {
    setFilters((prev) => ({ ...prev, [key]: value, page: 1 }))
  }

  const clearFilters = () => {
    setFilters({
      search: '',
      category_id: '',
      state_id: '',
      type: '',
      experience: '',
      salary: '',
      page: 1,
    })
  }

  const activeFilterCount = [
    filters.category_id,
    filters.state_id,
    filters.type,
    filters.experience,
    filters.salary,
  ].filter(Boolean).length

  const FilterPanel = () => (
    <div className="space-y-5">
      <div className="flex items-center justify-between">
        <h3 className="font-semibold text-slate-800 text-sm">Filters</h3>
        {activeFilterCount > 0 && (
          <button
            onClick={clearFilters}
            className="text-xs text-red-500 hover:text-red-700 flex items-center gap-1"
          >
            <XMarkIcon className="h-3.5 w-3.5" />
            Clear all
          </button>
        )}
      </div>

      {/* Category */}
      <div>
        <label className="label text-xs">Category</label>
        <select
          value={filters.category_id}
          onChange={(e) => updateFilter('category_id', e.target.value)}
          className="input-field text-sm"
        >
          <option value="">All Categories</option>
          {categories.map((c) => (
            <option key={c.id} value={c.id}>{c.name}</option>
          ))}
        </select>
      </div>

      {/* State */}
      <div>
        <label className="label text-xs">State</label>
        <select
          value={filters.state_id}
          onChange={(e) => updateFilter('state_id', e.target.value)}
          className="input-field text-sm"
        >
          <option value="">All States</option>
          {states.map((s) => (
            <option key={s.id} value={s.id}>{s.name}</option>
          ))}
        </select>
      </div>

      {/* Job Type */}
      <div>
        <label className="label text-xs">Job Type</label>
        <div className="space-y-1.5">
          {(jobType.length > 0 ? jobType : ['Full-Time', 'Part-Time', 'Contract', 'Freelance', 'Internship']).map((t) => {
            const val = typeof t === 'object' ? t.value || t.name : t
            const label = typeof t === 'object' ? t.name : t
            return (
              <label key={val} className="flex items-center gap-2 cursor-pointer">
                <input
                  type="radio"
                  name="job_type"
                  value={val}
                  checked={filters.type === val}
                  onChange={() => updateFilter('type', filters.type === val ? '' : val)}
                  className="text-sky-600"
                />
                <span className="text-sm text-slate-600">{label}</span>
              </label>
            )
          })}
        </div>
      </div>

      {/* Experience */}
      {experience.length > 0 && (
        <div>
          <label className="label text-xs">Experience</label>
          <select
            value={filters.experience}
            onChange={(e) => updateFilter('experience', e.target.value)}
            className="input-field text-sm"
          >
            <option value="">Any Experience</option>
            {experience.map((e) => {
              const val = typeof e === 'object' ? e.value || e.name : e
              const label = typeof e === 'object' ? e.name : e
              return <option key={val} value={val}>{label}</option>
            })}
          </select>
        </div>
      )}

      {/* Salary */}
      {salaryRange.length > 0 && (
        <div>
          <label className="label text-xs">Salary Range</label>
          <select
            value={filters.salary}
            onChange={(e) => updateFilter('salary', e.target.value)}
            className="input-field text-sm"
          >
            <option value="">Any Salary</option>
            {salaryRange.map((s) => {
              const val = typeof s === 'object' ? s.value || s.name : s
              const label = typeof s === 'object' ? s.name : s
              return <option key={val} value={val}>{label}</option>
            })}
          </select>
        </div>
      )}
    </div>
  )

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      {/* Search header */}
      <div className="mb-6">
        <div className="flex flex-col sm:flex-row gap-3">
          <div className="relative flex-1">
            <MagnifyingGlassIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
            <input
              type="text"
              placeholder="Search jobs, titles, skills..."
              value={filters.search}
              onChange={(e) => updateFilter('search', e.target.value)}
              className="input-field pl-9"
            />
          </div>
          <button
            onClick={() => setSidebarOpen(true)}
            className="btn-secondary flex items-center gap-2 lg:hidden"
          >
            <AdjustmentsHorizontalIcon className="h-4 w-4" />
            Filters
            {activeFilterCount > 0 && (
              <span className="bg-sky-600 text-white text-xs rounded-full px-1.5 py-0.5">
                {activeFilterCount}
              </span>
            )}
          </button>
        </div>
      </div>

      <div className="flex gap-6">
        {/* Desktop sidebar filters */}
        <aside className="hidden lg:block w-56 xl:w-64 flex-shrink-0">
          <div className="card sticky top-24">
            <FilterPanel />
          </div>
        </aside>

        {/* Jobs list */}
        <div className="flex-1 min-w-0">
          <div className="flex items-center justify-between mb-4">
            <p className="text-sm text-slate-500">
              {loading ? 'Loading...' : `${meta.total || jobs.length} jobs found`}
            </p>
          </div>

          {loading ? (
            <div className="flex justify-center py-16">
              <Spinner />
            </div>
          ) : jobs.length === 0 ? (
            <div className="card text-center py-16">
              <MagnifyingGlassIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
              <p className="text-slate-500 font-medium">No jobs found</p>
              <p className="text-slate-400 text-sm mt-1">Try adjusting your search or filters</p>
              <button onClick={clearFilters} className="btn-primary mt-4">
                Clear Filters
              </button>
            </div>
          ) : (
            <>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {jobs.map((job) => (
                  <JobCard key={job.id} job={job} />
                ))}
              </div>

              <Pagination
                currentPage={meta.current_page}
                lastPage={meta.last_page}
                onPageChange={(page) => setFilters((prev) => ({ ...prev, page }))}
              />
            </>
          )}
        </div>
      </div>

      {/* Mobile filter drawer */}
      {sidebarOpen && (
        <>
          <div
            className="fixed inset-0 z-40 bg-black/30 lg:hidden"
            onClick={() => setSidebarOpen(false)}
          />
          <div className="fixed inset-y-0 right-0 z-50 w-72 bg-white border-l border-slate-200 overflow-y-auto p-5 lg:hidden">
            <div className="flex items-center justify-between mb-5">
              <h3 className="font-semibold text-slate-800">Filters</h3>
              <button
                onClick={() => setSidebarOpen(false)}
                className="p-1.5 rounded-lg hover:bg-slate-100"
              >
                <XMarkIcon className="h-5 w-5 text-slate-500" />
              </button>
            </div>
            <FilterPanel />
            <div className="mt-6">
              <button
                onClick={() => setSidebarOpen(false)}
                className="btn-primary w-full"
              >
                Apply Filters
              </button>
            </div>
          </div>
        </>
      )}
    </div>
  )
}
