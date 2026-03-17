import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import { LockClosedIcon, EyeIcon, EyeSlashIcon } from '@heroicons/react/24/outline'
import { useState } from 'react'
import { changePassword } from '../../api/auth'
import Spinner from '../../components/Spinner'
import useAuthStore from '../../store/authStore'
import { useNavigate } from 'react-router-dom'
import { seekerLogout } from '../../api/auth'

export default function SeekerSettings() {
  const [showCurrent, setShowCurrent] = useState(false)
  const [showNew, setShowNew] = useState(false)
  const { logout } = useAuthStore()
  const navigate = useNavigate()

  const formik = useFormik({
    initialValues: {
      current_password: '',
      password: '',
      password_confirmation: '',
    },
    validationSchema: Yup.object({
      current_password: Yup.string().required('Current password is required'),
      password: Yup.string().min(6, 'Minimum 6 characters').required('New password is required'),
      password_confirmation: Yup.string()
        .oneOf([Yup.ref('password')], 'Passwords do not match')
        .required('Confirm password is required'),
    }),
    onSubmit: async (values, { resetForm }) => {
      try {
        await changePassword(values)
        toast.success('Password changed successfully')
        resetForm()
      } catch (err) {
        toast.error(err.response?.data?.message || 'Failed to change password')
      }
    },
  })

  const handleDeleteAccount = async () => {
    if (!window.confirm('Are you sure you want to delete your account? This action cannot be undone.')) return
    try {
      await seekerLogout()
    } catch {}
    logout()
    navigate('/')
    toast.success('Account deleted')
  }

  return (
    <div className="space-y-6 max-w-lg">
      <h1 className="page-title">Settings</h1>

      {/* Change Password */}
      <div className="card">
        <div className="flex items-center gap-3 mb-5">
          <div className="p-2 bg-sky-50 rounded-lg">
            <LockClosedIcon className="h-5 w-5 text-sky-600" />
          </div>
          <div>
            <h2 className="font-semibold text-slate-800">Change Password</h2>
            <p className="text-xs text-slate-500 mt-0.5">Update your account password</p>
          </div>
        </div>

        <form onSubmit={formik.handleSubmit} className="space-y-4">
          <div>
            <label className="label">Current Password</label>
            <div className="relative">
              <input
                type={showCurrent ? 'text' : 'password'}
                name="current_password"
                value={formik.values.current_password}
                onChange={formik.handleChange}
                onBlur={formik.handleBlur}
                placeholder="Enter current password"
                className={`input-field pr-10 ${
                  formik.touched.current_password && formik.errors.current_password ? 'input-error' : ''
                }`}
              />
              <button
                type="button"
                onClick={() => setShowCurrent(!showCurrent)}
                className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
              >
                {showCurrent ? <EyeSlashIcon className="h-4 w-4" /> : <EyeIcon className="h-4 w-4" />}
              </button>
            </div>
            {formik.touched.current_password && formik.errors.current_password && (
              <p className="error-text">{formik.errors.current_password}</p>
            )}
          </div>

          <div>
            <label className="label">New Password</label>
            <div className="relative">
              <input
                type={showNew ? 'text' : 'password'}
                name="password"
                value={formik.values.password}
                onChange={formik.handleChange}
                onBlur={formik.handleBlur}
                placeholder="Min. 6 characters"
                className={`input-field pr-10 ${
                  formik.touched.password && formik.errors.password ? 'input-error' : ''
                }`}
              />
              <button
                type="button"
                onClick={() => setShowNew(!showNew)}
                className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
              >
                {showNew ? <EyeSlashIcon className="h-4 w-4" /> : <EyeIcon className="h-4 w-4" />}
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
              className={`input-field ${
                formik.touched.password_confirmation && formik.errors.password_confirmation ? 'input-error' : ''
              }`}
            />
            {formik.touched.password_confirmation && formik.errors.password_confirmation && (
              <p className="error-text">{formik.errors.password_confirmation}</p>
            )}
          </div>

          <button
            type="submit"
            disabled={formik.isSubmitting}
            className="btn-primary flex items-center gap-2"
          >
            {formik.isSubmitting && <Spinner size="sm" />}
            Update Password
          </button>
        </form>
      </div>

      {/* Danger zone */}
      <div className="card border-red-200">
        <h2 className="font-semibold text-slate-800 mb-1">Danger Zone</h2>
        <p className="text-sm text-slate-500 mb-4">
          Once you delete your account, all your data will be permanently removed.
        </p>
        <button
          onClick={handleDeleteAccount}
          className="btn-danger text-sm"
        >
          Delete Account
        </button>
      </div>
    </div>
  )
}
