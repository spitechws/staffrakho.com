import api from './axios'

export const getAllData = () => api.get('/api/data/all')

export const getCategories = () => api.get('/api/data/category')

export const getStates = () => api.get('/api/data/state')

export const getCities = (state_id) =>
  api.get('/api/data/city', { params: { state_id } })
