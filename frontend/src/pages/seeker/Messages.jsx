import { useState, useEffect, useRef } from 'react'
import { ChatBubbleLeftRightIcon, PaperAirplaneIcon } from '@heroicons/react/24/outline'
import { getChannels, getMessages, sendMessage } from '../../api/messages'
import useAuthStore from '../../store/authStore'
import Spinner from '../../components/Spinner'
import toast from 'react-hot-toast'

export default function SeekerMessages() {
  const [channels, setChannels] = useState([])
  const [selectedChannel, setSelectedChannel] = useState(null)
  const [messages, setMessages] = useState([])
  const [newMessage, setNewMessage] = useState('')
  const [loadingChannels, setLoadingChannels] = useState(true)
  const [loadingMessages, setLoadingMessages] = useState(false)
  const [sending, setSending] = useState(false)
  const messagesEndRef = useRef(null)
  const { user } = useAuthStore()

  useEffect(() => {
    getChannels()
      .then((res) => setChannels(res.data?.data || res.data || []))
      .catch(() => toast.error('Failed to load messages'))
      .finally(() => setLoadingChannels(false))
  }, [])

  useEffect(() => {
    if (!selectedChannel) return
    setLoadingMessages(true)
    getMessages(selectedChannel.id)
      .then((res) => setMessages(res.data?.data || res.data || []))
      .catch(() => toast.error('Failed to load messages'))
      .finally(() => setLoadingMessages(false))
  }, [selectedChannel])

  useEffect(() => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' })
  }, [messages])

  const handleSend = async (e) => {
    e.preventDefault()
    if (!newMessage.trim() || !selectedChannel) return
    setSending(true)
    try {
      const res = await sendMessage(selectedChannel.id, newMessage.trim())
      const msg = res.data?.data || res.data
      setMessages((prev) => [...prev, msg])
      setNewMessage('')
    } catch {
      toast.error('Failed to send message')
    } finally {
      setSending(false)
    }
  }

  const getOtherParty = (channel) => {
    return channel.employer_name || channel.other_party_name || channel.name || 'Unknown'
  }

  return (
    <div className="space-y-5">
      <h1 className="page-title">Messages</h1>

      <div className="card p-0 overflow-hidden">
        <div className="flex h-[600px]">
          {/* Channel list */}
          <div className="w-full sm:w-72 border-r border-slate-200 flex flex-col">
            <div className="px-4 py-3 border-b border-slate-200">
              <h3 className="text-sm font-semibold text-slate-700">Conversations</h3>
            </div>

            {loadingChannels ? (
              <div className="flex justify-center py-8">
                <Spinner />
              </div>
            ) : channels.length === 0 ? (
              <div className="flex flex-col items-center justify-center flex-1 text-center px-4 py-8">
                <ChatBubbleLeftRightIcon className="h-10 w-10 text-slate-300 mb-2" />
                <p className="text-slate-400 text-sm">No conversations yet</p>
                <p className="text-slate-300 text-xs mt-1">
                  Employers will reach out to you here
                </p>
              </div>
            ) : (
              <div className="flex-1 overflow-y-auto">
                {channels.map((channel) => (
                  <button
                    key={channel.id}
                    onClick={() => setSelectedChannel(channel)}
                    className={`w-full text-left px-4 py-3 border-b border-slate-100 hover:bg-slate-50 transition-colors ${
                      selectedChannel?.id === channel.id ? 'bg-sky-50 border-l-2 border-l-sky-500' : ''
                    }`}
                  >
                    <p className="text-sm font-medium text-slate-800 truncate">
                      {getOtherParty(channel)}
                    </p>
                    {channel.last_message && (
                      <p className="text-xs text-slate-400 mt-0.5 truncate">
                        {channel.last_message}
                      </p>
                    )}
                    {channel.updated_at && (
                      <p className="text-xs text-slate-300 mt-0.5">
                        {new Date(channel.updated_at).toLocaleDateString('en-IN')}
                      </p>
                    )}
                  </button>
                ))}
              </div>
            )}
          </div>

          {/* Chat area */}
          <div className="flex-1 flex flex-col min-w-0">
            {!selectedChannel ? (
              <div className="flex-1 flex flex-col items-center justify-center text-center px-4">
                <ChatBubbleLeftRightIcon className="h-12 w-12 text-slate-300 mb-3" />
                <p className="text-slate-500 font-medium">Select a conversation</p>
                <p className="text-slate-400 text-sm mt-1">Choose a conversation from the left to start chatting</p>
              </div>
            ) : (
              <>
                {/* Chat header */}
                <div className="px-5 py-3 border-b border-slate-200 flex items-center gap-3">
                  <div className="w-8 h-8 rounded-full bg-sky-100 flex items-center justify-center">
                    <span className="text-sky-700 text-xs font-bold">
                      {getOtherParty(selectedChannel).charAt(0).toUpperCase()}
                    </span>
                  </div>
                  <div>
                    <p className="text-sm font-semibold text-slate-800">{getOtherParty(selectedChannel)}</p>
                  </div>
                </div>

                {/* Messages */}
                <div className="flex-1 overflow-y-auto p-4 space-y-3">
                  {loadingMessages ? (
                    <div className="flex justify-center py-8">
                      <Spinner />
                    </div>
                  ) : messages.length === 0 ? (
                    <div className="text-center py-8">
                      <p className="text-slate-400 text-sm">No messages yet. Start the conversation!</p>
                    </div>
                  ) : (
                    messages.map((msg) => {
                      const isOwn = msg.sender_id === user?.id || msg.user_id === user?.id
                      return (
                        <div
                          key={msg.id}
                          className={`flex ${isOwn ? 'justify-end' : 'justify-start'}`}
                        >
                          <div
                            className={`max-w-xs lg:max-w-md px-4 py-2 rounded-2xl text-sm ${
                              isOwn
                                ? 'bg-sky-600 text-white rounded-br-sm'
                                : 'bg-slate-100 text-slate-800 rounded-bl-sm'
                            }`}
                          >
                            <p>{msg.message || msg.body}</p>
                            {msg.created_at && (
                              <p className={`text-xs mt-1 ${isOwn ? 'text-sky-200' : 'text-slate-400'}`}>
                                {new Date(msg.created_at).toLocaleTimeString('en-IN', {
                                  hour: '2-digit',
                                  minute: '2-digit',
                                })}
                              </p>
                            )}
                          </div>
                        </div>
                      )
                    })
                  )}
                  <div ref={messagesEndRef} />
                </div>

                {/* Message input */}
                <form onSubmit={handleSend} className="border-t border-slate-200 p-4 flex gap-2">
                  <input
                    type="text"
                    value={newMessage}
                    onChange={(e) => setNewMessage(e.target.value)}
                    placeholder="Type a message..."
                    className="input-field flex-1"
                  />
                  <button
                    type="submit"
                    disabled={sending || !newMessage.trim()}
                    className="btn-primary px-4 flex items-center gap-1.5"
                  >
                    {sending ? (
                      <Spinner size="sm" />
                    ) : (
                      <PaperAirplaneIcon className="h-4 w-4" />
                    )}
                  </button>
                </form>
              </>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}
