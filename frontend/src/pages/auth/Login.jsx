import { useState } from 'react'
import { Link, useNavigate, useLocation } from 'react-router-dom'
import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import {
  BriefcaseIcon,
  PhoneIcon,
  LockClosedIcon,
  EyeIcon,
  EyeSlashIcon,
  UserIcon,
} from '@heroicons/react/24/outline'
import { checkMobile, login, adminLogin } from '../../api/auth'
import useAuthStore from '../../store/authStore'
import Spinner from '../../components/Spinner'

export default function Login() {
  const [tab, setTab] = useState('mobile') // 'mobile' | 'admin'
  const [step, setStep] = useState(1) // step 1: enter mobile, step 2: enter password
  const [showPassword, setShowPassword] = useState(false)
  const [checkedMobile, setCheckedMobile] = useState('')
  const navigate = useNavigate()
  const location = useLocation()
  const { login: storeLogin } = useAuthStore()

  const from = location.state?.from?.pathname

  const getRedirectPath = (userType) => {
    if (from && !from.includes('/login')) return from
    if (userType === 'seeker') return '/seeker/dashboard'
    if (userType === 'employer') return '/employer/dashboard'
    if (userType === 'admin') return '/admin/dashboard'
    return '/'
  }

  // Step 1: Check mobile
  const mobileForm = useFormik({
    initialValues: { mobile: '' },
    validationSchema: Yup.object({
      mobile: Yup.string()
        .matches(/^[0-9]{10}$/, 'Enter a valid 10-digit mobile number')
        .required('Mobile number is required'),
    }),
    onSubmit: async (values) => {
      try {
        const res = await checkMobile(values.mobile)
        const { is_registered, user_type } = res.data?.data || {}
        if (is_registered) {
          setCheckedMobile(values.mobile)
          setStep(2)
        } else {
          // New user — redirect to register with mobile pre-filled
          navigate('/register', { state: { mobile: values.mobile } })
        }
      } catch (err) {
        toast.error(err.response?.data?.message || 'Failed to check mobile')
      }
    },
  })

  // Step 2: Enter password
  const passwordForm = useFormik({
    initialValues: { password: '' },
    validationSchema: Yup.object({
      password: Yup.string().required('Password is required'),
    }),
    onSubmit: async (values) => {
      try {
        const res = await login(checkedMobile, values.password)
        const data = res.data?.data
        if (data?.token) {
          storeLogin(data)
          toast.success(`Welcome back, ${data.name || data.cname || 'User'}!`)
          navigate(getRedirectPath(data.user_type), { replace: true })
        } else {
          toast.error('Invalid response from server')
        }
      } catch (err) {
        toast.error(err.response?.data?.message || 'Login failed. Check your password.')
      }
    },
  })

  // Admin login form
  const adminForm = useFormik({
    initialValues: { username: '', password: '' },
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
        toast.error(err.response?.data?.message || 'Login failed')
      }
    },
  })

  return (
    <div className="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-12">
      <div className="w-full max-w-md">
        {/* Logo */}
        <div className="text-center mb-8">
          <Link to="/" className="inline-flex items-center gap-2 mb-4">
            <div className="bg-sky-600 text-white rounded-xl p-2">
              <BriefcaseIcon className="h-6 w-6" />
            </div>
            <span className="text-2xl font-bold text-slate-800">
              Staff<span className="text-sky-600">Rakho</span>
            </span>
          </Link>
          <h1 className="text-xl font-semibold text-slate-800">Sign in to your account</h1>
          <p className="text-sm text-slate-500 mt-1">
            Don&apos;t have an account?{' '}
            <Link to="/register" className="text-sky-600 hover:text-sky-700 font-medium">
              Register
            </Link>
          </p>
        </div>

        <div className="card">
          {/* Tabs */}
          <div className="flex rounded-lg border border-slate-200 p-1 mb-6">
            <button
              onClick={() => { setTab('mobile'); setStep(1) }}
              className={`flex-1 py-2 text-sm font-medium rounded-md transition-colors ${
                tab === 'mobile'
                  ? 'bg-sky-600 text-white'
                  : 'text-slate-600 hover:text-slate-800'
              }`}
            >
              Mobile Login
            </button>
            <button
              onClick={() => setTab('admin')}
              className={`flex-1 py-2 text-sm font-medium rounded-md transition-colors ${
                tab === 'admin'
                  ? 'bg-sky-600 text-white'
                  : 'text-slate-600 hover:text-slate-800'
              }`}
            >
              Admin Login
            </button>
          </div>

          {/* Mobile Login */}
          {tab === 'mobile' && (
            <>
              {step === 1 && (
                <form onSubmit={mobileForm.handleSubmit} className="space-y-4">
                  <div>
                    <label className="label">Mobile Number</label>
                    <div className="relative">
                      <PhoneIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                      <input
                        type="tel"
                        name="mobile"
                        placeholder="Enter 10-digit mobile number"
                        value={mobileForm.values.mobile}
                        onChange={mobileForm.handleChange}
                        onBlur={mobileForm.handleBlur}
                        className={`input-field pl-10 ${
                          mobileForm.touched.mobile && mobileForm.errors.mobile
                            ? 'input-error'
                            : ''
                        }`}
                        maxLength={10}
                      />
                    </div>
                    {mobileForm.touched.mobile && mobileForm.errors.mobile && (
                      <p className="error-text">{mobileForm.errors.mobile}</p>
                    )}
                  </div>

                  <button
                    type="submit"
                    disabled={mobileForm.isSubmitting}
                    className="btn-primary w-full flex items-center justify-center gap-2"
                  >
                    {mobileForm.isSubmitting && <Spinner size="sm" />}
                    Continue
                  </button>
                </form>
              )}

              {step === 2 && (
                <form onSubmit={passwordForm.handleSubmit} className="space-y-4">
                  <div className="bg-sky-50 border border-sky-200 rounded-lg px-4 py-3 text-sm text-sky-700 flex items-center gap-2">
                    <PhoneIcon className="h-4 w-4 flex-shrink-0" />
                    <span>Logging in as <strong>{checkedMobile}</strong></span>
                  </div>

                  <div>
                    <label className="label">Password</label>
                    <div className="relative">
                      <LockClosedIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                      <input
                        type={showPassword ? 'text' : 'password'}
                        name="password"
                        placeholder="Enter your password"
                        value={passwordForm.values.password}
                        onChange={passwordForm.handleChange}
                        onBlur={passwordForm.handleBlur}
                        className={`input-field pl-10 pr-10 ${
                          passwordForm.touched.password && passwordForm.errors.password
                            ? 'input-error'
                            : ''
                        }`}
                      />
                      <button
                        type="button"
                        onClick={() => setShowPassword(!showPassword)}
                        className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                      >
                        {showPassword ? (
                          <EyeSlashIcon className="h-4 w-4" />
                        ) : (
                          <EyeIcon className="h-4 w-4" />
                        )}
                      </button>
                    </div>
                    {passwordForm.touched.password && passwordForm.errors.password && (
                      <p className="error-text">{passwordForm.errors.password}</p>
                    )}
                  </div>

                  <div className="flex items-center justify-between">
                    <button
                      type="button"
                      onClick={() => { setStep(1); passwordForm.resetForm() }}
                      className="text-xs text-slate-500 hover:text-slate-700"
                    >
                      ← Change number
                    </button>
                    <Link
                      to="/forgot-password"
                      className="text-xs text-sky-600 hover:text-sky-700"
                    >
                      Forgot password?
                    </Link>
                  </div>

                  <button
                    type="submit"
                    disabled={passwordForm.isSubmitting}
                    className="btn-primary w-full flex items-center justify-center gap-2"
                  >
                    {passwordForm.isSubmitting && <Spinner size="sm" />}
                    Sign In
                  </button>
                </form>
              )}
            </>
          )}

          {/* Admin Login */}
          {tab === 'admin' && (
            <form onSubmit={adminForm.handleSubmit} className="space-y-4">
              <div>
                <label className="label">Username / Email / Mobile</label>
                <div className="relative">
                  <UserIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                  <input
                    type="text"
                    name="username"
                    placeholder="Enter username"
                    value={adminForm.values.username}
                    onChange={adminForm.handleChange}
                    onBlur={adminForm.handleBlur}
                    className={`input-field pl-10 ${
                      adminForm.touched.username && adminForm.errors.username
                        ? 'input-error'
                        : ''
                    }`}
                  />
                </div>
                {adminForm.touched.username && adminForm.errors.username && (
                  <p className="error-text">{adminForm.errors.username}</p>
                )}
              </div>

              <div>
                <label className="label">Password</label>
                <div className="relative">
                  <LockClosedIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                  <input
                    type={showPassword ? 'text' : 'password'}
                    name="password"
                    placeholder="Enter password"
                    value={adminForm.values.password}
                    onChange={adminForm.handleChange}
                    onBlur={adminForm.handleBlur}
                    className={`input-field pl-10 pr-10 ${
                      adminForm.touched.password && adminForm.errors.password
                        ? 'input-error'
                        : ''
                    }`}
                  />
                  <button
                    type="button"
                    onClick={() => setShowPassword(!showPassword)}
                    className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                  >
                    {showPassword ? (
                      <EyeSlashIcon className="h-4 w-4" />
                    ) : (
                      <EyeIcon className="h-4 w-4" />
                    )}
                  </button>
                </div>
                {adminForm.touched.password && adminForm.errors.password && (
                  <p className="error-text">{adminForm.errors.password}</p>
                )}
              </div>

              <button
                type="submit"
                disabled={adminForm.isSubmitting}
                className="btn-primary w-full flex items-center justify-center gap-2"
              >
                {adminForm.isSubmitting && <Spinner size="sm" />}
                Admin Sign In
              </button>
            </form>
          )}
        </div>
      </div>
    </div>
  )
}
