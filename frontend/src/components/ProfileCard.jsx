import { Link } from 'react-router-dom'
import {
  UserCircleIcon,
  MapPinIcon,
  AcademicCapIcon,
  BriefcaseIcon,
} from '@heroicons/react/24/outline'
import { API_BASE_URL } from '../api/axios'

export default function ProfileCard({ profile, onShortlist, shortlisted }) {
  const photoSrc = profile.photo
    ? `${API_BASE_URL}/${profile.photo}`
    : null

  return (
    <div className="card hover:border-sky-200 transition-all duration-200">
      <div className="flex items-start gap-3">
        {/* Avatar */}
        <div className="flex-shrink-0 w-12 h-12 rounded-full border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden">
          {photoSrc ? (
            <img
              src={photoSrc}
              alt={profile.name || 'Seeker'}
              className="w-full h-full object-cover"
            />
          ) : (
            <UserCircleIcon className="h-8 w-8 text-slate-400" />
          )}
        </div>

        <div className="flex-1 min-w-0">
          <h3 className="font-semibold text-slate-800 text-sm">{profile.name}</h3>

          {profile.headline && (
            <p className="text-xs text-sky-600 mt-0.5">{profile.headline}</p>
          )}

          <div className="flex flex-wrap gap-2 mt-2">
            {(profile.state || profile.city) && (
              <span className="flex items-center gap-1 text-xs text-slate-500">
                <MapPinIcon className="h-3.5 w-3.5" />
                {[profile.city, profile.state].filter(Boolean).join(', ')}
              </span>
            )}
            {profile.education && (
              <span className="flex items-center gap-1 text-xs text-slate-500">
                <AcademicCapIcon className="h-3.5 w-3.5" />
                {profile.education}
              </span>
            )}
            {profile.experience && (
              <span className="flex items-center gap-1 text-xs text-slate-500">
                <BriefcaseIcon className="h-3.5 w-3.5" />
                {profile.experience}
              </span>
            )}
          </div>
        </div>
      </div>

      {/* Skills */}
      {profile.skills && (
        <div className="mt-3 flex flex-wrap gap-1.5">
          {String(profile.skills)
            .split(',')
            .slice(0, 5)
            .map((skill) => (
              <span key={skill.trim()} className="badge badge-gray text-xs">
                {skill.trim()}
              </span>
            ))}
        </div>
      )}

      {/* Actions */}
      <div className="mt-4 flex items-center gap-2">
        <Link
          to={`/employer/search-profiles`}
          state={{ viewId: profile.id }}
          className="flex-1 text-center text-xs font-medium text-sky-600 border border-sky-200 rounded-lg py-1.5 hover:bg-sky-50 transition-colors"
        >
          View Profile
        </Link>
        <button
          onClick={() => onShortlist && onShortlist(profile.id)}
          className={`flex-1 text-center text-xs font-medium rounded-lg py-1.5 transition-colors ${
            shortlisted
              ? 'bg-green-50 text-green-700 border border-green-200'
              : 'border border-slate-200 text-slate-600 hover:bg-slate-50'
          }`}
        >
          {shortlisted ? 'Shortlisted' : 'Shortlist'}
        </button>
      </div>
    </div>
  )
}
