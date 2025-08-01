<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Total Users</h3>
        <p class="text-3xl font-bold text-blue-600">{{ stats.total_users }}</p>
        <p class="text-sm text-gray-500">{{ stats.active_users }} active</p>
      </div>
      
      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Campaigns</h3>
        <p class="text-3xl font-bold text-green-600">{{ stats.active_campaigns }}</p>
        <p class="text-sm text-gray-500">{{ stats.pending_campaigns }} pending</p>
      </div>
      
      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Total Raised</h3>
        <p class="text-3xl font-bold text-purple-600">${{ formatCurrency(stats.total_amount_raised) }}</p>
        <p class="text-sm text-gray-500">{{ stats.total_donations }} donations</p>
      </div>
      
      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Featured</h3>
        <p class="text-3xl font-bold text-orange-600">{{ stats.featured_campaigns }}</p>
        <p class="text-sm text-gray-500">campaigns</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="space-y-3">
          <router-link
            to="/admin/users"
            class="block w-full text-left px-4 py-3 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors"
          >
            Manage Users
          </router-link>
          <router-link
            to="/admin/campaigns"
            class="block w-full text-left px-4 py-3 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors"
          >
            Manage Campaigns
          </router-link>
          <router-link
            to="/admin/settings"
            class="block w-full text-left px-4 py-3 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors"
          >
            Platform Settings
          </router-link>
          <router-link
            to="/admin/reports"
            class="block w-full text-left px-4 py-3 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors"
          >
            View Reports
          </router-link>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
        <div class="space-y-3">
          <div v-for="activity in recentActivity" :key="activity.id" class="flex items-center space-x-3">
            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
            <div class="flex-1">
              <p class="text-sm text-gray-900">{{ activity.message }}</p>
              <p class="text-xs text-gray-500">{{ activity.time }}</p>
            </div>
          </div>
          <div v-if="recentActivity.length === 0" class="text-center py-4">
            <p class="text-gray-500 text-sm">No recent activity</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

interface Stats {
  total_users: number
  active_users: number
  total_campaigns: number
  active_campaigns: number
  pending_campaigns: number
  completed_campaigns: number
  total_donations: number
  total_amount_raised: number
  featured_campaigns: number
}

interface Activity {
  id: number
  message: string
  time: string
}

const stats = ref<Stats>({
  total_users: 0,
  active_users: 0,
  total_campaigns: 0,
  active_campaigns: 0,
  pending_campaigns: 0,
  completed_campaigns: 0,
  total_donations: 0,
  total_amount_raised: 0,
  featured_campaigns: 0
})

const recentActivity = ref<Activity[]>([])

const formatCurrency = (amount: number) => {
  return new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(amount)
}

const loadDashboardData = async () => {
  try {
    const [statsResponse, activityResponse] = await Promise.all([
      fetch('http://127.0.0.1:8000/api/admin/dashboard', {
        headers: {
          'Authorization': `Bearer ${authStore.token}`,
          'Content-Type': 'application/json'
        }
      }),
      fetch('http://127.0.0.1:8000/api/admin/activity', {
        headers: {
          'Authorization': `Bearer ${authStore.token}`,
          'Content-Type': 'application/json'
        }
      })
    ])

    if (statsResponse.ok) {
      const data = await statsResponse.json()
      stats.value = data.stats
    }

    if (activityResponse.ok) {
      const data = await activityResponse.json()
      recentActivity.value = data.activities || []
    }
  } catch (error) {
    console.error('Failed to load dashboard data:', error)
  }
}

onMounted(() => {
  loadDashboardData()
})
</script>