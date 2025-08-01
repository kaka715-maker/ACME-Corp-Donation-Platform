<template>
  <div class="container mx-auto px-4 py-8">
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="!campaign" class="text-center py-12">
      <div class="text-gray-500 text-lg">Campaign not found.</div>
    </div>

    <div v-else class="max-w-4xl mx-auto">
      <!-- Campaign Header -->
      <div class="mb-8">
        <div class="flex justify-between items-start">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ campaign.title }}</h1>
            <p class="text-gray-600">{{ campaign.description }}</p>
          </div>
          <span :class="getStatusBadgeClass(campaign.status)">
            {{ campaign.status }}
          </span>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
          <!-- Campaign Image -->
          <div class="bg-gray-200 rounded-lg overflow-hidden mb-6">
            <img
              v-if="campaign.image_url"
              :src="campaign.image_url"
              :alt="campaign.title"
              class="w-full h-64 object-cover"
            />
            <div v-else class="w-full h-64 flex items-center justify-center text-gray-400">
              <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>

          <!-- Campaign Details -->
          <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">About This Campaign</h2>
            <div class="mb-4">
              <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                {{ campaign.category?.name || 'General' }}
              </span>
            </div>
            <p class="text-gray-700 leading-relaxed">{{ campaign.description }}</p>
          </div>

          <!-- Creator Info -->
          <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Campaign Creator</h2>
            <div class="flex items-center" v-if="campaign.user">
              <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center mr-4">
                <span class="text-lg font-semibold text-gray-700">
                  {{ campaign.user.first_name?.charAt(0) || '' }}{{ campaign.user.last_name?.charAt(0) || '' }}
                </span>
              </div>
              <div>
                <p class="font-semibold text-gray-900">{{ campaign.user.name || 'Unknown User' }}</p>
                <p class="text-sm text-gray-600">Campaign Creator</p>
              </div>
            </div>
            <div v-else class="text-gray-500">
              <p>Creator information not available</p>
            </div>
          </div>

          <!-- Recent Donations -->
          <div v-if="recentDonations.length > 0" class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Donations</h2>
            <div class="space-y-3">
              <div
                v-for="donation in recentDonations"
                :key="donation.id"
                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
              >
                <div class="flex items-center">
                  <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                  </div>
                  <div>
                    <p class="font-medium text-gray-900">
                      {{ donation.donor_name }}
                    </p>
                    <p v-if="donation.message" class="text-sm text-gray-600">{{ donation.message }}</p>
                  </div>
                </div>
                <div class="text-right">
                  <p class="font-semibold text-gray-900">${{ formatNumber(donation.amount) }}</p>
                  <p class="text-xs text-gray-500">{{ formatDate(donation.created_at) }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
          <!-- Progress Card -->
          <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Campaign Progress</h3>
            
            <!-- Progress Bar -->
            <div class="mb-4">
              <div class="flex justify-between text-sm text-gray-600 mb-2">
                <span>Progress</span>
                <span>{{ campaign.progress_percentage }}%</span>
              </div>
                          <div class="progress-bar h-3">
              <div
                :class="[getProgressFillClass(campaign.progress_percentage), getProgressWidthClass(campaign.progress_percentage)]"
              ></div>
            </div>
            </div>

            <!-- Amount Info -->
            <div class="space-y-3 mb-6">
              <div class="flex justify-between">
                <span class="text-gray-600">Raised</span>
                <span class="font-semibold text-gray-900">${{ formatNumber(campaign.current_amount) }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-600">Goal</span>
                <span class="font-semibold text-gray-900">${{ formatNumber(campaign.target_amount) }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-600">Remaining</span>
                <span class="font-semibold text-gray-900">${{ formatNumber(campaign.target_amount - campaign.current_amount) }}</span>
              </div>
            </div>

            <!-- Days Remaining -->
            <div class="text-center p-4 bg-gray-50 rounded-lg">
              <div class="text-2xl font-bold text-gray-900">
                {{ campaign.days_remaining }}
              </div>
              <div class="text-sm text-gray-600">
                {{ campaign.days_remaining === 1 ? 'day' : 'days' }} remaining
              </div>
            </div>
          </div>

          <!-- Donation Form -->
          <div v-if="campaign.status === 'active' && campaign.days_remaining > 0 && !isCampaignCompleted" class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Make a Donation</h3>
            
            <!-- Show login prompt for non-authenticated users -->
            <div v-if="!authStore.isAuthenticated" class="text-center py-6">
              <div class="mb-4">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <h4 class="text-lg font-medium text-gray-900 mb-2">Login Required</h4>
              <p class="text-gray-600 mb-4">You must be logged in to make a donation.</p>
              <router-link
                to="/login"
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
              >
                Login to Donate
              </router-link>
            </div>
            
            <!-- Show donation form for authenticated users -->
            <form v-else @submit.prevent="handleDonation" class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Amount ($)</label>
                <input
                  v-model="donationAmount"
                  type="number"
                  min="1"
                  step="0.01"
                  required
                  placeholder="Enter amount"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Message (Optional)</label>
                <textarea
                  v-model="donationMessage"
                  rows="3"
                  placeholder="Leave a message of support..."
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                ></textarea>
              </div>

              <div class="flex items-center">
                <input
                  v-model="isAnonymous"
                  type="checkbox"
                  id="anonymous"
                  class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
                <label for="anonymous" class="ml-2 block text-sm text-gray-700">
                  Make this donation anonymous
                </label>
              </div>

              <button
                type="submit"
                :disabled="donating"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-md font-medium disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="donating" class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Processing...
                </span>
                <span v-else>Donate Now</span>
              </button>
            </form>
          </div>

          <!-- Campaign Completed Message -->
          <div v-if="campaign.status === 'completed' || isCampaignCompleted" class="bg-green-50 border border-green-200 rounded-lg p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <svg class="h-8 w-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div class="ml-3">
                <h3 class="text-lg font-medium text-green-800">Campaign Goal Reached!</h3>
                <p class="text-green-700">This campaign has successfully reached its funding goal and is no longer accepting donations.</p>
              </div>
            </div>
          </div>

          <!-- Campaign Actions -->
          <div v-if="campaign.can_edit || campaign.can_delete" class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Campaign Actions</h3>
            <div class="space-y-2">
              <button
                v-if="campaign.can_edit"
                @click="$router.push(`/campaigns/${campaign.id}/edit`)"
                class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-2 px-4 rounded-md text-sm font-medium"
              >
                Edit Campaign
              </button>
              <button
                v-if="campaign.can_delete"
                @click="deleteCampaign"
                class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-md text-sm font-medium"
              >
                Delete Campaign
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useToast } from 'vue-toastification'
import { campaignAPI, donationAPI } from '../services/api'
import { useAuthStore } from '../stores/auth'
import { getProgressWidthClass, getProgressFillClass, getStatusBadgeClass } from '../utils/progressUtils'

const route = useRoute()
const router = useRouter()
const toast = useToast()

const authStore = useAuthStore()
const campaign = ref<any>(null)
const loading = ref(false)
const donating = ref(false)
const donationAmount = ref('')
const donationMessage = ref('')
const isAnonymous = ref(false)
const recentDonations = ref<any[]>([])

// Computed property to check if campaign is completed
const isCampaignCompleted = computed(() => {
  if (!campaign.value) return false
  return campaign.value.current_amount >= campaign.value.target_amount
})

const loadCampaign = async () => {
  loading.value = true
  try {
    const response = await campaignAPI.show(parseInt(route.params.id as string))
    
    if (response.data.campaign) {
      campaign.value = response.data.campaign
      // Ensure user object exists
      if (!campaign.value.user) {
        console.warn('Campaign user data is missing')
        campaign.value.user = {
          id: 0,
          name: 'Unknown User',
          first_name: 'Unknown',
          last_name: 'User'
        }
      }
      // Load recent donations after campaign is loaded
      await loadRecentDonations()
    } else {
      toast.error('Campaign not found')
      router.push('/campaigns')
    }
  } catch (error: any) {
    console.error('Error loading campaign:', error)
    toast.error('Failed to load campaign details.')
    router.push('/campaigns')
  } finally {
    loading.value = false
  }
}

const handleDonation = async () => {
  if (!donationAmount.value || parseFloat(donationAmount.value) <= 0) {
    toast.error('Please enter a valid donation amount.')
    return
  }

  donating.value = true
  try {
    const donationData = {
      campaign_id: campaign.value.id,
      amount: parseFloat(donationAmount.value),
      message: donationMessage.value,
      is_anonymous: isAnonymous.value,
      currency: 'USD',
      payment_method: 'demo'
    }

    const response = await donationAPI.create(donationData)
    
    toast.success(response.data.message || 'Thank you for your donation!')
    donationAmount.value = ''
    donationMessage.value = ''
    isAnonymous.value = false
    
    // Reload campaign to update progress and recent donations
    await loadCampaign()
  } catch (error: any) {
    console.error('Error processing donation:', error)
    // Error handling is done by the API interceptor
  } finally {
    donating.value = false
  }
}

const deleteCampaign = async () => {
  if (!confirm(`Are you sure you want to delete "${campaign.value.title}"?`)) return

  try {
    await campaignAPI.delete(campaign.value.id)
    toast.success('Campaign deleted successfully!')
    router.push('/my-campaigns')
  } catch (error: any) {
    console.error('Error deleting campaign:', error)
    toast.error('Failed to delete campaign. Please try again.')
  }
}



const formatNumber = (num: number) => {
  return new Intl.NumberFormat().format(num)
}

const formatDate = (dateString: string) => {
  const date = new Date(dateString)
  return date.toLocaleDateString()
}

const loadRecentDonations = async () => {
  try {
    const response = await donationAPI.campaignDonations(parseInt(route.params.id as string))
    recentDonations.value = response.data.data || []
  } catch (error: any) {
    console.error('Error loading recent donations:', error)
    // Don't show error toast for donations, just log it
  }
}

onMounted(() => {
  loadCampaign()
})
</script>