import { create } from 'zustand'

const getStoredUser = () => {
  try {
    const stored = localStorage.getItem('sr_user')
    return stored ? JSON.parse(stored) : null
  } catch {
    return null
  }
}

const useAuthStore = create((set, get) => ({
  token: localStorage.getItem('sr_token') || null,
  user: getStoredUser(),
  userType: getStoredUser()?.user_type || null,

  login: (data) => {
    const { token, ...user } = data
    localStorage.setItem('sr_token', token)
    localStorage.setItem('sr_user', JSON.stringify(user))
    set({ token, user, userType: user.user_type })
  },

  logout: () => {
    localStorage.removeItem('sr_token')
    localStorage.removeItem('sr_user')
    set({ token: null, user: null, userType: null })
  },

  updateUser: (updates) => {
    const current = get().user
    const updated = { ...current, ...updates }
    localStorage.setItem('sr_user', JSON.stringify(updated))
    set({ user: updated, userType: updated.user_type })
  },

  isAdmin: () => get().userType === 'admin',
  isSeeker: () => get().userType === 'seeker',
  isEmployer: () => get().userType === 'employer',
  isAuthenticated: () => !!get().token,
}))

export default useAuthStore
