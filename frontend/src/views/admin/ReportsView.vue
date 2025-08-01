<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Reports & Analytics</h1>

    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Donation Summary -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Donation Summary</h3>
        <div class="space-y-3">
          <div class="flex justify-between">
            <span class="text-gray-600">Total Donations</span>
            <span class="font-semibold">${{ formatNumber(summary.totalDonations) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">This Month</span>
            <span class="font-semibold">${{ formatNumber(summary.thisMonth) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Average Donation</span>
            <span class="font-semibold">${{ formatNumber(summary.averageDonation) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Total Donors</span>
            <span class="font-semibold">{{ summary.totalDonors }}</span>
          </div>
        </div>
      </div>

      <!-- Campaign Performance -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Campaigns</h3>
        <div v-if="topCampaigns.length === 0" class="text-center py-4">
          <p class="text-gray-500">No campaigns found.</p>
        </div>
        <div v-else class="space-y-3">
          <div v-for="campaign in topCampaigns" :key="campaign.id" class="flex justify-between items-center">
            <div>
              <p class="font-medium text-gray-900">{{ campaign.title }}</p>
              <p class="text-sm text-gray-500">{{ campaign.user?.name || 'Unknown' }}</p>
            </div>
            <div class="text-right">
              <p class="font-semibold text-gray-900">${{ formatNumber(campaign.current_amount) }}</p>
              <p class="text-sm text-gray-500">{{ campaign.progress_percentage }}%</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Activity Chart -->
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
      <div v-if="activityData.length === 0" class="text-center py-8">
        <p class="text-gray-500">No activity data available.</p>
      </div>
      <div v-else class="h-64 flex items-end justify-center space-x-2">
        <div v-for="(value, index) in activityData" :key="index" class="flex flex-col items-center">
          <div 
            :class="['w-8 chart-bar', getChartBarHeightClass(value, maxActivity)]"
          ></div>
          <span class="text-xs text-gray-500 mt-1">{{ value }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useToast } from 'vue-toastification'
import { useAuthStore } from '../../stores/auth'
import { getChartBarHeightClass } from '../../utils/progressUtils'

const toast = useToast()
const authStore = useAuthStore()

interface Summary {
  totalDonations: number
  thisMonth: number
  averageDonation: number
  totalDonors: number
}

interface TopCampaign {
  id: number
  title: string
  current_amount: number
  progress_percentage: number
  user?: {
    id: number
    name: string
  }
}

const summary = ref<Summary>({
  totalDonations: 0,
  thisMonth: 0,
  averageDonation: 0,
  totalDonors: 0
})

const topCampaigns = ref<TopCampaign[]>([])
const activityData = ref<number[]>([])
const loading = ref(false)

const maxActivity = computed(() => activityData.value.length > 0 ? Math.max(...activityData.value) : 0)

const formatNumber = (num: number) => {
  return new Intl.NumberFormat().format(num)
}

const loadReports = async () => {
  loading.value = true
  try {
    const [summaryResponse, campaignsResponse, activityResponse] = await Promise.all([
      fetch('http://127.0.0.1:8000/api/admin/reports/summary', {
        headers: {
          'Authorization': `Bearer ${authStore.token}`,
          'Content-Type': 'application/json'
        }
      }),
      fetch('http://127.0.0.1:8000/api/admin/reports/top-campaigns', {
        headers: {
          'Authorization': `Bearer ${authStore.token}`,
          'Content-Type': 'application/json'
        }
      }),
      fetch('http://127.0.0.1:8000/api/admin/reports/activity', {
        headers: {
          'Authorization': `Bearer ${authStore.token}`,
          'Content-Type': 'application/json'
        }
      })
    ])

    if (summaryResponse.ok) {
      const data = await summaryResponse.json()
      summary.value = data.summary || summary.value
    }

    if (campaignsResponse.ok) {
      const data = await campaignsResponse.json()
      topCampaigns.value = data.campaigns || []
    }

    if (activityResponse.ok) {
      const data = await activityResponse.json()
      activityData.value = data.activity || []
    }
  } catch (error) {
    console.error('Error loading reports:', error)
    toast.error('Failed to load reports')
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadReports()
})
</script>