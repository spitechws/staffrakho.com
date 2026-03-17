import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import { BriefcaseIcon, PhoneIcon } from '@heroicons/react/24/outline'
import { forgotPassword } from '../../api/auth'
import Spinner from '../../components/Spinner'

export default function ForgotPassword() {
  const [submitted, setSubmitted] = useState(false)
  const navigate = useNavigate()

  const formik = useFormik({
    initialValues: {
      username: '',
      user_type: 'seeker',
    },
    validationSchema: Yup.object({
      username: Yup.string().required('Mobile number is required'),
      user_type: Yup.string().required(),
    }),
    onSubmit: async (values) => {
      try {
        await forgotPassword(values.username, values.user_type)
        toast.success('OTP sent to your registered mobile number')
        setSubmitted(true)
        setTimeout(() => {
          navigate('/reset-password', {
            state: { username: values.username, user_type: values.user_type },
          })
        }, 2000)
      } catch (err) {
        toast.error(err.response?.data?.message || 'Failed to send OTP. Check your mobile number.')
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
          <h1 className="text-xl font-semibold text-slate-800">Forgot Password</h1>
          <p className="text-sm text-slate-500 mt-1">
            We&apos;ll send an OTP to your registered mobile number
          </p>
        </div>

        <div className="card">
          {submitted ? (
            <div className="text-center py-6">
              <div className="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <PhoneIcon className="h-7 w-7 text-green-600" />
              </div>
              <h3 className="font-semibold text-slate-800 mb-1">OTP Sent!</h3>
              <p className="text-sm text-slate-500">Redirecting to reset password page...</p>
            </div>
          ) : (
            <form onSubmit={formik.handleSubmit} className="space-y-4">
              <div>
                <label className="label">Account Type</label>
                <div className="flex gap-3">
                  {['seeker', 'employer'].map((type) => (
                    <label key={type} className="flex-1 flex items-center gap-2 cursor-pointer">
                      <input
                        type="radio"
                        name="user_type"
                        value={type}
                        checked={formik.values.user_type === type}
                        onChange={formik.handleChange}
                        className="text-sky-600"
                      />
                      <span className="text-sm text-slate-700 capitalize">{type}</span>
                    </label>
                  ))}
                </div>
              </div>

              <div>
                <label className="label">Mobile Number</label>
                <div className="relative">
                  <PhoneIcon className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                  <input
                    type="text"
                    name="username"
                    placeholder="Enter your registered mobile"
                    value={formik.values.username}
                    onChange={formik.handleChange}
                    onBlur={formik.handleBlur}
                    className={`input-field pl-10 ${
                      formik.touched.username && formik.errors.username ? 'input-error' : ''
                    }`}
                  />
                </div>
                {formik.touched.username && formik.errors.username && (
                  <p className="error-text">{formik.errors.username}</p>
                )}
              </div>

              <button
                type="submit"
                disabled={formik.isSubmitting}
                className="btn-primary w-full flex items-center justify-center gap-2"
              >
                {formik.isSubmitting && <Spinner size="sm" />}
                Send OTP
              </button>

              <p className="text-center text-sm text-slate-500">
                Remember your password?{' '}
                <Link to="/login" className="text-sky-600 hover:text-sky-700 font-medium">
                  Sign in
                </Link>
              </p>
            </form>
          )}
        </div>
      </div>
    </div>
  )
}
