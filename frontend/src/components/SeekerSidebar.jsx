import { NavLink, useNavigate } from 'react-router-dom'
import {
  HomeIcon,
  UserIcon,
  BriefcaseIcon,
  HeartIcon,
  ChatBubbleLeftRightIcon,
  Cog6ToothIcon,
  ArrowRightOnRectangleIcon,
} from '@heroicons/react/24/outline'
import useAuthStore from '../store/authStore'
import { seekerLogout } from '../api/auth'
import toast from 'react-hot-toast'

const links = [
  { to: '/seeker/dashboard', label: 'Dashboard', icon: HomeIcon },
  { to: '/seeker/profile', label: 'My Profile', icon: UserIcon },
  { to: '/seeker/applied-jobs', label: 'Applied Jobs', icon: BriefcaseIcon },
  { to: '/seeker/favorite-jobs', label: 'Saved Jobs', icon: HeartIcon },
  { to: '/seeker/messages', label: 'Messages', icon: ChatBubbleLeftRightIcon },
  { to: '/seeker/settings', label: 'Settings', icon: Cog6ToothIcon },
]

export default function SeekerSidebar({ onClose }) {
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
