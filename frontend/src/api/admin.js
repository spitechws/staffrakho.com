import api from './axios'

export const getAdminDashboard = () => api.get('/api/admin/dashboard')

export const getAdminJobs = (params = {}) =>
  api.get('/api/admin/jobs', { params })

export const featureJob = (id) => api.patch(`/api/admin/jobs/${id}/feature`)

export const deleteAdminJob = (id) => api.delete(`/api/admin/jobs/${id}`)

export const getAdminEmployers = (params = {}) =>
  api.get('/api/admin/employers', { params })

export const getAdminSeekers = (params = {}) =>
  api.get('/api/admin/seekers', { params })

export const deleteAdminUser = (id) => api.delete(`/api/admin/users/${id}`)
