import api from './axios'

export const getEmployerDashboard = () => api.get('/api/employer/dashboard')

export const getEmployerProfile = () => api.get('/api/employer/profile')

export const updateEmployerProfile = (data) =>
  api.patch('/api/employer/profile', data)

export const uploadLogo = (formData) =>
  api.post('/api/employer/logo', formData, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })

export const uploadBanner = (formData) =>
  api.post('/api/employer/banner', formData, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })

export const getEmployerJobs = () => api.get('/api/employer/job')

export const createJob = (data) => api.post('/api/employer/job', data)

export const getEmployerJob = (id) => api.get(`/api/employer/job/${id}`)

export const updateJob = (id, data) => api.put(`/api/employer/job/${id}`, data)

export const deleteJob = (id) => api.delete(`/api/employer/job/${id}`)

export const updateJobStatus = (id, data) =>
  api.patch(`/api/employer/job-status-update/${id}`, data)

export const getApplicants = () => api.get('/api/employer/applicants')
