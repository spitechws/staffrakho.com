import { NavLink, useNavigate } from 'react-router-dom'
import {
  HomeIcon,
  BuildingOfficeIcon,
  BriefcaseIcon,
  UsersIcon,
  MagnifyingGlassIcon,
  ChatBubbleLeftRightIcon,
  Cog6ToothIcon,
  ArrowRightOnRectangleIcon,
} from '@heroicons/react/24/outline'
import useAuthStore from '../store/authStore'
import { seekerLogout } from '../api/auth'
import toast from 'react-hot-toast'

const links = [
  { to: '/employer/dashboard', label: 'Dashboard', icon: HomeIcon },
  { to: '/employer/profile', label: 'Company Profile', icon: BuildingOfficeIcon },
  { to: '/employer/jobs', label: 'Manage Jobs', icon: BriefcaseIcon },
  { to: '/employer/applicants', label: 'Applicants', icon: UsersIcon },
  { to: '/employer/search-profiles', label: 'Find Candidates', icon: MagnifyingGlassIcon },
  { to: '/employer/messages', label: 'Messages', icon: ChatBubbleLeftRightIcon },
  { to: '/employer/settings', label: 'Settings', icon: Cog6ToothIcon },
]

export default function EmployerSidebar({ onClose }) {
  const { logout } = useAuthStore()
  const navigate = useNavigate()

  const handleLogout = async () => {
    try {
      await seekerLogout()
    } catch {}
    logout()
    navigate('/')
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
            isActive ? 'sidebar-link-active' : 'sidebar-link-inactive'
          }
        >
          <Icon className="h-5 w-5 flex-shrink-0" />
          <span>{label}</span>
        </NavLink>
      ))}

      <hr className="my-2 border-slate-200" />

      <button
        onClick={handleLogout}
        className="sidebar-link text-slate-600 hover:bg-red-50 hover:text-red-600"
      >
        <ArrowRightOnRectangleIcon className="h-5 w-5 flex-shrink-0" />
        <span>Logout</span>
      </button>
    </nav>
  )
}
