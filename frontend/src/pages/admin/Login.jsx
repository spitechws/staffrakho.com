import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import {
  BriefcaseIcon,
  ShieldCheckIcon,
  UserIcon,
  LockClosedIcon,
  EyeIcon,
  EyeSlashIcon,
} from '@heroicons/react/24/outline'
import { adminLogin } from '../../api/auth'
import useAuthStore from '../../store/authStore'
import Spinner from '../../components/Spinner'

export default function AdminLogin() {
  const [showPassword, setShowPassword] = useState(false)
  const navigate = useNavigate()
  const { login: storeLogin, token, userType } = useAuthStore()

  // Already logged in as admin
  if (token && userType === 'admin') {
    navigate('/admin/dashboard', { replace: true })
    return null
  }

  const formik = useFormik({
    initialValues: {
      username: '',
      password: '',
    },
    validationSchema: Yup.object({
      username: Yup.string().required('Username is required'),
      password: Yup.string().required('Password is required'),
    }),
    onSubmit: async (values) => {
      try {
        const res = await adminLogin(values.username, values.password)
        const data = res.data?.data
        if (data?.token) {
          storeLogin({ ...data, user_type: 'admin' })
          toast.success('Admin login successful')
          navigate('/admin/dashboard', { replace: true })
        } else {
          toast.error('Invalid credentials')
        }
      } catch (err) {
        toast.error(err.response?.data?.message || 'Login failed. Check your credentials.')
      }
    },
  })

  return (
    <div className="min-h-screen bg-slate-900 flex items-center justify-center px-4 py-12">
      <div className="w-full max-w-md">
        {/* Logo */}
        <div className="text-center mb-8">
          <div className="inline-flex items-center gap-2 mb-4">
            <div className="bg-sky-500 text-white rounded-xl p-2">
              <BriefcaseIcon className="h-6 w-6" />
            </div>
            <span className="text-2xl font-bold text-white">
              Staff<span className="text-sky-400">Rakho</span>
            </span>
          </div>

          <div className="flex items-center justify-center gap-2 mt-2">
            <ShieldCheckIcon className="h-5 w-5 text-sky-400" />
            <h1 className="text-lg font-semibold text-slate-200">Admin Panel</h1>
          </div>
          <p className="text-sm text-slate-400 mt-1">Sign in to manage the platform</p>
        </div>

        <div className="bg-slate-800 border border-slate-700 rounded-xl p-6">
          <form onSubmit={formik.handleSubmit} className="space-y-4">
            <div>
              <label className="block text-sm font-medium text-slate-300 mb-1">
                Username / Email / Mobile
              </label>
              <div className="relative">
                <UserIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" />
                <input
                  type="text"
                  name="username"
                  value={formik.values.username}
                  onChange={formik.handleChange}
                  onBlur={formik.handleBlur}
                  placeholder="Enter username"
                  className={`w-full bg-slate-700 border rounded-lg px-3 py-2 pl-10 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition-all ${
                    formik.touched.username && formik.errors.username
                      ? 'border-red-500'
                      : 'border-slate-600'
                  }`}
                />
              </div>
              {formik.touched.username && formik.errors.username && (
                <p className="text-red-400 text-xs mt-1">{formik.errors.username}</p>
              )}
            </div>

            <div>
              <label className="block text-sm font-medium text-slate-300 mb-1">Password</label>
              <div className="relative">
                <LockClosedIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" />
                <input
                  type={showPassword ? 'text' : 'password'}
                  name="password"
                  value={formik.values.password}
                  onChange={formik.handleChange}
                  onBlur={formik.handleBlur}
                  placeholder="Enter password"
                  className={`w-full bg-slate-700 border rounded-lg px-3 py-2 pl-10 pr-10 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition-all ${
                    formik.touched.password && formik.errors.password
                      ? 'border-red-500'
                      : 'border-slate-600'
                  }`}
                />
                <button
                  type="button"
                  onClick={() => setShowPassword(!showPassword)}
                  className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300"
                >
                  {showPassword ? <EyeSlashIcon className="h-4 w-4" /> : <EyeIcon className="h-4 w-4" />}
                </button>
              </div>
              {formik.touched.password && formik.errors.password && (
                <p className="text-red-400 text-xs mt-1">{formik.errors.password}</p>
              )}
            </div>

            <button
              type="submit"
              disabled={formik.isSubmitting}
              className="w-full bg-sky-600 hover:bg-sky-700 text-white font-medium py-2.5 rounded-lg transition-colors flex items-center justify-center gap-2 disabled:opacity-60"
            >
              {formik.isSubmitting && <Spinner size="sm" />}
              Sign In as Admin
            </button>
          </form>
        </div>

        <p className="text-center text-sm text-slate-500 mt-6">
          Not an admin?{' '}
          <Link to="/" className="text-sky-400 hover:text-sky-300">
            Go to homepage
          </Link>
        </p>
      </div>
    </div>
  )
}
