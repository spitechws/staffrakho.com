import { useState, useEffect } from 'react'
import { Link, useNavigate, useLocation } from 'react-router-dom'
import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import {
  BriefcaseIcon,
  UserIcon,
  BuildingOfficeIcon,
  EyeIcon,
  EyeSlashIcon,
} from '@heroicons/react/24/outline'
import { register } from '../../api/auth'
import useAuthStore from '../../store/authStore'
import Spinner from '../../components/Spinner'

export default function Register() {
  const [userType, setUserType] = useState('seeker')
  const [showPassword, setShowPassword] = useState(false)
  const navigate = useNavigate()
  const location = useLocation()
  const { login: storeLogin } = useAuthStore()

  // Pre-fill mobile from navigation state (coming from Login check-mobile)
  const prefillMobile = location.state?.mobile || ''

  const seekerSchema = Yup.object({
    mobile: Yup.string()
      .matches(/^[0-9]{10}$/, 'Enter a valid 10-digit mobile number')
      .required('Mobile is required'),
    otp: Yup.string().required('OTP is required'),
    name: Yup.string().min(2, 'Name too short').required('Name is required'),
    gender: Yup.string().required('Gender is required'),
    password: Yup.string().min(6, 'Minimum 6 characters').required('Password is required'),
    password_confirmation: Yup.string()
      .oneOf([Yup.ref('password')], 'Passwords do not match')
      .required('Confirm password is required'),
  })

  const employerSchema = Yup.object({
    mobile: Yup.string()
      .matches(/^[0-9]{10}$/, 'Enter a valid 10-digit mobile number')
      .required('Mobile is required'),
    otp: Yup.string().required('OTP is required'),
    cname: Yup.string().min(2, 'Company name too short').required('Company name is required'),
    password: Yup.string().min(6, 'Minimum 6 characters').required('Password is required'),
    password_confirmation: Yup.string()
      .oneOf([Yup.ref('password')], 'Passwords do not match')
      .required('Confirm password is required'),
  })

  const formik = useFormik({
    initialValues: {
      mobile: prefillMobile,
      otp: '',
      name: '',
      cname: '',
      gender: '',
      password: '',
      password_confirmation: '',
    },
    validationSchema: userType === 'seeker' ? seekerSchema : employerSchema,
    enableReinitialize: false,
    onSubmit: async (values) => {
      const payload = {
        user_type: userType,
        mobile: values.mobile,
        otp: values.otp,
        password: values.password,
        password_confirmation: values.password_confirmation,
        ...(userType === 'seeker'
          ? { name: values.name, gender: values.gender }
          : { cname: values.cname }),
      }

      try {
        const res = await register(payload)
        const data = res.data?.data
        if (data?.token) {
          storeLogin(data)
          toast.success('Registration successful! Welcome aboard.')
          if (userType === 'seeker') {
            navigate('/seeker/dashboard', { replace: true })
          } else {
            navigate('/employer/dashboard', { replace: true })
          }
        } else {
          toast.success('Registration successful! Please login.')
          navigate('/login', { replace: true })
        }
      } catch (err) {
        const errors = err.response?.data?.errors
        if (errors) {
          const firstError = Object.values(errors)[0]
          toast.error(Array.isArray(firstError) ? firstError[0] : firstError)
        } else {
          toast.error(err.response?.data?.message || 'Registration failed')
        }
      }
    },
  })

  // Reset form when switching user type
  useEffect(() => {
    formik.setValues({
      mobile: formik.values.mobile || prefillMobile,
      otp: '',
      name: '',
      cname: '',
      gender: '',
      password: '',
      password_confirmation: '',
    })
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [userType])

  const F = formik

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
          <h1 className="text-xl font-semibold text-slate-800">Create your account</h1>
          <p className="text-sm text-slate-500 mt-1">
            Already registered?{' '}
            <Link to="/login" className="text-sky-600 hover:text-sky-700 font-medium">
              Sign in
            </Link>
          </p>
        </div>

        <div className="card">
          {/* User type toggle */}
          <div className="flex rounded-lg border border-slate-200 p-1 mb-6">
            <button
              type="button"
              onClick={() => setUserType('seeker')}
              className={`flex-1 flex items-center justify-center gap-2 py-2 text-sm font-medium rounded-md transition-colors ${
                userType === 'seeker'
                  ? 'bg-sky-600 text-white'
                  : 'text-slate-600 hover:text-slate-800'
              }`}
            >
              <UserIcon className="h-4 w-4" />
              Job Seeker
            </button>
            <button
              type="button"
              onClick={() => setUserType('employer')}
              className={`flex-1 flex items-center justify-center gap-2 py-2 text-sm font-medium rounded-md transition-colors ${
                userType === 'employer'
                  ? 'bg-sky-600 text-white'
                  : 'text-slate-600 hover:text-slate-800'
              }`}
            >
              <BuildingOfficeIcon className="h-4 w-4" />
              Employer
            </button>
          </div>

          {/* OTP notice */}
          {prefillMobile && (
            <div className="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 text-sm text-blue-700 mb-4">
              An OTP has been sent to <strong>{prefillMobile}</strong>. Enter it below to continue.
            </div>
          )}

          <form onSubmit={F.handleSubmit} className="space-y-4">
            {/* Mobile */}
            <div>
              <label className="label">Mobile Number</label>
              <input
                type="tel"
                name="mobile"
                placeholder="10-digit mobile number"
                value={F.values.mobile}
                onChange={F.handleChange}
                onBlur={F.handleBlur}
                maxLength={10}
                className={`input-field ${F.touched.mobile && F.errors.mobile ? 'input-error' : ''}`}
              />
              {F.touched.mobile && F.errors.mobile && (
                <p className="error-text">{F.errors.mobile}</p>
              )}
            </div>

            {/* OTP */}
            <div>
              <label className="label">OTP</label>
              <input
                type="text"
                name="otp"
                placeholder="Enter OTP"
                value={F.values.otp}
                onChange={F.handleChange}
                onBlur={F.handleBlur}
                maxLength={6}
                className={`input-field ${F.touched.otp && F.errors.otp ? 'input-error' : ''}`}
              />
              {F.touched.otp && F.errors.otp && (
                <p className="error-text">{F.errors.otp}</p>
              )}
            </div>

            {/* Seeker: Name + Gender */}
            {userType === 'seeker' && (
              <>
                <div>
                  <label className="label">Full Name</label>
                  <input
                    type="text"
                    name="name"
                    placeholder="Your full name"
                    value={F.values.name}
                    onChange={F.handleChange}
                    onBlur={F.handleBlur}
                    className={`input-field ${F.touched.name && F.errors.name ? 'input-error' : ''}`}
                  />
                  {F.touched.name && F.errors.name && (
                    <p className="error-text">{F.errors.name}</p>
                  )}
                </div>

                <div>
                  <label className="label">Gender</label>
                  <select
                    name="gender"
                    value={F.values.gender}
                    onChange={F.handleChange}
                    onBlur={F.handleBlur}
                    className={`input-field ${F.touched.gender && F.errors.gender ? 'input-error' : ''}`}
                  >
                    <option value="">Select gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                  </select>
                  {F.touched.gender && F.errors.gender && (
                    <p className="error-text">{F.errors.gender}</p>
                  )}
                </div>
              </>
            )}

            {/* Employer: Company name */}
            {userType === 'employer' && (
              <div>
                <label className="label">Company Name</label>
                <input
                  type="text"
                  name="cname"
                  placeholder="Your company name"
                  value={F.values.cname}
                  onChange={F.handleChange}
                  onBlur={F.handleBlur}
                  className={`input-field ${F.touched.cname && F.errors.cname ? 'input-error' : ''}`}
                />
                {F.touched.cname && F.errors.cname && (
                  <p className="error-text">{F.errors.cname}</p>
                )}
              </div>
            )}

            {/* Password */}
            <div>
              <label className="label">Password</label>
              <div className="relative">
                <input
                  type={showPassword ? 'text' : 'password'}
                  name="password"
                  placeholder="Min. 6 characters"
                  value={F.values.password}
                  onChange={F.handleChange}
                  onBlur={F.handleBlur}
                  className={`input-field pr-10 ${F.touched.password && F.errors.password ? 'input-error' : ''}`}
                />
                <button
                  type="button"
                  onClick={() => setShowPassword(!showPassword)}
                  className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                >
                  {showPassword ? <EyeSlashIcon className="h-4 w-4" /> : <EyeIcon className="h-4 w-4" />}
                </button>
              </div>
              {F.touched.password && F.errors.password && (
                <p className="error-text">{F.errors.password}</p>
              )}
            </div>

            {/* Confirm password */}
            <div>
              <label className="label">Confirm Password</label>
              <input
                type="password"
                name="password_confirmation"
                placeholder="Re-enter password"
                value={F.values.password_confirmation}
                onChange={F.handleChange}
                onBlur={F.handleBlur}
                className={`input-field ${F.touched.password_confirmation && F.errors.password_confirmation ? 'input-error' : ''}`}
              />
              {F.touched.password_confirmation && F.errors.password_confirmation && (
                <p className="error-text">{F.errors.password_confirmation}</p>
              )}
            </div>

            <button
              type="submit"
              disabled={F.isSubmitting}
              className="btn-primary w-full flex items-center justify-center gap-2"
            >
              {F.isSubmitting && <Spinner size="sm" />}
              Create Account
            </button>
          </form>
        </div>
      </div>
    </div>
  )
}
