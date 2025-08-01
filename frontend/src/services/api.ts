import axios from 'axios'
import { useToast } from 'vue-toastification'

const toast = useToast()

// Create axios instance
export const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  withCredentials: true,
})

// Request interceptor
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor
api.interceptors.response.use(
  (response) => {
    return response
  },
  (error) => {
    const { response } = error

    if (response) {
      switch (response.status) {
        case 401:
          // Unauthorized - clear token and redirect to login
          localStorage.removeItem('token')
          window.location.href = '/login'
          break
        case 403:
          toast.error('Access denied. You do not have permission to perform this action.')
          break
        case 422:
          // Validation errors
          const errors = response.data.errors
          if (errors) {
            Object.values(errors).forEach((error: any) => {
              toast.error(error[0])
            })
          }
          break
        case 500:
          toast.error('Server error. Please try again later.')
          break
        default:
          toast.error(response.data.message || 'An error occurred')
      }
    } else {
      toast.error('Network error. Please check your connection.')
    }

    return Promise.reject(error)
  }
)

// API service methods
export const authAPI = {
  login: (credentials: { email: string; password: string }) =>
    api.post('/auth/login', credentials),
  logout: () => api.post('/auth/logout'),
  user: () => api.get('/auth/user'),
}

// Campaign API
export const campaignAPI = {
  // Get all campaigns (public)
  index: (page = 1, params?: any) => api.get(`/campaigns?page=${page}`, { params }),
  
  // Get user's own campaigns
  myCampaigns: (page = 1) => api.get(`/campaigns/my?page=${page}`),
  
  // Get single campaign
  show: (id: number) => api.get(`/campaigns/${id}`),
  
  // Create campaign
  create: (data: any) => api.post('/campaigns', data),
  
  // Update campaign
  update: (id: number, data: any) => api.put(`/campaigns/${id}`, data),
  
  // Delete campaign
  delete: (id: number) => api.delete(`/campaigns/${id}`),
  
  // Get categories
  getCategories: () => api.get('/categories'),
}

export const donationAPI = {
  list: (params?: any) => api.get('/donations', { params }),
  create: (data: any) => api.post('/donations', data),
  show: (id: number) => api.get(`/donations/${id}`),
  statistics: () => api.get('/donations/statistics'),
  campaignDonations: (campaignId: number) => 
    api.get(`/campaigns/${campaignId}/donations`),
}

export const adminAPI = {
  dashboard: () => api.get('/admin/dashboard'),
  users: (params?: any) => api.get('/admin/users', { params }),
  pendingUsers: () => api.get('/admin/users/pending'),
  createUser: (data: any) => api.post('/admin/users', data),
  updateUser: (userId: number, data: any) => api.put(`/admin/users/${userId}`, data),
  deleteUser: (userId: number) => api.delete(`/admin/users/${userId}`),
  updateUserStatus: (userId: number, data: any) => 
    api.put(`/admin/users/${userId}/status`, data),
  approveUser: (userId: number) => api.put(`/admin/users/${userId}/approve`),
  settings: () => api.get('/admin/settings'),
  updateSettings: (data: any) => api.put('/admin/settings', data),
  pendingCampaigns: () => api.get('/admin/campaigns/pending'),
  approveCampaign: (campaignId: number, data: any) => 
    api.put(`/admin/campaigns/${campaignId}/approve`, data),
  donationReports: (params?: any) => api.get('/admin/reports/donations', { params }),
} 