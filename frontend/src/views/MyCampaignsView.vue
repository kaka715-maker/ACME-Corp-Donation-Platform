<template>
  <div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-gray-900">My Campaigns</h1>
      <button
        @click="$router.push('/campaigns/create')"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Create Campaign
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
            placeholder="Search campaigns..."
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
          <select
            v-model="filters.status"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="completed">Completed</option>
            
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Cause</label>
          <select
            v-model="filters.category"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">All Causes</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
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

    <!-- Campaigns Grid -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="displayCampaigns.length === 0" class="text-center py-12">
      <div class="text-gray-500 text-lg mb-4">You haven't created any campaigns yet.</div>
      <button
        @click="$router.push('/campaigns/create')"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg"
      >
        Create Your First Campaign
      </button>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="campaign in displayCampaigns"
        :key="campaign.id"
        class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
      >
        <!-- Campaign Image -->
        <div class="h-48 bg-gray-200 flex items-center justify-center">
          <img
            v-if="campaign.image_url"
            :src="campaign.image_url"
            :alt="campaign.title"
            class="w-full h-full object-cover"
          />
          <div v-else class="text-gray-400">
            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
        </div>

        <!-- Campaign Content -->
        <div class="p-6">
          <div class="flex justify-between items-start mb-2">
            <h3 class="text-xl font-semibold text-gray-900 line-clamp-2">{{ campaign.title }}</h3>
            <span
              class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
              :class="getStatusClass(campaign.status)"
            >
              {{ campaign.status }}
            </span>
          </div>

          <div class="mb-2">
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
              {{ campaign.category?.name || 'General' }}
            </span>
          </div>

          <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ campaign.description }}</p>

          <!-- Progress Bar -->
          <div class="mb-4">
            <div class="flex justify-between text-sm text-gray-600 mb-1">
              <span>Progress</span>
              <span>{{ campaign.progress_percentage }}%</span>
            </div>
            <div class="progress-bar">
              <div
                :class="[getProgressFillClass(campaign.progress_percentage), getProgressWidthClass(campaign.progress_percentage)]"
              ></div>
            </div>
          </div>

          <!-- Amount Info -->
          <div class="flex justify-between text-sm mb-4">
            <div>
              <span class="text-gray-500">Raised:</span>
              <span class="font-semibold text-gray-900">${{ formatNumber(campaign.current_amount) }}</span>
            </div>
            <div>
              <span class="text-gray-500">Goal:</span>
              <span class="font-semibold text-gray-900">${{ formatNumber(campaign.target_amount) }}</span>
            </div>
          </div>

          <!-- Days Remaining -->
          <div class="text-sm text-gray-500 mb-4">
            <span v-if="campaign.days_remaining > 0">{{ campaign.days_remaining }} days remaining</span>
            <span v-else class="text-red-500">Campaign ended</span>
          </div>

          <!-- Actions -->
          <div class="flex space-x-2">
            <button
              @click="$router.push(`/campaigns/${campaign.id}`)"
              class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium"
            >
              View Details
            </button>
            <button
              @click="$router.push(`/campaigns/${campaign.id}/edit`)"
              class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm"
            >
              Edit
            </button>
            <button
              @click="deleteCampaign(campaign)"
              class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm"
            >
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="pagination && pagination.last_page > 1" class="mt-8 flex justify-center">
      <nav class="flex space-x-2">
        <button
          v-for="page in pagination.last_page"
          :key="page"
          @click="loadCampaigns(page)"
          :class="[
            'px-3 py-2 rounded-md text-sm font-medium',
            page === pagination.current_page
              ? 'bg-blue-600 text-white'
              : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-300'
          ]"
        >
          {{ page }}
        </button>
      </nav>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useToast } from 'vue-toastification'
import { useAuthStore } from '../stores/auth'
import { campaignAPI } from '../services/api'
import { getProgressWidthClass, getProgressFillClass, getStatusBadgeClass } from '../utils/progressUtils'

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
  days_remaining: number
  image_url?: string
  status: 'active' | 'completed'
  end_date: string
  category_id?: number
  user: {
    id: number
    name: string
    first_name: string
    last_name: string
  }
  can_edit: boolean
  can_delete: boolean
  category?: {
    id: number
    name: string
  }
}

interface Pagination {
  current_page: number
  last_page: number
  per_page: number
  total: number
}

const campaigns = ref<Campaign[]>([])
const loading = ref(false)
const pagination = ref<Pagination | null>(null)

const filters = ref({
  search: '',
  status: '',
  category: ''
})

const categories = ref<{ id: number; name: string }[]>([])

const displayCampaigns = computed(() => {
  let filtered = campaigns.value

  if (filters.value.search) {
    const searchTerm = filters.value.search.toLowerCase()
    filtered = filtered.filter(campaign =>
      campaign.title.toLowerCase().includes(searchTerm) ||
      campaign.description.toLowerCase().includes(searchTerm)
    )
  }

  if (filters.value.status) {
    filtered = filtered.filter(campaign => campaign.status === filters.value.status)
  }

  if (filters.value.category) {
    filtered = filtered.filter(campaign => campaign.category_id === parseInt(filters.value.category))
  }

  return filtered
})

const hasActiveFilters = computed(() => {
  return filters.value.search || filters.value.status || filters.value.category
})

const loadCampaigns = async (page = 1) => {
  loading.value = true
  try {
    const response = await campaignAPI.myCampaigns(page)
    campaigns.value = response.data.campaigns
    pagination.value = response.data.pagination
  } catch (error: any) {
    console.error('Error loading campaigns:', error)
    toast.error('Failed to load your campaigns. Please try again.')
  } finally {
    loading.value = false
  }
}

const loadCategories = async () => {
  try {
    const response = await campaignAPI.getCategories()
    categories.value = response.data.categories
  } catch (error: any) {
    console.error('Error loading categories:', error)
    toast.error('Failed to load categories. Please try again.')
  }
}

const deleteCampaign = async (campaign: Campaign) => {
  if (!confirm(`Are you sure you want to delete "${campaign.title}"?`)) return

  try {
    await campaignAPI.delete(campaign.id)
    toast.success('Campaign deleted successfully!')
    await loadCampaigns()
  } catch (error: any) {
    console.error('Error deleting campaign:', error)
    toast.error('Failed to delete campaign. Please try again.')
  }
}

const clearFilters = () => {
  filters.value = {
    search: '',
    status: '',
    category: ''
  }
}

const getStatusClass = (status: string) => {
  switch (status) {
    case 'active':
      return 'bg-green-100 text-green-800'
    case 'completed':
      return 'bg-blue-100 text-blue-800'

    default:
      return 'bg-gray-100 text-gray-800'
  }
}

const formatNumber = (num: number) => {
  return new Intl.NumberFormat().format(num)
}

onMounted(() => {
  loadCampaigns()
  loadCategories()
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>