import api from './axios'

export const getSeekerDashboard = () => api.get('/api/jobseeker/dashboard')

export const getSeekerProfile = () => api.get('/api/jobseeker/profile')

export const updatePersonalDetails = (data) =>
  api.patch('/api/jobseeker/personal-details', data)

export const uploadPhoto = (formData) =>
  api.post('/api/jobseeker/photo', formData, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })

export const uploadResume = (formData) =>
  api.post('/api/jobseeker/resume', formData, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })

export const getAppliedJobs = () => api.get('/api/jobseeker/applied-jobs')

export const applyJob = (job_id) =>
  api.post('/api/jobseeker/apply-job', { job_id })

export const getFavoriteJobs = () => api.get('/api/jobseeker/favorite-jobs')

export const addFavoriteJob = (job_id) =>
  api.post('/api/jobseeker/favorite-job', { job_id })

export const removeFavoriteJob = (id) =>
  api.delete(`/api/jobseeker/favorite-job/${id}`)

export const getVisitedJobs = () => api.get('/api/jobseeker/visited-jobs')

export const getWorkExperiences = () =>
  api.get('/api/jobseeker/work-experience')

export const createWorkExperience = (data) =>
  api.post('/api/jobseeker/work-experience', data)

export const updateWorkExperience = (id, data) =>
  api.put(`/api/jobseeker/work-experience/${id}`, data)

export const deleteWorkExperience = (id) =>
  api.delete(`/api/jobseeker/work-experience/${id}`)
