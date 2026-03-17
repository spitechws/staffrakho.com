import { useState } from 'react'
import { Link, NavLink, useNavigate } from 'react-router-dom'
import {
  Bars3Icon,
  XMarkIcon,
  BriefcaseIcon,
  UserCircleIcon,
  ChevronDownIcon,
} from '@heroicons/react/24/outline'
import useAuthStore from '../store/authStore'
import { seekerLogout, adminLogout } from '../api/auth'
import toast from 'react-hot-toast'

export default function Navbar() {
  const [menuOpen, setMenuOpen] = useState(false)
  const [dropdownOpen, setDropdownOpen] = useState(false)
  const { user, token, userType, logout } = useAuthStore()
  const navigate = useNavigate()

  const handleLogout = async () => {
    try {
      if (userType === 'admin') {
        await adminLogout()
      } else {
        await seekerLogout()
      }
    } catch {
      // Ignore logout API errors
    }
    logout()
    navigate('/')
    toast.success('Logged out successfully')
  }

  const dashboardPath =
    userType === 'seeker'
      ? '/seeker/dashboard'
      : userType === 'employer'
      ? '/employer/dashboard'
      : userType === 'admin'
      ? '/admin/dashboard'
      : '/login'

  return (
    <header className="bg-white border-b border-slate-200 sticky top-0 z-50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-16">
          {/* Logo */}
          <Link to="/" className="flex items-center gap-2 flex-shrink-0">
            <div className="bg-sky-600 text-white rounded-lg p-1.5">
              <BriefcaseIcon className="h-5 w-5" />
            </div>
            <span className="text-lg font-bold text-slate-800">
              Staff<span className="text-sky-600">Rakho</span>
            </span>
          </Link>

          {/* Desktop nav */}
          <nav className="hidden md:flex items-center gap-1">
            <NavLink
              to="/"
              end
              className={({ isActive }) =>
                `px-3 py-2 rounded-lg text-sm font-medium transition-colors ${
                  isActive
                    ? 'bg-sky-50 text-sky-700'
                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                }`
              }
            >
              Home
            </NavLink>
            <NavLink
              to="/jobs"
              className={({ isActive }) =>
                `px-3 py-2 rounded-lg text-sm font-medium transition-colors ${
                  isActive
                    ? 'bg-sky-50 text-sky-700'
                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                }`
              }
            >
              Browse Jobs
            </NavLink>
          </nav>

          {/* Desktop auth */}
          <div className="hidden md:flex items-center gap-3">
            {token && user ? (
              <div className="relative">
                <button
                  onClick={() => setDropdownOpen(!dropdownOpen)}
                  className="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors border border-slate-200"
                >
                  <UserCircleIcon className="h-5 w-5 text-slate-500" />
                  <span className="max-w-[120px] truncate">{user.name || user.cname || 'Account'}</span>
                  <ChevronDownIcon className="h-4 w-4 text-slate-400" />
                </button>
                {dropdownOpen && (
                  <div
                    className="absolute right-0 mt-1 w-52 bg-white border border-slate-200 rounded-xl shadow-sm py-1 z-50"
                    onMouseLeave={() => setDropdownOpen(false)}
                  >
                    <Link
                      to={dashboardPath}
                      onClick={() => setDropdownOpen(false)}
                      className="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                    >
                      Dashboard
                    </Link>
                    {userType === 'seeker' && (
                      <>
                        <Link
                          to="/seeker/profile"
                          onClick={() => setDropdownOpen(false)}
                          className="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                        >
                          Profile
                        </Link>
                        <Link
                          to="/seeker/applied-jobs"
                          onClick={() => setDropdownOpen(false)}
                          className="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                        >
                          Applied Jobs
                        </Link>
                      </>
                    )}
                    {userType === 'employer' && (
                      <>
                        <Link
                          to="/employer/jobs"
                          onClick={() => setDropdownOpen(false)}
                          className="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                        >
                          Manage Jobs
                        </Link>
                      </>
                    )}
                    <hr className="my-1 border-slate-100" />
                    <button
                      onClick={() => {
                        setDropdownOpen(false)
                        handleLogout()
                      }}
                      className="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50"
                    >
                      Logout
                    </button>
                  </div>
                )}
              </div>
            ) : (
              <>
                <Link to="/login" className="btn-secondary text-sm py-2">
                  Login
                </Link>
                <Link to="/register" className="btn-primary text-sm py-2">
                  Register
                </Link>
              </>
            )}
          </div>

          {/* Mobile hamburger */}
          <button
            onClick={() => setMenuOpen(!menuOpen)}
            className="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100"
          >
            {menuOpen ? (
              <XMarkIcon className="h-6 w-6" />
            ) : (
              <Bars3Icon className="h-6 w-6" />
            )}
          </button>
        </div>

        {/* Mobile menu */}
        {menuOpen && (
          <div className="md:hidden border-t border-slate-100 py-3 space-y-1">
            <NavLink
              to="/"
              end
              onClick={() => setMenuOpen(false)}
              className={({ isActive }) =>
                `block px-3 py-2 rounded-lg text-sm font-medium ${
                  isActive
                    ? 'bg-sky-50 text-sky-700'
                    : 'text-slate-600 hover:bg-slate-50'
                }`
              }
            >
              Home
            </NavLink>
            <NavLink
              to="/jobs"
              onClick={() => setMenuOpen(false)}
              className={({ isActive }) =>
                `block px-3 py-2 rounded-lg text-sm font-medium ${
                  isActive
                    ? 'bg-sky-50 text-sky-700'
                    : 'text-slate-600 hover:bg-slate-50'
                }`
              }
            >
              Browse Jobs
            </NavLink>
            {token && user ? (
              <>
                <Link
                  to={dashboardPath}
                  onClick={() => setMenuOpen(false)}
                  className="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50"
                >
                  Dashboard
                </Link>
                <button
                  onClick={() => {
                    setMenuOpen(false)
                    handleLogout()
                  }}
                  className="w-full text-left px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50"
                >
                  Logout
                </button>
              </>
            ) : (
              <div className="flex gap-2 pt-2">
                <Link
                  to="/login"
                  onClick={() => setMenuOpen(false)}
                  className="flex-1 btn-secondary text-sm py-2 text-center"
                >
                  Login
                </Link>
                <Link
                  to="/register"
                  onClick={() => setMenuOpen(false)}
                  className="flex-1 btn-primary text-sm py-2 text-center"
                >
                  Register
                </Link>
              </div>
            )}
          </div>
        )}
      </div>
    </header>
  )
}
