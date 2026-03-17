import { useState, useEffect, useRef } from 'react'
import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import {
  UserCircleIcon,
  PencilIcon,
  TrashIcon,
  PlusIcon,
  ArrowUpTrayIcon,
  DocumentArrowDownIcon,
} from '@heroicons/react/24/outline'
import {
  getSeekerProfile,
  updatePersonalDetails,
  uploadPhoto,
  uploadResume,
  getWorkExperiences,
  createWorkExperience,
  updateWorkExperience,
  deleteWorkExperience,
} from '../../api/seeker'
import useDataStore from '../../store/dataStore'
import useAuthStore from '../../store/authStore'
import { API_BASE_URL } from '../../api/axios'
import Spinner from '../../components/Spinner'

export default function SeekerProfile() {
  const [profile, setProfile] = useState(null)
  const [loading, setLoading] = useState(true)
  const [photoLoading, setPhotoLoading] = useState(false)
  const [resumeLoading, setResumeLoading] = useState(false)
  const [experiences, setExperiences] = useState([])
  const [showExpForm, setShowExpForm] = useState(false)
  const [editingExp, setEditingExp] = useState(null)
  const photoInputRef = useRef()
  const resumeInputRef = useRef()

  const { states, cities, fetchAll, fetchCities } = useDataStore()
  const { updateUser } = useAuthStore()

  useEffect(() => {
    fetchAll()
    Promise.all([getSeekerProfile(), getWorkExperiences()])
      .then(([profileRes, expRes]) => {
        setProfile(profileRes.data?.data || profileRes.data)
        setExperiences(expRes.data?.data || expRes.data || [])
      })
      .catch(() => toast.error('Failed to load profile'))
      .finally(() => setLoading(false))
  }, [fetchAll])

  const personalForm = useFormik({
    enableReinitialize: true,
    initialValues: {
      name: profile?.name || '',
      gender: profile?.gender || '',
      dob: profile?.dob || '',
      mobile: profile?.mobile || '',
      email: profile?.email || '',
      state_id: profile?.state_id || '',
      city_id: profile?.city_id || '',
      education: profile?.education || '',
      experience: profile?.experience || '',
      current_salary: profile?.current_salary || '',
      expected_salary: profile?.expected_salary || '',
      skills: profile?.skills || '',
      about: profile?.about || '',
    },
    validationSchema: Yup.object({
      name: Yup.string().required('Name is required'),
    }),
    onSubmit: async (values) => {
      try {
        const res = await updatePersonalDetails(values)
        const updated = res.data?.data || res.data
        setProfile(updated)
        updateUser({ name: updated?.name })
        toast.success('Profile updated successfully')
      } catch (err) {
        toast.error(err.response?.data?.message || 'Failed to update profile')
      }
    },
  })

  const handleStateChange = (e) => {
    const stateId = e.target.value
    personalForm.setFieldValue('state_id', stateId)
    personalForm.setFieldValue('city_id', '')
    if (stateId) fetchCities(stateId)
  }

  useEffect(() => {
    if (profile?.state_id) fetchCities(profile.state_id)
  }, [profile?.state_id, fetchCities])

  const handlePhotoUpload = async (e) => {
    const file = e.target.files[0]
    if (!file) return
    const formData = new FormData()
    formData.append('avatar', file)
    setPhotoLoading(true)
    try {
      const res = await uploadPhoto(formData)
      const updated = res.data?.data || res.data
      setProfile((prev) => ({ ...prev, photo: updated?.photo || updated?.avatar }))
      toast.success('Photo updated')
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to upload photo')
    } finally {
      setPhotoLoading(false)
    }
  }

  const handleResumeUpload = async (e) => {
    const file = e.target.files[0]
    if (!file) return
    const formData = new FormData()
    formData.append('resume', file)
    setResumeLoading(true)
    try {
      const res = await uploadResume(formData)
      const updated = res.data?.data || res.data
      setProfile((prev) => ({ ...prev, resume: updated?.resume }))
      toast.success('Resume uploaded')
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to upload resume')
    } finally {
      setResumeLoading(false)
    }
  }

  const expForm = useFormik({
    enableReinitialize: true,
    initialValues: {
      company: editingExp?.company || '',
      designation: editingExp?.designation || '',
      from_year: editingExp?.from_year || '',
      to_year: editingExp?.to_year || '',
      description: editingExp?.description || '',
      currently_working: editingExp?.currently_working || false,
    },
    validationSchema: Yup.object({
      company: Yup.string().required('Company is required'),
      designation: Yup.string().required('Designation is required'),
      from_year: Yup.string().required('From year is required'),
    }),
    onSubmit: async (values) => {
      try {
        if (editingExp) {
          const res = await updateWorkExperience(editingExp.id, values)
          setExperiences((prev) =>
            prev.map((e) => (e.id === editingExp.id ? res.data?.data || res.data : e))
          )
          toast.success('Experience updated')
        } else {
          const res = await createWorkExperience(values)
          setExperiences((prev) => [...prev, res.data?.data || res.data])
          toast.success('Experience added')
        }
        setShowExpForm(false)
        setEditingExp(null)
        expForm.resetForm()
      } catch (err) {
        toast.error(err.response?.data?.message || 'Failed to save experience')
      }
    },
  })

  const handleDeleteExp = async (id) => {
    if (!window.confirm('Delete this experience?')) return
    try {
      await deleteWorkExperience(id)
      setExperiences((prev) => prev.filter((e) => e.id !== id))
      toast.success('Experience deleted')
    } catch {
      toast.error('Failed to delete')
    }
  }

  if (loading) {
    return (
      <div className="flex justify-center py-16">
        <Spinner />
      </div>
    )
  }

  const photoSrc = profile?.photo ? `${API_BASE_URL}/${profile.photo}` : null

  return (
    <div className="space-y-6">
      <h1 className="page-title">My Profile</h1>

      {/* Photo & Resume */}
      <div className="card">
        <div className="flex flex-col sm:flex-row items-start sm:items-center gap-6">
          {/* Photo */}
          <div className="flex flex-col items-center gap-3">
            <div className="w-24 h-24 rounded-full border-2 border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden">
              {photoLoading ? (
                <Spinner />
              ) : photoSrc ? (
                <img src={photoSrc} alt="Profile" className="w-full h-full object-cover" />
              ) : (
                <UserCircleIcon className="h-16 w-16 text-slate-300" />
              )}
            </div>
            <input
              type="file"
              accept="image/*"
              ref={photoInputRef}
              onChange={handlePhotoUpload}
              className="hidden"
            />
            <button
              onClick={() => photoInputRef.current?.click()}
              disabled={photoLoading}
              className="btn-secondary text-xs px-3 py-1.5 flex items-center gap-1"
            >
              <ArrowUpTrayIcon className="h-3.5 w-3.5" />
              Upload Photo
            </button>
          </div>

          {/* Resume */}
          <div className="flex flex-col gap-2">
            <h3 className="text-sm font-semibold text-slate-700">Resume</h3>
            {profile?.resume ? (
              <div className="flex items-center gap-3">
                <a
                  href={`${API_BASE_URL}/${profile.resume}`}
                  target="_blank"
                  rel="noreferrer"
                  className="flex items-center gap-2 text-sm text-sky-600 hover:text-sky-700"
                >
                  <DocumentArrowDownIcon className="h-5 w-5" />
                  View Resume
                </a>
              </div>
            ) : (
              <p className="text-xs text-slate-400">No resume uploaded yet</p>
            )}
            <input
              type="file"
              accept=".pdf,.doc,.docx"
              ref={resumeInputRef}
              onChange={handleResumeUpload}
              className="hidden"
            />
            <button
              onClick={() => resumeInputRef.current?.click()}
              disabled={resumeLoading}
              className="btn-secondary text-xs px-3 py-1.5 flex items-center gap-1 w-fit"
            >
              {resumeLoading ? <Spinner size="sm" /> : <ArrowUpTrayIcon className="h-3.5 w-3.5" />}
              {profile?.resume ? 'Update Resume' : 'Upload Resume'}
            </button>
            <p className="text-xs text-slate-400">PDF, DOC, DOCX accepted</p>
          </div>
        </div>
      </div>

      {/* Personal details form */}
      <div className="card">
        <h2 className="section-title mb-5">Personal Information</h2>
        <form onSubmit={personalForm.handleSubmit}>
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="label">Full Name *</label>
              <input
                type="text"
                name="name"
                value={personalForm.values.name}
                onChange={personalForm.handleChange}
                onBlur={personalForm.handleBlur}
                className={`input-field ${personalForm.touched.name && personalForm.errors.name ? 'input-error' : ''}`}
              />
              {personalForm.touched.name && personalForm.errors.name && (
                <p className="error-text">{personalForm.errors.name}</p>
              )}
            </div>

            <div>
              <label className="label">Mobile</label>
              <input
                type="text"
                name="mobile"
                value={personalForm.values.mobile}
                onChange={personalForm.handleChange}
                className="input-field"
                readOnly
              />
            </div>

            <div>
              <label className="label">Email</label>
              <input
                type="email"
                name="email"
                value={personalForm.values.email}
                onChange={personalForm.handleChange}
                className="input-field"
              />
            </div>

            <div>
              <label className="label">Gender</label>
              <select
                name="gender"
                value={personalForm.values.gender}
                onChange={personalForm.handleChange}
                className="input-field"
              >
                <option value="">Select</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
              </select>
            </div>

            <div>
              <label className="label">Date of Birth</label>
              <input
                type="date"
                name="dob"
                value={personalForm.values.dob}
                onChange={personalForm.handleChange}
                className="input-field"
              />
            </div>

            <div>
              <label className="label">State</label>
              <select
                name="state_id"
                value={personalForm.values.state_id}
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
                value={personalForm.values.city_id}
                onChange={personalForm.handleChange}
                className="input-field"
              >
                <option value="">Select City</option>
                {cities.map((c) => (
                  <option key={c.id} value={c.id}>{c.name}</option>
                ))}
              </select>
            </div>

            <div>
              <label className="label">Education</label>
              <input
                type="text"
                name="education"
                value={personalForm.values.education}
                onChange={personalForm.handleChange}
                className="input-field"
                placeholder="e.g. B.Tech"
              />
            </div>

            <div>
              <label className="label">Experience</label>
              <input
                type="text"
                name="experience"
                value={personalForm.values.experience}
                onChange={personalForm.handleChange}
                className="input-field"
                placeholder="e.g. 2 years"
              />
            </div>

            <div>
              <label className="label">Current Salary</label>
              <input
                type="text"
                name="current_salary"
                value={personalForm.values.current_salary}
                onChange={personalForm.handleChange}
                className="input-field"
                placeholder="e.g. 5 LPA"
              />
            </div>

            <div>
              <label className="label">Expected Salary</label>
              <input
                type="text"
                name="expected_salary"
                value={personalForm.values.expected_salary}
                onChange={personalForm.handleChange}
                className="input-field"
                placeholder="e.g. 8 LPA"
              />
            </div>

            <div className="sm:col-span-2">
              <label className="label">Skills (comma separated)</label>
              <input
                type="text"
                name="skills"
                value={personalForm.values.skills}
                onChange={personalForm.handleChange}
                className="input-field"
                placeholder="e.g. React, Node.js, Python"
              />
            </div>

            <div className="sm:col-span-2">
              <label className="label">About / Bio</label>
              <textarea
                name="about"
                value={personalForm.values.about}
                onChange={personalForm.handleChange}
                rows={4}
                className="input-field resize-none"
                placeholder="Brief description about yourself..."
              />
            </div>
          </div>

          <div className="mt-5 flex justify-end">
            <button
              type="submit"
              disabled={personalForm.isSubmitting}
              className="btn-primary flex items-center gap-2"
            >
              {personalForm.isSubmitting && <Spinner size="sm" />}
              Save Changes
            </button>
          </div>
        </form>
      </div>

      {/* Work Experience */}
      <div className="card">
        <div className="flex items-center justify-between mb-5">
          <h2 className="section-title">Work Experience</h2>
          <button
            onClick={() => { setShowExpForm(true); setEditingExp(null); expForm.resetForm() }}
            className="btn-primary text-sm flex items-center gap-1.5"
          >
            <PlusIcon className="h-4 w-4" />
            Add Experience
          </button>
        </div>

        {/* Experience form */}
        {showExpForm && (
          <div className="border border-sky-200 rounded-xl p-5 mb-5 bg-sky-50">
            <h3 className="font-medium text-slate-800 mb-4 text-sm">
              {editingExp ? 'Edit Experience' : 'Add New Experience'}
            </h3>
            <form onSubmit={expForm.handleSubmit}>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="label">Company *</label>
                  <input
                    type="text"
                    name="company"
                    value={expForm.values.company}
                    onChange={expForm.handleChange}
                    onBlur={expForm.handleBlur}
                    className={`input-field ${expForm.touched.company && expForm.errors.company ? 'input-error' : ''}`}
                    placeholder="Company name"
                  />
                  {expForm.touched.company && expForm.errors.company && (
                    <p className="error-text">{expForm.errors.company}</p>
                  )}
                </div>

                <div>
                  <label className="label">Designation *</label>
                  <input
                    type="text"
                    name="designation"
                    value={expForm.values.designation}
                    onChange={expForm.handleChange}
                    onBlur={expForm.handleBlur}
                    className={`input-field ${expForm.touched.designation && expForm.errors.designation ? 'input-error' : ''}`}
                    placeholder="Your role/title"
                  />
                  {expForm.touched.designation && expForm.errors.designation && (
                    <p className="error-text">{expForm.errors.designation}</p>
                  )}
                </div>

                <div>
                  <label className="label">From Year *</label>
                  <input
                    type="text"
                    name="from_year"
                    value={expForm.values.from_year}
                    onChange={expForm.handleChange}
                    onBlur={expForm.handleBlur}
                    className={`input-field ${expForm.touched.from_year && expForm.errors.from_year ? 'input-error' : ''}`}
                    placeholder="e.g. 2020"
                  />
                  {expForm.touched.from_year && expForm.errors.from_year && (
                    <p className="error-text">{expForm.errors.from_year}</p>
                  )}
                </div>

                <div>
                  <label className="label">To Year</label>
                  <input
                    type="text"
                    name="to_year"
                    value={expForm.values.to_year}
                    onChange={expForm.handleChange}
                    className="input-field"
                    placeholder="e.g. 2023 or Present"
                    disabled={expForm.values.currently_working}
                  />
                </div>

                <div className="sm:col-span-2 flex items-center gap-2">
                  <input
                    type="checkbox"
                    id="currently_working"
                    name="currently_working"
                    checked={expForm.values.currently_working}
                    onChange={expForm.handleChange}
                    className="text-sky-600"
                  />
                  <label htmlFor="currently_working" className="text-sm text-slate-700">
                    Currently working here
                  </label>
                </div>

                <div className="sm:col-span-2">
                  <label className="label">Description</label>
                  <textarea
                    name="description"
                    value={expForm.values.description}
                    onChange={expForm.handleChange}
                    rows={3}
                    className="input-field resize-none"
                    placeholder="Describe your responsibilities..."
                  />
                </div>
              </div>

              <div className="flex gap-3 mt-4">
                <button
                  type="submit"
                  disabled={expForm.isSubmitting}
                  className="btn-primary text-sm flex items-center gap-2"
                >
                  {expForm.isSubmitting && <Spinner size="sm" />}
                  {editingExp ? 'Update' : 'Add Experience'}
                </button>
                <button
                  type="button"
                  onClick={() => { setShowExpForm(false); setEditingExp(null) }}
                  className="btn-secondary text-sm"
                >
                  Cancel
                </button>
              </div>
            </form>
          </div>
        )}

        {experiences.length === 0 ? (
          <div className="text-center py-8">
            <p className="text-slate-400 text-sm">No work experience added yet</p>
          </div>
        ) : (
          <div className="space-y-3">
            {experiences.map((exp) => (
              <div
                key={exp.id}
                className="flex items-start justify-between gap-3 p-4 rounded-xl border border-slate-100 hover:border-slate-200 transition-colors"
              >
                <div className="flex-1">
                  <p className="font-semibold text-slate-800 text-sm">{exp.designation}</p>
                  <p className="text-sm text-sky-600">{exp.company}</p>
                  <p className="text-xs text-slate-400 mt-1">
                    {exp.from_year} — {exp.currently_working ? 'Present' : exp.to_year}
                  </p>
                  {exp.description && (
                    <p className="text-xs text-slate-500 mt-2 line-clamp-2">{exp.description}</p>
                  )}
                </div>
                <div className="flex gap-1.5 flex-shrink-0">
                  <button
                    onClick={() => {
                      setEditingExp(exp)
                      setShowExpForm(true)
                      expForm.setValues({
                        company: exp.company || '',
                        designation: exp.designation || '',
                        from_year: exp.from_year || '',
                        to_year: exp.to_year || '',
                        description: exp.description || '',
                        currently_working: exp.currently_working || false,
                      })
                    }}
                    className="p-1.5 text-slate-400 hover:text-sky-600 hover:bg-sky-50 rounded-lg transition-colors"
                  >
                    <PencilIcon className="h-4 w-4" />
                  </button>
                  <button
                    onClick={() => handleDeleteExp(exp.id)}
                    className="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                  >
                    <TrashIcon className="h-4 w-4" />
                  </button>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}
