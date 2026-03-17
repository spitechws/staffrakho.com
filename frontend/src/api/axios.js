import axios from 'axios'

// In development, use a relative base so Vite's proxy handles CORS automatically.
// In production, use the full URL from the env variable.
const API_BASE_URL =
  import.meta.env.VITE_API_BASE_URL ||
  'http://localhost/html/php-8/staffrakho-new/public'

const baseURL =
  import.meta.env.DEV
    ? '' // relative — Vite proxy forwards /api/* to the Laravel origin
    : API_BASE_URL

const api = axios.create({
  baseURL,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

// Request interceptor — attach auth token
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('sr_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => Promise.reject(error),
)

// Response interceptor — handle 401
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('sr_token')
      localStorage.removeItem('sr_user')
      // Avoid redirect loop on login page
      if (!window.location.pathname.includes('/login')) {
        window.location.href = '/login'
      }
    }
    return Promise.reject(error)
  },
)

export default api
export { API_BASE_URL }
