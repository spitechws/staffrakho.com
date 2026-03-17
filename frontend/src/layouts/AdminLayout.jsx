import { useState } from 'react'
import { Outlet, Link } from 'react-router-dom'
import { Bars3Icon, XMarkIcon, BriefcaseIcon, ShieldCheckIcon } from '@heroicons/react/24/outline'
import AdminSidebar from '../components/AdminSidebar'
import useAuthStore from '../store/authStore'

export default function AdminLayout() {
  const [sidebarOpen, setSidebarOpen] = useState(false)
  const { user } = useAuthStore()

  return (
    <div className="min-h-screen flex bg-slate-50">
      {/* Desktop sidebar */}
      <aside className="hidden lg:flex lg:flex-col lg:w-60 xl:w-64 bg-slate-900 flex-shrink-0">
        <div className="h-16 flex items-center px-5 border-b border-slate-700">
          <Link to="/" className="flex items-center gap-2">
            <div className="bg-sky-500 text-white rounded-lg p-1.5">
              <BriefcaseIcon className="h-4 w-4" />
            </div>
            <span className="text-base font-bold text-white">
              Staff<span className="text-sky-400">Rakho</span>
            </span>
          </Link>
        </div>

        <div className="px-5 py-4 border-b border-slate-700">
          <div className="flex items-center gap-2 mb-1">
            <ShieldCheckIcon className="h-4 w-4 text-sky-400" />
            <p className="text-xs text-slate-400 font-medium uppercase tracking-wider">Admin</p>
          </div>
          <p className="text-sm font-semibold text-slate-200 truncate">{user?.name || 'Administrator'}</p>
        </div>

        <div className="flex-1 overflow-y-auto px-3 py-4">
          <AdminSidebar />
        </div>
      </aside>

      {/* Mobile overlay */}
      {sidebarOpen && (
        <div
          className="fixed inset-0 z-40 bg-black/40 lg:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      {/* Mobile drawer */}
      <aside
        className={`fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 transform transition-transform duration-200 lg:hidden ${
          sidebarOpen ? 'translate-x-0' : '-translate-x-full'
        }`}
      >
        <div className="h-16 flex items-center justify-between px-5 border-b border-slate-700">
          <Link to="/" className="flex items-center gap-2">
            <div className="bg-sky-500 text-white rounded-lg p-1.5">
              <BriefcaseIcon className="h-4 w-4" />
            </div>
            <span className="text-base font-bold text-white">
              Staff<span className="text-sky-400">Rakho</span>
            </span>
          </Link>
          <button
            onClick={() => setSidebarOpen(false)}
            className="p-1.5 rounded-lg hover:bg-slate-700"
          >
            <XMarkIcon className="h-5 w-5 text-slate-400" />
          </button>
        </div>
        <div className="px-3 py-4">
          <AdminSidebar onClose={() => setSidebarOpen(false)} />
        </div>
      </aside>

      <div className="flex-1 flex flex-col min-w-0">
        <header className="lg:hidden h-14 bg-white border-b border-slate-200 flex items-center px-4 gap-3">
          <button
            onClick={() => setSidebarOpen(true)}
            className="p-2 rounded-lg text-slate-600 hover:bg-slate-100"
          >
            <Bars3Icon className="h-5 w-5" />
          </button>
          <span className="text-sm font-bold text-slate-800">
            Staff<span className="text-sky-600">Rakho</span> <span className="text-slate-400 font-normal">Admin</span>
          </span>
        </header>

        <main className="flex-1 p-4 sm:p-6 overflow-auto">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
