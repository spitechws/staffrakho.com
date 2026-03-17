import api from './axios'

export const checkMobile = (mobile) =>
  api.post('/api/auth/check-mobile', { mobile })

export const login = (mobile, password) =>
  api.post('/api/auth/login', { mobile, password })

export const adminLogin = (username, password, user_type = 'admin') =>
  api.post('/api/login', { username, password, user_type })

export const register = (data) =>
  api.post('/api/auth/register', data)

export const forgotPassword = (username, user_type) =>
  api.post('/api/forgot-password', { username, user_type })

export const resetPassword = (data) =>
  api.post('/api/reset-password', data)

export const seekerLogout = () =>
  api.post('/api/jobseeker/logout')

export const adminLogout = () =>
  api.post('/api/admin/logout')

export const changePassword = (data) =>
  api.patch('/api/account/change-password', data)
