import { useState } from 'react'
import { Outlet, Link } from 'react-router-dom'
import { Bars3Icon, XMarkIcon, BriefcaseIcon } from '@heroicons/react/24/outline'
import SeekerSidebar from '../components/SeekerSidebar'
import useAuthStore from '../store/authStore'

export default function SeekerLayout() {
  const [sidebarOpen, setSidebarOpen] = useState(false)
  const { user } = useAuthStore()

  return (
    <div className="min-h-screen flex bg-slate-50">
      {/* Desktop sidebar */}
      <aside className="hidden lg:flex lg:flex-col lg:w-60 xl:w-64 bg-white border-r border-slate-200 flex-shrink-0">
        {/* Brand */}
        <div className="h-16 flex items-center px-5 border-b border-slate-200">
          <Link to="/" className="flex items-center gap-2">
            <div className="bg-sky-600 text-white rounded-lg p-1.5">
              <BriefcaseIcon className="h-4 w-4" />
            </div>
            <span className="text-base font-bold text-slate-800">
              Staff<span className="text-sky-600">Rakho</span>
            </span>
          </Link>
        </div>

        {/* User info */}
        <div className="px-5 py-4 border-b border-slate-100">
          <p className="text-xs text-slate-400 font-medium uppercase tracking-wider mb-1">Seeker</p>
          <p className="text-sm font-semibold text-slate-700 truncate">{user?.name || 'My Account'}</p>
        </div>

        {/* Nav */}
        <div className="flex-1 overflow-y-auto px-3 py-4">
          <SeekerSidebar />
        </div>
      </aside>

      {/* Mobile sidebar overlay */}
      {sidebarOpen && (
        <div
          className="fixed inset-0 z-40 bg-black/30 lg:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      {/* Mobile sidebar drawer */}
      <aside
        className={`fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 transform transition-transform duration-200 lg:hidden ${
          sidebarOpen ? 'translate-x-0' : '-translate-x-full'
        }`}
      >
        <div className="h-16 flex items-center justify-between px-5 border-b border-slate-200">
          <Link to="/" className="flex items-center gap-2">
            <div className="bg-sky-600 text-white rounded-lg p-1.5">
              <BriefcaseIcon className="h-4 w-4" />
            </div>
            <span className="text-base font-bold text-slate-800">
              Staff<span className="text-sky-600">Rakho</span>
            </span>
          </Link>
          <button
            onClick={() => setSidebarOpen(false)}
            className="p-1.5 rounded-lg hover:bg-slate-100"
          >
            <XMarkIcon className="h-5 w-5 text-slate-500" />
          </button>
        </div>
        <div className="px-3 py-4">
          <SeekerSidebar onClose={() => setSidebarOpen(false)} />
        </div>
      </aside>

      {/* Main content */}
      <div className="flex-1 flex flex-col min-w-0">
        {/* Mobile topbar */}
        <header className="lg:hidden h-14 bg-white border-b border-slate-200 flex items-center px-4 gap-3">
          <button
            onClick={() => setSidebarOpen(true)}
            className="p-2 rounded-lg text-slate-600 hover:bg-slate-100"
          >
            <Bars3Icon className="h-5 w-5" />
          </button>
          <Link to="/" className="flex items-center gap-2">
            <div className="bg-sky-600 text-white rounded-lg p-1">
              <BriefcaseIcon className="h-4 w-4" />
            </div>
            <span className="text-sm font-bold text-slate-800">
              Staff<span className="text-sky-600">Rakho</span>
            </span>
          </Link>
        </header>

        <main className="flex-1 p-4 sm:p-6 overflow-auto">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
