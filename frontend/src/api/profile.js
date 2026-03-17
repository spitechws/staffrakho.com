import api from './axios'

export const searchProfiles = (params = {}) =>
  api.get('/api/profile/search', { params })

export const viewProfile = (job_seeker_id) =>
  api.get(`/api/profile/view/${job_seeker_id}`)

export const shortlistProfile = (job_seeker_id) =>
  api.post('/api/profile/shortlisted-profiles', { job_seeker_id })
