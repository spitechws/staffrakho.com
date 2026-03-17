import { create } from 'zustand'
import { getAllData, getCities } from '../api/data'

const useDataStore = create((set, get) => ({
  categories: [],
  states: [],
  cities: [],
  gender: [],
  education: [],
  salaryRange: [],
  jobType: [],
  experience: [],
  data: null,
  loading: false,
  citiesLoading: false,

  fetchAll: async () => {
    if (get().data) return // Already loaded
    set({ loading: true })
    try {
      const res = await getAllData()
      const d = res.data?.data || res.data || {}
      set({
        data: d,
        categories: d.categories || [],
        states: d.states || [],
        gender: d.gender || [],
        education: d.education || [],
        salaryRange: d.salaryRange || d.salary_range || [],
        jobType: d.jobType || d.job_type || [],
        experience: d.experience || [],
        loading: false,
      })
    } catch {
      set({ loading: false })
    }
  },

  fetchCities: async (state_id) => {
    if (!state_id) {
      set({ cities: [] })
      return
    }
    set({ citiesLoading: true })
    try {
      const res = await getCities(state_id)
      const cities = res.data?.data || res.data || []
      set({ cities, citiesLoading: false })
    } catch {
      set({ cities: [], citiesLoading: false })
    }
  },

  clearCities: () => set({ cities: [] }),
}))

export default useDataStore
