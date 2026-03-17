import { useState } from 'react'
import { Link, useNavigate, useLocation } from 'react-router-dom'
import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import { BriefcaseIcon, EyeIcon, EyeSlashIcon } from '@heroicons/react/24/outline'
import { resetPassword } from '../../api/auth'
import Spinner from '../../components/Spinner'

export default function ResetPassword() {
  const [showPassword, setShowPassword] = useState(false)
  const navigate = useNavigate()
  const location = useLocation()
  const { username = '', user_type = 'seeker' } = location.state || {}

  const formik = useFormik({
    initialValues: {
      username,
      user_type,
      otp: '',
      password: '',
      password_confirmation: '',
    },
    validationSchema: Yup.object({
      username: Yup.string().required('Mobile number is required'),
      otp: Yup.string().required('OTP is required'),
      password: Yup.string().min(6, 'Minimum 6 characters').required('Password is required'),
      password_confirmation: Yup.string()
        .oneOf([Yup.ref('password')], 'Passwords do not match')
        .required('Confirm password is required'),
    }),
    onSubmit: async (values) => {
      try {
        await resetPassword(values)
        toast.success('Password reset successful! Please login.')
        navigate('/login', { replace: true })
      } catch (err) {
        toast.error(err.response?.data?.message || 'Failed to reset password. Check your OTP.')
      }
    },
  })

  return (
    <div className="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-12">
      <div className="w-full max-w-md">
        <div className="text-center mb-8">
          <Link to="/" className="inline-flex items-center gap-2 mb-4">
            <div className="bg-sky-600 text-white rounded-xl p-2">
              <BriefcaseIcon className="h-6 w-6" />
            </div>
            <span className="text-2xl font-bold text-slate-800">
              Staff<span className="text-sky-600">Rakho</span>
            </span>
          </Link>
          <h1 className="text-xl font-semibold text-slate-800">Reset Password</h1>
          <p className="text-sm text-slate-500 mt-1">Enter the OTP you received and set a new password</p>
        </div>

        <div className="card">
          <form onSubmit={formik.handleSubmit} className="space-y-4">
            <div>
              <label className="label">Mobile Number</label>
              <input
                type="text"
                name="username"
                value={formik.values.username}
                onChange={formik.handleChange}
                onBlur={formik.handleBlur}
                placeholder="Registered mobile number"
                className={`input-field ${formik.touched.username && formik.errors.username ? 'input-error' : ''}`}
              />
              {formik.touched.username && formik.errors.username && (
                <p className="error-text">{formik.errors.username}</p>
              )}
            </div>

            <div>
              <label className="label">OTP</label>
              <input
                type="text"
                name="otp"
                value={formik.values.otp}
                onChange={formik.handleChange}
                onBlur={formik.handleBlur}
                placeholder="Enter 6-digit OTP"
                maxLength={6}
                className={`input-field ${formik.touched.otp && formik.errors.otp ? 'input-error' : ''}`}
              />
              {formik.touched.otp && formik.errors.otp && (
                <p className="error-text">{formik.errors.otp}</p>
              )}
            </div>

            <div>
              <label className="label">New Password</label>
              <div className="relative">
                <input
                  type={showPassword ? 'text' : 'password'}
                  name="password"
                  value={formik.values.password}
                  onChange={formik.handleChange}
                  onBlur={formik.handleBlur}
                  placeholder="Min. 6 characters"
                  className={`input-field pr-10 ${formik.touched.password && formik.errors.password ? 'input-error' : ''}`}
                />
                <button
                  type="button"
                  onClick={() => setShowPassword(!showPassword)}
                  className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                >
                  {showPassword ? <EyeSlashIcon className="h-4 w-4" /> : <EyeIcon className="h-4 w-4" />}
                </button>
              </div>
              {formik.touched.password && formik.errors.password && (
                <p className="error-text">{formik.errors.password}</p>
              )}
            </div>

            <div>
              <label className="label">Confirm New Password</label>
              <input
                type="password"
                name="password_confirmation"
                value={formik.values.password_confirmation}
                onChange={formik.handleChange}
                onBlur={formik.handleBlur}
                placeholder="Re-enter new password"
                className={`input-field ${formik.touched.password_confirmation && formik.errors.password_confirmation ? 'input-error' : ''}`}
              />
              {formik.touched.password_confirmation && formik.errors.password_confirmation && (
                <p className="error-text">{formik.errors.password_confirmation}</p>
              )}
            </div>

            <button
              type="submit"
              disabled={formik.isSubmitting}
              className="btn-primary w-full flex items-center justify-center gap-2"
            >
              {formik.isSubmitting && <Spinner size="sm" />}
              Reset Password
            </button>

            <p className="text-center text-sm text-slate-500">
              Remember your password?{' '}
              <Link to="/login" className="text-sky-600 hover:text-sky-700 font-medium">
                Sign in
              </Link>
            </p>
          </form>
        </div>
      </div>
    </div>
  )
}
