import api from './axios'

// Public
export const getPublicJobs = (params = {}) =>
  api.get('/api/public/jobs', { params })

export const getPublicJob = (id) => api.get(`/api/public/job/${id}`)

export const getRecentJobs = () => api.get('/api/public/recent-jobs')

export const getPopularCategories = () =>
  api.get('/api/public/popular-categories')

export const getPublicCompany = (user_id) =>
  api.get(`/api/public/company/${user_id}`)

// Protected (with user-specific data like applied/saved status)
export const getJobs = (params = {}) => api.get('/api/jobs', { params })

export const getJob = (id) => api.get(`/api/job/${id}`)
