import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import { HeartIcon, BriefcaseIcon, TrashIcon } from '@heroicons/react/24/outline'
import { getFavoriteJobs, removeFavoriteJob } from '../../api/seeker'
import Spinner from '../../components/Spinner'
import JobCard from '../../components/JobCard'
import toast from 'react-hot-toast'

export default function FavoriteJobs() {
  const [favorites, setFavorites] = useState([])
  const [loading, setLoading] = useState(true)
  const [removing, setRemoving] = useState(null)

  useEffect(() => {
    getFavoriteJobs()
      .then((res) => setFavorites(res.data?.data || res.data || []))
      .catch(() => toast.error('Failed to load saved jobs'))
      .finally(() => setLoading(false))
  }, [])

  const handleRemove = async (id, e) => {
    e.preventDefault()
    e.stopPropagation()
    if (!window.confirm('Remove this job from favorites?')) return
    setRemoving(id)
    try {
      await removeFavoriteJob(id)
      setFavorites((prev) => prev.filter((f) => f.id !== id))
      toast.success('Removed from favorites')
    } catch {
      toast.error('Failed to remove')
    } finally {
      setRemoving(null)
    }
  }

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
        <h1 className="page-title">Saved Jobs</h1>
        <p className="text-sm text-slate-500 mt-1">{favorites.length} saved job{favorites.length !== 1 ? 's' : ''}</p>
      </div>

      {favorites.length === 0 ? (
        <div className="card text-center py-16">
          <HeartIcon className="h-12 w-12 text-slate-300 mx-auto mb-3" />
          <p className="text-slate-500 font-medium">No saved jobs yet</p>
          <p className="text-slate-400 text-sm mt-1">Save jobs you&apos;re interested in to review them later</p>
          <Link to="/jobs" className="btn-primary mt-4 inline-block">
            Browse Jobs
          </Link>
        </div>
      ) : (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
          {favorites.map((item) => {
            const job = item.job || item
            return (
              <div key={item.id} className="relative">
                <JobCard job={job} />
                <button
                  onClick={(e) => handleRemove(item.id, e)}
                  disabled={removing === item.id}
                  className="absolute top-3 right-3 p-1.5 bg-white border border-slate-200 rounded-lg text-slate-400 hover:text-red-500 hover:border-red-200 transition-colors z-10"
                  title="Remove from favorites"
                >
                  {removing === item.id ? (
                    <Spinner size="sm" />
                  ) : (
                    <TrashIcon className="h-4 w-4" />
                  )}
                </button>
              </div>
            )
          })}
        </div>
      )}
    </div>
  )
}
