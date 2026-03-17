import { Navigate, useLocation } from 'react-router-dom'
import useAuthStore from '../store/authStore'

export default function ProtectedRoute({ children, role }) {
  const { token, userType } = useAuthStore()
  const location = useLocation()

  // Not authenticated
  if (!token) {
    // Admin routes go to admin login
    if (role === 'admin') {
      return <Navigate to="/admin/login" replace />
    }
    return <Navigate to="/login" state={{ from: location }} replace />
  }

  // Authenticated but wrong role
  if (role && userType !== role) {
    if (userType === 'seeker') {
      return <Navigate to="/seeker/dashboard" replace />
    }
    if (userType === 'employer') {
      return <Navigate to="/employer/dashboard" replace />
    }
    if (userType === 'admin') {
      return <Navigate to="/admin/dashboard" replace />
    }
    return <Navigate to="/" replace />
  }

  return children
}
