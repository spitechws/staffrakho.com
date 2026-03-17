import { useState, useEffect } from 'react'
import { useNavigate, useParams } from 'react-router-dom'
import { useFormik } from 'formik'
import * as Yup from 'yup'
import toast from 'react-hot-toast'
import { ArrowLeftIcon } from '@heroicons/react/24/outline'
import { createJob, getEmployerJob, updateJob } from '../../api/employer'
import useDataStore from '../../store/dataStore'
import Spinner from '../../components/Spinner'

export default function JobForm() {
  const { id } = useParams()
  const navigate = useNavigate()
  const isEdit = !!id
  const [loading, setLoading] = useState(isEdit)

  const { categories, states, cities, jobType, experience, salaryRange, fetchAll, fetchCities } = useDataStore()

  useEffect(() => {
    fetchAll()
  }, [fetchAll])

  const formik = useFormik({
    enableReinitialize: true,
    initialValues: {
      title: '',
      category_id: '',
      job_type: '',
      experience: '',
      salary: '',
      vacancies: '',
      state_id: '',
      city_id: '',
      education: '',
      gender: '',
      deadline: '',
      description: '',
      requirements: '',
      skills: '',
      status: 1,
    },
    validationSchema: Yup.object({
      title: Yup.string().required('Job title is required'),
      category_id: Yup.string().required('Category is required'),
      description: Yup.string().required('Description is required'),
    }),
    onSubmit: async (values) => {
      try {
        if (isEdit) {
          await updateJob(id, values)
          toast.success('Job updated successfully')
        } else {
          await createJob(values)
          toast.success('Job posted successfully')
        }
        navigate('/employer/jobs')
      } catch (err) {
        const errors = err.response?.data?.errors
        if (errors) {
          const firstError = Object.values(errors)[0]
          toast.error(Array.isArray(firstError) ? firstError[0] : firstError)
        } else {
          toast.error(err.response?.data?.message || 'Failed to save job')
        }
      }
    },
  })

  useEffect(() => {
    if (!isEdit) return
    getEmployerJob(id)
      .then((res) => {
        const job = res.data?.data || res.data
        if (job) {
          formik.setValues({
            title: job.title || '',
            category_id: job.category_id || '',
            job_type: job.job_type || job.type || '',
            experience: job.experience || '',
            salary: job.salary || job.salary_range || '',
            vacancies: job.vacancies || '',
            state_id: job.state_id || '',
            city_id: job.city_id || '',
            education: job.education || '',
            gender: job.gender || '',
            deadline: job.deadline ? job.deadline.split('T')[0] : '',
            description: job.description || '',
            requirements: job.requirements || '',
            skills: job.skills || '',
            status: job.status !== undefined ? job.status : 1,
          })
          if (job.state_id) fetchCities(job.state_id)
        }
      })
      .catch(() => toast.error('Failed to load job'))
      .finally(() => setLoading(false))
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [id, isEdit])

  const handleStateChange = (e) => {
    const stateId = e.target.value
    formik.setFieldValue('state_id', stateId)
    formik.setFieldValue('city_id', '')
    if (stateId) fetchCities(stateId)
  }

  const F = formik

  if (loading) {
    return (
      <div className="flex justify-center py-16">
        <Spinner />
      </div>
    )
  }

  const defaultJobTypes = ['Full-Time', 'Part-Time', 'Contract', 'Freelance', 'Internship', 'Remote']
  const jobTypes = jobType.length > 0 ? jobType : defaultJobTypes

  return (
    <div className="space-y-5 max-w-3xl">
      {/* Header */}
      <div className="flex items-center gap-3">
        <button
          onClick={() => navigate('/employer/jobs')}
          className="p-2 rounded-lg hover:bg-slate-100 text-slate-600"
        >
          <ArrowLeftIcon className="h-5 w-5" />
        </button>
        <div>
          <h1 className="page-title">{isEdit ? 'Edit Job' : 'Post New Job'}</h1>
          <p className="text-sm text-slate-500 mt-0.5">
            {isEdit ? 'Update job listing details' : 'Fill in the details to post a new job'}
          </p>
        </div>
      </div>

      <form onSubmit={F.handleSubmit} className="space-y-5">
        {/* Basic Info */}
        <div className="card">
          <h2 className="section-title mb-4">Basic Information</h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div className="sm:col-span-2">
              <label className="label">Job Title *</label>
              <input
                type="text"
                name="title"
                value={F.values.title}
                onChange={F.handleChange}
                onBlur={F.handleBlur}
                placeholder="e.g. Senior React Developer"
                className={`input-field ${F.touched.title && F.errors.title ? 'input-error' : ''}`}
              />
              {F.touched.title && F.errors.title && (
                <p className="error-text">{F.errors.title}</p>
              )}
            </div>

            <div>
              <label className="label">Category *</label>
              <select
                name="category_id"
                value={F.values.category_id}
                onChange={F.handleChange}
                onBlur={F.handleBlur}
                className={`input-field ${F.touched.category_id && F.errors.category_id ? 'input-error' : ''}`}
              >
                <option value="">Select Category</option>
                {categories.map((c) => (
                  <option key={c.id} value={c.id}>{c.name}</option>
                ))}
              </select>
              {F.touched.category_id && F.errors.category_id && (
                <p className="error-text">{F.errors.category_id}</p>
              )}
            </div>

            <div>
              <label className="label">Job Type</label>
              <select
                name="job_type"
                value={F.values.job_type}
                onChange={F.handleChange}
                className="input-field"
              >
                <option value="">Select Type</option>
                {jobTypes.map((t) => {
                  const val = typeof t === 'object' ? t.value || t.name : t
                  const label = typeof t === 'object' ? t.name : t
                  return <option key={val} value={val}>{label}</option>
                })}
              </select>
            </div>

            <div>
              <label className="label">Experience Required</label>
              <select
                name="experience"
                value={F.values.experience}
                onChange={F.handleChange}
                className="input-field"
              >
                <option value="">Select Experience</option>
                {(experience.length > 0
                  ? experience
                  : ['Fresher', '0-1 Year', '1-2 Years', '2-5 Years', '5+ Years']
                ).map((e) => {
                  const val = typeof e === 'object' ? e.value || e.name : e
                  const label = typeof e === 'object' ? e.name : e
                  return <option key={val} value={val}>{label}</option>
                })}
              </select>
            </div>

            <div>
              <label className="label">Salary / Package</label>
              <select
                name="salary"
                value={F.values.salary}
                onChange={F.handleChange}
                className="input-field"
              >
                <option value="">Select Salary Range</option>
                {(salaryRange.length > 0
                  ? salaryRange
                  : ['Below 2 LPA', '2-4 LPA', '4-6 LPA', '6-10 LPA', '10-15 LPA', '15+ LPA']
                ).map((s) => {
                  const val = typeof s === 'object' ? s.value || s.name : s
                  const label = typeof s === 'object' ? s.name : s
                  return <option key={val} value={val}>{label}</option>
                })}
              </select>
            </div>

            <div>
              <label className="label">Number of Vacancies</label>
              <input
                type="number"
                name="vacancies"
                value={F.values.vacancies}
                onChange={F.handleChange}
                min="1"
                className="input-field"
                placeholder="e.g. 2"
              />
            </div>

            <div>
              <label className="label">Education Required</label>
              <input
                type="text"
                name="education"
                value={F.values.education}
                onChange={F.handleChange}
                className="input-field"
                placeholder="e.g. B.Tech, MBA"
              />
            </div>

            <div>
              <label className="label">Gender Preference</label>
              <select
                name="gender"
                value={F.values.gender}
                onChange={F.handleChange}
                className="input-field"
              >
                <option value="">Any</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="any">Any</option>
              </select>
            </div>

            <div>
              <label className="label">Application Deadline</label>
              <input
                type="date"
                name="deadline"
                value={F.values.deadline}
                onChange={F.handleChange}
                className="input-field"
                min={new Date().toISOString().split('T')[0]}
              />
            </div>
          </div>
        </div>

        {/* Location */}
        <div className="card">
          <h2 className="section-title mb-4">Location</h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="label">State</label>
              <select
                name="state_id"
                value={F.values.state_id}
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
                value={F.values.city_id}
                onChange={F.handleChange}
                className="input-field"
              >
                <option value="">Select City</option>
                {cities.map((c) => (
                  <option key={c.id} value={c.id}>{c.name}</option>
                ))}
              </select>
            </div>
          </div>
        </div>

        {/* Description */}
        <div className="card">
          <h2 className="section-title mb-4">Job Details</h2>
          <div className="space-y-4">
            <div>
              <label className="label">Job Description *</label>
              <textarea
                name="description"
                value={F.values.description}
                onChange={F.handleChange}
                onBlur={F.handleBlur}
                rows={6}
                className={`input-field resize-none ${F.touched.description && F.errors.description ? 'input-error' : ''}`}
                placeholder="Describe the role, responsibilities, and what you're looking for..."
              />
              {F.touched.description && F.errors.description && (
                <p className="error-text">{F.errors.description}</p>
              )}
            </div>

            <div>
              <label className="label">Requirements</label>
              <textarea
                name="requirements"
                value={F.values.requirements}
                onChange={F.handleChange}
                rows={4}
                className="input-field resize-none"
                placeholder="List the requirements and qualifications..."
              />
            </div>

            <div>
              <label className="label">Required Skills (comma separated)</label>
              <input
                type="text"
                name="skills"
                value={F.values.skills}
                onChange={F.handleChange}
                className="input-field"
                placeholder="e.g. React, Node.js, MySQL"
              />
            </div>
          </div>
        </div>

        {/* Status */}
        <div className="card">
          <div className="flex items-center justify-between">
            <div>
              <h3 className="font-medium text-slate-800">Job Status</h3>
              <p className="text-sm text-slate-500 mt-0.5">
                {F.values.status == 1 ? 'Job is currently active and visible to seekers' : 'Job is inactive and hidden from seekers'}
              </p>
            </div>
            <label className="relative inline-flex items-center cursor-pointer">
              <input
                type="checkbox"
                checked={F.values.status == 1}
                onChange={(e) => F.setFieldValue('status', e.target.checked ? 1 : 0)}
                className="sr-only peer"
              />
              <div className="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-sky-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-sky-600"></div>
            </label>
          </div>
        </div>

        {/* Submit */}
        <div className="flex gap-3">
          <button
            type="submit"
            disabled={F.isSubmitting}
            className="btn-primary flex items-center gap-2"
          >
            {F.isSubmitting && <Spinner size="sm" />}
            {isEdit ? 'Update Job' : 'Post Job'}
          </button>
          <button
            type="button"
            onClick={() => navigate('/employer/jobs')}
            className="btn-secondary"
          >
            Cancel
          </button>
        </div>
      </form>
    </div>
  )
}
