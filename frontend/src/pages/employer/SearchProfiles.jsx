import { useState, useEffect } from 'react'
import { MagnifyingGlassIcon } from '@heroicons/react/24/outline'
import { searchProfiles, shortlistProfile } from '../../api/profile'
import useDataStore from '../../store/dataStore'
import ProfileCard from '../../components/ProfileCard'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function SearchProfiles() {
  const [profiles, setProfiles] = useState([])
  const [loading, setLoading] = useState(false)
  const [shortlisted, setShortlisted] = useState(new Set())

  const { categories, states, cities, fetchAll, fetchCities } = useDataStore()

  const [filters, setFilters] = useState({
    name: '',
    category_id: '',
    state_id: '',
    city_id: '',
  })

  useEffect(() => {
    fetchAll()
  }, [fetchAll])

  const handleSearch = async (e) => {
    e?.preventDefault()
    setLoading(true)
    try {
      const params = Object.fromEntries(
        Object.entries(filters).filter(([, v]) => v !== '')
      )
      const res = await searchProfiles(params)
      setProfiles(res.data?.data || res.data || [])
    } catch {
      toast.error('Failed to search profiles')
    } finally {
      setLoading(false)
    }
  }

  const handleStateChange = (e) => {
    const stateId = e.target.value
    setFilters((prev) => ({ ...prev, state_id: stateId, city_id: '' }))
    if (stateId) fetchCities(stateId)
  }

  const handleShortlist = async (seekerId) => {
    try {
      await shortlistProfile(seekerId)
      setShortlisted((prev) => new Set([...prev, seekerId]))
      toast.success('Profile shortlisted')
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to shortlist')
    }
  }

  return (
    <div className="space-y-5">
      <div>
        <h1 className="page-title">Find Candidates</h1>
        <p className="text-sm text-slate-500 mt-1">Search and filter job seekers to find the perfect fit</p>
      </div>

      {/* Search form */}
      <div className="card">
        <form onSubmit={handleSearch}>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
              <label className="label">Name / Keywords</label>
              <div className="relative">
                <MagnifyingGlassIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                <input
                  type="text"
                  value={filters.name}
                  onChange={(e) => setFilters((prev) => ({ ...prev, name: e.target.value }))}
                  placeholder="Search by name..."
                  className="input-field pl-9"
                />
              </div>
            </div>

            <div>
              <label className="label">Category</label>
              <select
                value={filters.category_id}
                onChange={(e) => setFilters((prev) => ({ ...prev, category_id: e.target.value }))}
                className="input-field"
              >
                <option value="">All Categories</option>
                {categories.map((c) => (
                  <option key={c.id} value={c.id}>{c.name}</option>
                ))}
              </select>
            </div>

            <div>
              <label className="label">State</label>
              <select
                value={filters.state_id}
                onChange={handleStateChange}
                className="input-field"
              >
                <option value="">All States</option>
                {states.map((s) => (
                  <option key={s.id} value={s.id}>{s.name}</option>
                ))}
              </select>
            </div>

            <div>
              <label className="label">City</label>
              <select
                value={filters.city_id}
                onChange={(e) => setFilters((prev) => ({ ...prev, city_id: e.target.value }))}
                className="input-field"
              >
                <option value="">All Cities</option>
                {cities.map((c) => (
                  <option key={c.id} value={c.id}>{c.name}</option>
                ))}
              </select>
            </div>
          </div>

          <div className="mt-4 flex gap-3">
            <button type="submit" disabled={loading} className="btn-primary flex items-center gap-2">
              {loading ? <Spinner size="sm" /> : <MagnifyingGlassIcon className="h-4 w-4" />}
              Search
            </button>
            <button
              type="button"
              onClick={() => {
                setFilters({ name: '', category_id: '', state_id: '', city_id: '' })
                setProfiles([])
              }}
              className="btn-secondary"
            >
              Clear
            </button>
          </div>
        </form>
      </div>

      {/* Results */}
      {loading ? (
        <div className="flex justify-center py-16">
          <Spinner />
        </div>
      ) : profiles.length > 0 ? (
        <>
          <p className="text-sm text-slate-500">{profiles.length} candidate{profiles.length !== 1 ? 's' : ''} found</p>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {profiles.map((profile) => (
              <ProfileCard
                key={profile.id}
                profile={profile}
                onShortlist={handleShortlist}
                shortlisted={shortlisted.has(profile.id)}
              />
            ))}
          </div>
        </>
      ) : (
        <div className="card text-center py-16">
          <MagnifyingGlassIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
          <p className="text-slate-500 font-medium">Search for candidates above</p>
          <p className="text-slate-400 text-sm mt-1">Use the filters to find job seekers that match your requirements</p>
        </div>
      )}
    </div>
  )
}
