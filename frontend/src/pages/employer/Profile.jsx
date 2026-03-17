import { useState, useEffect, useRef } from 'react'
import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import { BuildingOfficeIcon, ArrowUpTrayIcon } from '@heroicons/react/24/outline'
import { getEmployerProfile, updateEmployerProfile, uploadLogo, uploadBanner } from '../../api/employer'
import useDataStore from '../../store/dataStore'
import useAuthStore from '../../store/authStore'
import { API_BASE_URL } from '../../api/axios'
import Spinner from '../../components/Spinner'

export default function EmployerProfile() {
  const [profile, setProfile] = useState(null)
  const [loading, setLoading] = useState(true)
  const [logoLoading, setLogoLoading] = useState(false)
  const [bannerLoading, setBannerLoading] = useState(false)
  const logoInputRef = useRef()
  const bannerInputRef = useRef()

  const { states, cities, fetchAll, fetchCities } = useDataStore()
  const { updateUser } = useAuthStore()

  useEffect(() => {
    fetchAll()
    getEmployerProfile()
      .then((res) => setProfile(res.data?.data || res.data))
      .catch(() => toast.error('Failed to load profile'))
      .finally(() => setLoading(false))
  }, [fetchAll])

  const formik = useFormik({
    enableReinitialize: true,
    initialValues: {
      cname: profile?.cname || '',
      email: profile?.email || '',
      mobile: profile?.mobile || '',
      industry: profile?.industry || '',
      company_size: profile?.company_size || '',
      website: profile?.website || '',
      established: profile?.established || '',
      state_id: profile?.state_id || '',
      city_id: profile?.city_id || '',
      address: profile?.address || '',
      about: profile?.about || '',
    },
    validationSchema: Yup.object({
      cname: Yup.string().required('Company name is required'),
    }),
    onSubmit: async (values) => {
      try {
        const res = await updateEmployerProfile(values)
        const updated = res.data?.data || res.data
        setProfile(updated)
        updateUser({ cname: updated?.cname })
        toast.success('Profile updated successfully')
      } catch (err) {
        toast.error(err.response?.data?.message || 'Failed to update profile')
      }
    },
  })

  const handleStateChange = (e) => {
    const stateId = e.target.value
    formik.setFieldValue('state_id', stateId)
    formik.setFieldValue('city_id', '')
    if (stateId) fetchCities(stateId)
  }

  useEffect(() => {
    if (profile?.state_id) fetchCities(profile.state_id)
  }, [profile?.state_id, fetchCities])

  const handleLogoUpload = async (e) => {
    const file = e.target.files[0]
    if (!file) return
    const formData = new FormData()
    formData.append('logo', file)
    setLogoLoading(true)
    try {
      const res = await uploadLogo(formData)
      const updated = res.data?.data || res.data
      setProfile((prev) => ({ ...prev, logo: updated?.logo }))
      toast.success('Logo updated')
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to upload logo')
    } finally {
      setLogoLoading(false)
    }
  }

  const handleBannerUpload = async (e) => {
    const file = e.target.files[0]
    if (!file) return
    const formData = new FormData()
    formData.append('banner', file)
    setBannerLoading(true)
    try {
      const res = await uploadBanner(formData)
      const updated = res.data?.data || res.data
      setProfile((prev) => ({ ...prev, banner: updated?.banner }))
      toast.success('Banner updated')
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to upload banner')
    } finally {
      setBannerLoading(false)
    }
  }

  if (loading) {
    return (
      <div className="flex justify-center py-16">
        <Spinner />
      </div>
    )
  }

  const logoSrc = profile?.logo ? `${API_BASE_URL}/${profile.logo}` : null
  const bannerSrc = profile?.banner ? `${API_BASE_URL}/${profile.banner}` : null

  return (
    <div className="space-y-6">
      <h1 className="page-title">Company Profile</h1>

      {/* Banner & Logo */}
      <div className="card">
        <h2 className="section-title mb-4">Company Branding</h2>

        {/* Banner */}
        <div className="mb-5">
          <label className="label">Company Banner</label>
          <div
            className="relative w-full h-36 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center cursor-pointer hover:border-sky-300 transition-colors"
            onClick={() => bannerInputRef.current?.click()}
          >
            {bannerLoading ? (
              <Spinner />
            ) : bannerSrc ? (
              <img src={bannerSrc} alt="Banner" className="w-full h-full object-cover" />
            ) : (
              <div className="text-center">
                <ArrowUpTrayIcon className="h-8 w-8 text-slate-400 mx-auto mb-2" />
                <p className="text-sm text-slate-400">Click to upload banner</p>
                <p className="text-xs text-slate-300 mt-1">Recommended: 1200x300px</p>
              </div>
            )}
            {bannerSrc && (
              <div className="absolute inset-0 bg-black/30 opacity-0 hover:opacity-100 transition-opacity flex items-center justify-center">
                <ArrowUpTrayIcon className="h-6 w-6 text-white" />
              </div>
            )}
          </div>
          <input type="file" accept="image/*" ref={bannerInputRef} onChange={handleBannerUpload} className="hidden" />
        </div>

        {/* Logo */}
        <div>
          <label className="label">Company Logo</label>
          <div className="flex items-center gap-4">
            <div
              className="w-24 h-24 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden cursor-pointer hover:border-sky-300 transition-colors"
              onClick={() => logoInputRef.current?.click()}
            >
              {logoLoading ? (
                <Spinner />
              ) : logoSrc ? (
                <img src={logoSrc} alt="Logo" className="w-full h-full object-cover" />
              ) : (
                <BuildingOfficeIcon className="h-10 w-10 text-slate-300" />
              )}
            </div>
            <div>
              <button
                type="button"
                onClick={() => logoInputRef.current?.click()}
                disabled={logoLoading}
                className="btn-secondary text-sm flex items-center gap-2"
              >
                <ArrowUpTrayIcon className="h-4 w-4" />
                Upload Logo
              </button>
              <p className="text-xs text-slate-400 mt-1.5">PNG, JPG up to 2MB</p>
            </div>
          </div>
          <input type="file" accept="image/*" ref={logoInputRef} onChange={handleLogoUpload} className="hidden" />
        </div>
      </div>

      {/* Company Info Form */}
      <div className="card">
        <h2 className="section-title mb-5">Company Information</h2>
        <form onSubmit={formik.handleSubmit}>
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="label">Company Name *</label>
              <input
                type="text"
                name="cname"
                value={formik.values.cname}
                onChange={formik.handleChange}
                onBlur={formik.handleBlur}
                className={`input-field ${formik.touched.cname && formik.errors.cname ? 'input-error' : ''}`}
              />
              {formik.touched.cname && formik.errors.cname && (
                <p className="error-text">{formik.errors.cname}</p>
              )}
            </div>

            <div>
              <label className="label">Industry</label>
              <input
                type="text"
                name="industry"
                value={formik.values.industry}
                onChange={formik.handleChange}
                className="input-field"
                placeholder="e.g. Information Technology"
              />
            </div>

            <div>
              <label className="label">Email</label>
              <input
                type="email"
                name="email"
                value={formik.values.email}
                onChange={formik.handleChange}
                className="input-field"
              />
            </div>

            <div>
              <label className="label">Mobile</label>
              <input
                type="text"
                name="mobile"
                value={formik.values.mobile}
                onChange={formik.handleChange}
                className="input-field"
                readOnly
              />
            </div>

            <div>
              <label className="label">Website</label>
              <input
                type="url"
                name="website"
                value={formik.values.website}
                onChange={formik.handleChange}
                className="input-field"
                placeholder="https://yourcompany.com"
              />
            </div>

            <div>
              <label className="label">Established Year</label>
              <input
                type="text"
                name="established"
                value={formik.values.established}
                onChange={formik.handleChange}
                className="input-field"
                placeholder="e.g. 2010"
              />
            </div>

            <div>
              <label className="label">Company Size</label>
              <select
                name="company_size"
                value={formik.values.company_size}
                onChange={formik.handleChange}
                className="input-field"
              >
                <option value="">Select size</option>
                <option value="1-10">1-10 employees</option>
                <option value="11-50">11-50 employees</option>
                <option value="51-200">51-200 employees</option>
                <option value="201-500">201-500 employees</option>
                <option value="500+">500+ employees</option>
              </select>
            </div>

            <div>
              <label className="label">State</label>
              <select
                name="state_id"
                value={formik.values.state_id}
                onChange={handleStateChange}
                className="input-field"
              >
                <option value="">Select State</option>
                {states.map((s) => (
                  <option key={s.id} value={s.id}>{s.name}</option>
                ))}
              </select>
            </div>

            <div>
              <label className="label">City</label>
              <select
                name="city_id"
                value={formik.values.city_id}
                onChange={formik.handleChange}
                className="input-field"
              >
                <option value="">Select City</option>
                {cities.map((c) => (
                  <option key={c.id} value={c.id}>{c.name}</option>
                ))}
              </select>
            </div>

            <div className="sm:col-span-2">
              <label className="label">Address</label>
              <input
                type="text"
                name="address"
                value={formik.values.address}
                onChange={formik.handleChange}
                className="input-field"
                placeholder="Full address"
              />
            </div>

            <div className="sm:col-span-2">
              <label className="label">About Company</label>
              <textarea
                name="about"
                value={formik.values.about}
                onChange={formik.handleChange}
                rows={5}
                className="input-field resize-none"
                placeholder="Describe your company..."
              />
            </div>
          </div>

          <div className="mt-5 flex justify-end">
            <button
              type="submit"
              disabled={formik.isSubmitting}
              className="btn-primary flex items-center gap-2"
            >
              {formik.isSubmitting && <Spinner size="sm" />}
              Save Changes
            </button>
          </div>
        </form>
      </div>
    </div>
  )
}
