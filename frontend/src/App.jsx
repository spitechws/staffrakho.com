import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom'
import { Toaster } from 'react-hot-toast'

// Layouts
import WebLayout from './layouts/WebLayout'
import SeekerLayout from './layouts/SeekerLayout'
import EmployerLayout from './layouts/EmployerLayout'
import AdminLayout from './layouts/AdminLayout'

// Route guards
import ProtectedRoute from './routes/ProtectedRoute'

// Auth pages
import Login from './pages/auth/Login'
import Register from './pages/auth/Register'
import ForgotPassword from './pages/auth/ForgotPassword'
import ResetPassword from './pages/auth/ResetPassword'

// Web public pages
import Home from './pages/web/Home'
import Jobs from './pages/web/Jobs'
import JobDetail from './pages/web/JobDetail'
import CompanyProfile from './pages/web/CompanyProfile'

// Seeker pages
import SeekerDashboard from './pages/seeker/Dashboard'
import SeekerProfile from './pages/seeker/Profile'
import AppliedJobs from './pages/seeker/AppliedJobs'
import FavoriteJobs from './pages/seeker/FavoriteJobs'
import SeekerMessages from './pages/seeker/Messages'
import SeekerSettings from './pages/seeker/Settings'

// Employer pages
import EmployerDashboard from './pages/employer/Dashboard'
import EmployerProfile from './pages/employer/Profile'
import EmployerJobs from './pages/employer/Jobs'
import JobForm from './pages/employer/JobForm'
import Applicants from './pages/employer/Applicants'
import SearchProfiles from './pages/employer/SearchProfiles'
import EmployerMessages from './pages/employer/Messages'
import EmployerSettings from './pages/employer/Settings'

// Admin pages
import AdminLogin from './pages/admin/Login'
import AdminDashboard from './pages/admin/Dashboard'
import AdminJobs from './pages/admin/Jobs'
import AdminEmployers from './pages/admin/Employers'
import AdminSeekers from './pages/admin/Seekers'

export default function App() {
  return (
    <BrowserRouter>
      <Toaster
        position="top-right"
        toastOptions={{
          duration: 4000,
          style: {
            borderRadius: '8px',
            fontSize: '14px',
          },
        }}
      />
      <Routes>
        {/* Public web routes */}
        <Route element={<WebLayout />}>
          <Route path="/" element={<Home />} />
          <Route path="/jobs" element={<Jobs />} />
          <Route path="/jobs/:id" element={<JobDetail />} />
          <Route path="/company/:id" element={<CompanyProfile />} />
        </Route>

        {/* Auth routes */}
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/forgot-password" element={<ForgotPassword />} />
        <Route path="/reset-password" element={<ResetPassword />} />

        {/* Admin login (public) */}
        <Route path="/admin/login" element={<AdminLogin />} />

        {/* Seeker routes */}
        <Route
          path="/seeker"
          element={
            <ProtectedRoute role="seeker">
              <SeekerLayout />
            </ProtectedRoute>
          }
        >
          <Route index element={<Navigate to="/seeker/dashboard" replace />} />
          <Route path="dashboard" element={<SeekerDashboard />} />
          <Route path="profile" element={<SeekerProfile />} />
          <Route path="applied-jobs" element={<AppliedJobs />} />
          <Route path="favorite-jobs" element={<FavoriteJobs />} />
          <Route path="messages" element={<SeekerMessages />} />
          <Route path="settings" element={<SeekerSettings />} />
        </Route>

        {/* Employer routes */}
        <Route
          path="/employer"
          element={
            <ProtectedRoute role="employer">
              <EmployerLayout />
            </ProtectedRoute>
          }
        >
          <Route index element={<Navigate to="/employer/dashboard" replace />} />
          <Route path="dashboard" element={<EmployerDashboard />} />
          <Route path="profile" element={<EmployerProfile />} />
          <Route path="jobs" element={<EmployerJobs />} />
          <Route path="jobs/new" element={<JobForm />} />
          <Route path="jobs/:id/edit" element={<JobForm />} />
          <Route path="applicants" element={<Applicants />} />
          <Route path="search-profiles" element={<SearchProfiles />} />
          <Route path="messages" element={<EmployerMessages />} />
          <Route path="settings" element={<EmployerSettings />} />
        </Route>

        {/* Admin routes */}
        <Route
          path="/admin"
          element={
            <ProtectedRoute role="admin">
              <AdminLayout />
            </ProtectedRoute>
          }
        >
          <Route index element={<Navigate to="/admin/dashboard" replace />} />
          <Route path="dashboard" element={<AdminDashboard />} />
          <Route path="jobs" element={<AdminJobs />} />
          <Route path="employers" element={<AdminEmployers />} />
          <Route path="seekers" element={<AdminSeekers />} />
        </Route>

        {/* Fallback */}
        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </BrowserRouter>
  )
}
