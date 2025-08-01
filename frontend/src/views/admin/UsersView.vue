<template>
  <div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Manage Users</h1>
      <button
        @click="showCreateModal = true"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Add User
      </button>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
          <input
            v-model="filters.search"
            type="text"
            placeholder="Search by name, email, or employee ID..."
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
          <select
            v-model="filters.role"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">All Roles</option>
            <option value="admin">Admin</option>
            <option value="employee">Employee</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
          <select
            v-model="filters.status"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <div class="flex items-end">
          <button
            @click="clearFilters"
            :class="hasActiveFilters ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-600 hover:bg-gray-700'"
            class="w-full text-white px-4 py-2 rounded-md"
          >
            {{ hasActiveFilters ? 'Clear Filters' : 'No Filters' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6">
      <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
          <button
            @click="activeTab = 'all'"
            :class="[
              'py-2 px-1 border-b-2 font-medium text-sm',
              activeTab === 'all'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            All Users ({{ users.length }})
          </button>
          <button
            @click="activeTab = 'pending'"
            :class="[
              'py-2 px-1 border-b-2 font-medium text-sm',
              activeTab === 'pending'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Pending Approval ({{ pendingUsers.length }})
          </button>
        </nav>
      </div>
    </div>

    <!-- Filter Indicator -->
    <div v-if="hasActiveFilters" class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <span class="text-sm font-medium text-blue-800">Active Filters:</span>
          <div class="flex space-x-2">
            <span v-if="filters.search" class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
              Search: "{{ filters.search }}"
            </span>
            <span v-if="filters.role" class="inline-flex items-center px-2 py-1 text-xs font-medium bg-purple-100 text-purple-800 rounded-full">
              Role: {{ filters.role }}
            </span>
            <span v-if="filters.status" class="inline-flex items-center px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
              Status: {{ filters.status }}
            </span>
          </div>
        </div>
        <button
          @click="clearFilters"
          class="text-sm text-blue-600 hover:text-blue-800 underline"
        >
          Clear All Filters
        </button>
      </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <!-- Loading State -->
            <tr v-if="loading">
              <td colspan="5" class="px-6 py-4 text-center">
                <div class="flex items-center justify-center">
                  <svg class="animate-spin h-5 w-5 text-blue-600 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Loading users...
                </div>
              </td>
            </tr>
            
            <!-- Empty State -->
            <tr v-else-if="displayUsers.length === 0">
              <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                No users found.
              </td>
            </tr>
            
            <!-- Users List -->
            <tr v-else v-for="user in displayUsers" :key="user.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                      <span class="text-sm font-medium text-gray-700">
                        {{ user.first_name.charAt(0) }}{{ user.last_name.charAt(0) }}
                      </span>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                    <div class="text-sm text-gray-500">{{ user.employee_id }}</div>
                    <div class="text-sm text-gray-500">{{ user.department }} - {{ user.position }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ user.email }}</div>
                <div class="text-sm text-gray-500">{{ user.phone || 'No phone' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                  :class="user.role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'"
                >
                  {{ user.role }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                  :class="user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                >
                  {{ user.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <div class="flex space-x-2">
                  <button
                    @click="editUser(user)"
                    class="text-blue-600 hover:text-blue-900"
                  >
                    Edit
                  </button>
                  <button
                    v-if="!user.is_active"
                    @click="approveUser(user)"
                    class="text-green-600 hover:text-green-900"
                  >
                    Activate
                  </button>
                  <button
                    v-if="user.is_active"
                    @click="toggleUserStatus(user)"
                    class="text-yellow-600 hover:text-yellow-900"
                  >
                    Deactivate
                  </button>
                  <button
                    @click="deleteUser(user)"
                    class="text-red-600 hover:text-red-900"
                  >
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Create/Edit User Modal -->
    <div v-if="showCreateModal || showEditModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <h3 class="text-lg font-medium text-gray-900 mb-4">
            {{ showEditModal ? 'Edit User' : 'Create New User' }}
          </h3>
          <form @submit.prevent="showEditModal ? updateUser() : createUser()">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Employee ID</label>
                <input
                  v-model="userForm.employee_id"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                <input
                  v-model="userForm.first_name"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                <input
                  v-model="userForm.last_name"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input
                  v-model="userForm.email"
                  type="email"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <input
                  v-model="userForm.department"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                <input
                  v-model="userForm.position"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input
                  v-model="userForm.phone"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select
                  v-model="userForm.role"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option value="employee">Employee</option>
                  <option value="admin">Admin</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input
                  v-model="userForm.password"
                  type="password"
                  :required="!showEditModal"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
            </div>
            <div class="mt-4">
              <label class="flex items-center">
                <input
                  v-model="userForm.is_active"
                  type="checkbox"
                  class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                />
                <span class="ml-2 text-sm text-gray-700">Active</span>
              </label>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
              <button
                type="button"
                @click="closeModal"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-300 border border-transparent rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500"
              >
                Cancel
              </button>
              <button
                type="submit"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                {{ showEditModal ? 'Update' : 'Create' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { adminAPI } from '../../services/api'
import { useToast } from 'vue-toastification'
import { useAuthStore } from '../../stores/auth'

const toast = useToast()
const authStore = useAuthStore()

interface User {
  id: number
  employee_id: string
  first_name: string
  last_name: string
  email: string
  department?: string
  position?: string
  phone?: string
  bio?: string
  role: 'admin' | 'employee'
  is_active: boolean
  name: string
}

const users = ref<User[]>([])
const pendingUsers = ref<User[]>([])
const loading = ref(false)
const activeTab = ref('all')
const showCreateModal = ref(false)
const showEditModal = ref(false)
const editingUser = ref<User | null>(null)

const filters = ref({
  search: '',
  role: '',
  status: ''
})

const userForm = ref({
  employee_id: '',
  first_name: '',
  last_name: '',
  email: '',
  department: '',
  position: '',
  phone: '',
  bio: '',
  role: 'employee' as 'admin' | 'employee',
  is_active: true,
  password: ''
})

const displayUsers = computed(() => {
  let filteredUsers = activeTab.value === 'pending' ? pendingUsers.value : users.value
  
  // Apply frontend filtering
  if (filters.value.search) {
    const searchTerm = filters.value.search.toLowerCase()
    filteredUsers = filteredUsers.filter(user => 
      user.name.toLowerCase().includes(searchTerm) ||
      user.email.toLowerCase().includes(searchTerm) ||
      user.employee_id.toLowerCase().includes(searchTerm) ||
      (user.first_name + ' ' + user.last_name).toLowerCase().includes(searchTerm)
    )
  }
  
  if (filters.value.role) {
    filteredUsers = filteredUsers.filter(user => user.role === filters.value.role)
  }
  
  if (filters.value.status) {
    const isActive = filters.value.status === 'active'
    filteredUsers = filteredUsers.filter(user => user.is_active === isActive)
  }
  
  return filteredUsers
})

const hasActiveFilters = computed(() => {
  return filters.value.search || filters.value.role || filters.value.status
})

const loadUsers = async () => {
  loading.value = true
  try {
    console.log('=== Loading Users Debug ===')
    console.log('Current token:', localStorage.getItem('token'))
    console.log('Is authenticated:', authStore.isAuthenticated)
    console.log('Is admin:', authStore.isAdmin)
    console.log('Current user:', authStore.user)
    
    // Check if user is authenticated and is admin
    if (!authStore.isAuthenticated) {
      console.error('User not authenticated!')
      toast.error('Please login to access user management.')
      return
    }
    
    if (!authStore.isAdmin) {
      console.error('User is not admin!')
      toast.error('Admin privileges required to access user management.')
      return
    }
    
    // Load all users without filtering (filtering is now done on frontend)
    const [usersResponse, pendingResponse] = await Promise.all([
      adminAPI.users(),
      adminAPI.pendingUsers()
    ])
    
    console.log('Users response:', usersResponse)
    console.log('Pending response:', pendingResponse)
    
    // Handle different response structures
    if (usersResponse.data.users && usersResponse.data.users.data) {
      // Paginated response
      users.value = usersResponse.data.users.data
    } else if (usersResponse.data.users) {
      // Direct users array
      users.value = usersResponse.data.users
    } else if (Array.isArray(usersResponse.data)) {
      // Direct array
      users.value = usersResponse.data
    } else {
      users.value = []
    }
    
    if (pendingResponse.data.users && pendingResponse.data.users.data) {
      // Paginated response
      pendingUsers.value = pendingResponse.data.users.data
    } else if (pendingResponse.data.users) {
      // Direct users array
      pendingUsers.value = pendingResponse.data.users
    } else if (Array.isArray(pendingResponse.data)) {
      // Direct array
      pendingUsers.value = pendingResponse.data
    } else {
      pendingUsers.value = []
    }
    
    console.log('Loaded users:', users.value)
    console.log('Loaded pending users:', pendingUsers.value)
    console.log('Display users (after frontend filtering):', displayUsers.value)
    console.log('=== End Debug ===')
    
  } catch (error: any) {
    console.error('=== Error Debug ===')
    console.error('Error loading users:', error)
    console.error('Error response:', error.response)
    console.error('Error status:', error.response?.status)
    console.error('Error data:', error.response?.data)
    
    if (error.response?.status === 401) {
      toast.error('Authentication required. Please login as admin.')
    } else if (error.response?.status === 403) {
      toast.error('Access denied. Admin privileges required.')
    } else {
      toast.error('Failed to load users. Please try again.')
    }
    console.error('=== End Error Debug ===')
  } finally {
    loading.value = false
  }
}

const createUser = async () => {
  try {
    await adminAPI.createUser(userForm.value)
    toast.success('User created successfully!')
    await loadUsers()
    closeModal()
  } catch (error: any) {
    console.error('Error creating user:', error)
    toast.error('Failed to create user. Please check the form and try again.')
  }
}

const updateUser = async () => {
  if (!editingUser.value) return
  
  try {
    const data = { ...userForm.value }
    if (!data.password) {
      delete (data as any).password
    }
    
    await adminAPI.updateUser(editingUser.value.id, data)
    toast.success('User updated successfully!')
    await loadUsers()
    closeModal()
  } catch (error: any) {
    console.error('Error updating user:', error)
    toast.error('Failed to update user. Please check the form and try again.')
  }
}

const deleteUser = async (user: User) => {
  if (!confirm(`Are you sure you want to delete ${user.name}?`)) return
  
  try {
    await adminAPI.deleteUser(user.id)
    toast.success('User deleted successfully!')
    await loadUsers()
  } catch (error: any) {
    console.error('Error deleting user:', error)
    toast.error('Failed to delete user. Please try again.')
  }
}

const approveUser = async (user: User) => {
  try {
    await adminAPI.approveUser(user.id)
    toast.success('User approved successfully!')
    await loadUsers()
  } catch (error: any) {
    console.error('Error approving user:', error)
    toast.error('Failed to approve user. Please try again.')
  }
}

const toggleUserStatus = async (user: User) => {
  try {
    await adminAPI.updateUserStatus(user.id, {
      is_active: !user.is_active
    })
    toast.success(`User ${user.is_active ? 'deactivated' : 'activated'} successfully!`)
    await loadUsers()
  } catch (error: any) {
    console.error('Error updating user status:', error)
    toast.error('Failed to update user status. Please try again.')
  }
}

const editUser = (user: User) => {
  editingUser.value = user
  userForm.value = {
    employee_id: user.employee_id,
    first_name: user.first_name,
    last_name: user.last_name,
    email: user.email,
    department: user.department || '',
    position: user.position || '',
    phone: user.phone || '',
    bio: user.bio || '',
    role: user.role,
    is_active: user.is_active,
    password: ''
  }
  showEditModal.value = true
}

const closeModal = () => {
  showCreateModal.value = false
  showEditModal.value = false
  editingUser.value = null
  userForm.value = {
    employee_id: '',
    first_name: '',
    last_name: '',
    email: '',
    department: '',
    position: '',
    phone: '',
    bio: '',
    role: 'employee',
    is_active: true,
    password: ''
  }
}

const clearFilters = () => {
  filters.value = {
    search: '',
    role: '',
    status: ''
  }
  // No need to reload users since filtering is now done on frontend
}

watch(filters, (newFilters, oldFilters) => {
  console.log('Filters changed:', { new: newFilters, old: oldFilters })
  // No need to reload users since filtering is now done on frontend
  // The displayUsers computed property will automatically update
}, { deep: true })

onMounted(() => {
  loadUsers()
})
</script>