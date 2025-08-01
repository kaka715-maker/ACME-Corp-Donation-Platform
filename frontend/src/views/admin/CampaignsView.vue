<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Manage Campaigns</h1>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Campaign List</h2>
      </div>
      
      <div v-if="loading" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
      
      <div v-else-if="campaigns.length === 0" class="text-center py-12">
        <p class="text-gray-500">No campaigns found.</p>
      </div>
      
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Creator</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Goal</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Raised</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="campaign in campaigns" :key="campaign.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ campaign.title }}</div>
                <div class="text-sm text-gray-500">{{ campaign.category?.name }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ campaign.user?.name || 'Unknown' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">${{ formatNumber(campaign.target_amount) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">${{ formatNumber(campaign.current_amount) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ campaign.progress_percentage }}%</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="getStatusBadgeClass(campaign.status)">
                  {{ campaign.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button 
                  @click="editCampaign(campaign)"
                  class="text-blue-600 hover:text-blue-900 mr-3"
                >
                  Edit
                </button>
                <button 
                  @click="deleteCampaign(campaign)"
                  class="text-red-600 hover:text-red-900"
                >
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useToast } from 'vue-toastification'
import { useAuthStore } from '../../stores/auth'
import { getStatusBadgeClass } from '../../utils/progressUtils'

const router = useRouter()
const toast = useToast()
const authStore = useAuthStore()

interface Campaign {
  id: number
  title: string
  description: string
  target_amount: number
  current_amount: number
  progress_percentage: number
  status: string
  user?: {
    id: number
    name: string
  }
  category?: {
    id: number
    name: string
  }
}

const campaigns = ref<Campaign[]>([])
const loading = ref(false)

const formatNumber = (num: number) => {
  return new Intl.NumberFormat().format(num)
}

const loadCampaigns = async () => {
  loading.value = true
  try {
    const response = await fetch('http://127.0.0.1:8000/api/admin/campaigns', {
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
        'Content-Type': 'application/json'
      }
    })
    
    if (response.ok) {
      const data = await response.json()
      campaigns.value = data.campaigns || []
    } else {
      toast.error('Failed to load campaigns')
    }
  } catch (error) {
    console.error('Error loading campaigns:', error)
    toast.error('Failed to load campaigns')
  } finally {
    loading.value = false
  }
}

const editCampaign = (campaign: Campaign) => {
  router.push(`/campaigns/${campaign.id}/edit`)
}

const deleteCampaign = async (campaign: Campaign) => {
  if (!confirm(`Are you sure you want to delete "${campaign.title}"?`)) return

  try {
    const response = await fetch(`http://127.0.0.1:8000/api/campaigns/${campaign.id}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
        'Content-Type': 'application/json'
      }
    })
    
    if (response.ok) {
      toast.success('Campaign deleted successfully')
      await loadCampaigns()
    } else {
      toast.error('Failed to delete campaign')
    }
  } catch (error) {
    console.error('Error deleting campaign:', error)
    toast.error('Failed to delete campaign')
  }
}

onMounted(() => {
  loadCampaigns()
})
</script>