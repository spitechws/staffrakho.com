import { NavLink, useNavigate } from 'react-router-dom'
import {
  HomeIcon,
  BriefcaseIcon,
  BuildingOfficeIcon,
  UsersIcon,
  ArrowRightOnRectangleIcon,
} from '@heroicons/react/24/outline'
import useAuthStore from '../store/authStore'
import { adminLogout } from '../api/auth'
import toast from 'react-hot-toast'

const links = [
  { to: '/admin/dashboard', label: 'Dashboard', icon: HomeIcon },
  { to: '/admin/jobs', label: 'Jobs', icon: BriefcaseIcon },
  { to: '/admin/employers', label: 'Employers', icon: BuildingOfficeIcon },
  { to: '/admin/seekers', label: 'Job Seekers', icon: UsersIcon },
]

export default function AdminSidebar({ onClose }) {
  const { logout } = useAuthStore()
  const navigate = useNavigate()

  const handleLogout = async () => {
    try {
      await adminLogout()
    } catch {}
    logout()
    navigate('/admin/login')
    toast.success('Logged out')
    if (onClose) onClose()
  }

  return (
    <nav className="flex flex-col gap-1">
      {links.map(({ to, label, icon: Icon }) => (
        <NavLink
          key={to}
          to={to}
          onClick={onClose}
          className={({ isActive }) =>
            isActive
              ? 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium bg-sky-600 text-white'
              : 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-700 hover:text-white transition-colors'
          }
        >
          <Icon className="h-5 w-5 flex-shrink-0" />
          <span>{label}</span>
        </NavLink>
      ))}

      <hr className="my-2 border-slate-700" />

      <button
        onClick={handleLogout}
        className="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:bg-red-900/30 hover:text-red-400 transition-colors"
      >
        <ArrowRightOnRectangleIcon className="h-5 w-5 flex-shrink-0" />
        <span>Logout</span>
      </button>
    </nav>
  )
}
