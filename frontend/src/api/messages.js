import api from './axios'

export const getChannels = () => api.get('/api/message/channel')

export const createChannel = (receiver_id) =>
  api.post('/api/message/channel', { receiver_id })

export const getMessages = (channel_id) =>
  api.get(`/api/message/message/${channel_id}`)

export const sendMessage = (channel_id, message) =>
  api.post(`/api/message/message/${channel_id}`, { message })
