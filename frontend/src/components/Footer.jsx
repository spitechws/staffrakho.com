import { Link } from 'react-router-dom'
import { BriefcaseIcon } from '@heroicons/react/24/outline'

export default function Footer() {
  return (
    <footer className="bg-white border-t border-slate-200 mt-auto">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
          {/* Brand */}
          <div className="col-span-1 md:col-span-2">
            <Link to="/" className="flex items-center gap-2 mb-3">
              <div className="bg-sky-600 text-white rounded-lg p-1.5">
                <BriefcaseIcon className="h-5 w-5" />
              </div>
              <span className="text-lg font-bold text-slate-800">
                Staff<span className="text-sky-600">Rakho</span>
              </span>
            </Link>
            <p className="text-sm text-slate-500 max-w-xs">
              Connecting talented professionals with great companies. Find your dream job or hire top talent today.
            </p>
          </div>

          {/* Job Seekers */}
          <div>
            <h4 className="text-sm font-semibold text-slate-700 mb-3">For Job Seekers</h4>
            <ul className="space-y-2">
              <li>
                <Link to="/jobs" className="text-sm text-slate-500 hover:text-sky-600 transition-colors">
                  Browse Jobs
                </Link>
              </li>
              <li>
                <Link to="/register" className="text-sm text-slate-500 hover:text-sky-600 transition-colors">
                  Create Profile
                </Link>
              </li>
              <li>
                <Link to="/login" className="text-sm text-slate-500 hover:text-sky-600 transition-colors">
                  Sign In
                </Link>
              </li>
            </ul>
          </div>

          {/* Employers */}
          <div>
            <h4 className="text-sm font-semibold text-slate-700 mb-3">For Employers</h4>
            <ul className="space-y-2">
              <li>
                <Link to="/register" className="text-sm text-slate-500 hover:text-sky-600 transition-colors">
                  Post a Job
                </Link>
              </li>
              <li>
                <Link to="/employer/search-profiles" className="text-sm text-slate-500 hover:text-sky-600 transition-colors">
                  Search Candidates
                </Link>
              </li>
              <li>
                <Link to="/login" className="text-sm text-slate-500 hover:text-sky-600 transition-colors">
                  Employer Login
                </Link>
              </li>
            </ul>
          </div>
        </div>

        <div className="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
          <p className="text-xs text-slate-400">
            &copy; {new Date().getFullYear()} StaffRakho. All rights reserved.
          </p>
          <div className="flex items-center gap-4">
            <Link to="/" className="text-xs text-slate-400 hover:text-slate-600">
              Privacy Policy
            </Link>
            <Link to="/" className="text-xs text-slate-400 hover:text-slate-600">
              Terms of Service
            </Link>
          </div>
        </div>
      </div>
    </footer>
  )
}
