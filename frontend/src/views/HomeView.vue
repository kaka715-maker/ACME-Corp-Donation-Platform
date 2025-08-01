<template>
  <div class="space-y-8">
    <!-- Hero Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
      <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
          Make a Difference Today
        </h1>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
          Join your fellow ACME Corp employees in supporting meaningful causes and making a positive impact in our community.
        </p>
        <div class="flex justify-center space-x-4">
          <router-link
            to="/campaigns"
            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
          >
            Browse Campaigns
          </router-link>
          <router-link
            v-if="authStore.isAuthenticated"
            to="/campaigns/create"
            class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
          >
            Create Campaign
          </router-link>
        </div>
      </div>
    </div>

    <!-- Statistics Section -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-8 h-8 bg-blue-100 rounded-md flex items-center justify-center">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-500">Total Donated</p>
            <p class="text-2xl font-semibold text-gray-900">${{ formatCurrency(stats.total_donated) }}</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-8 h-8 bg-green-100 rounded-md flex items-center justify-center">
              <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-500">This Year</p>
            <p class="text-2xl font-semibold text-gray-900">${{ formatCurrency(stats.total_donated_this_year) }}</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-8 h-8 bg-purple-100 rounded-md flex items-center justify-center">
              <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-500">Total Donations</p>
            <p class="text-2xl font-semibold text-gray-900">{{ stats.total_donations }}</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-8 h-8 bg-yellow-100 rounded-md flex items-center justify-center">
              <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-500">Favorite Cause</p>
            <p class="text-lg font-semibold text-gray-900">{{ stats.favorite_cause || 'None' }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Featured Campaigns -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">Featured Campaigns</h2>
      </div>
      <div class="p-6">
        <div v-if="loading" class="flex justify-center py-8">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>
        <div v-else-if="featuredCampaigns.length === 0" class="text-center py-8">
          <p class="text-gray-500">No featured campaigns available at the moment.</p>
        </div>
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="campaign in featuredCampaigns"
            :key="campaign.id"
            class="bg-gray-50 rounded-lg p-6 hover:shadow-md transition-shadow"
          >
            <div class="flex items-center justify-between mb-4">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                {{ campaign.category?.name }}
              </span>
              <span v-if="campaign.is_featured" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                Featured
              </span>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ campaign.title }}</h3>
            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ campaign.short_description || campaign.description }}</p>
            
            <!-- Progress Bar -->
            <div class="mb-4">
              <div class="flex justify-between text-sm text-gray-600 mb-1">
                <span>Progress</span>
                <span>{{ Math.round(campaign.progress_percentage || 0) }}%</span>
              </div>
              <div class="progress-bar">
                <div
                  :class="[getProgressFillClass(campaign.progress_percentage || 0), getProgressWidthClass(campaign.progress_percentage || 0)]"
                ></div>
              </div>
            </div>

            <div class="flex justify-between items-center text-sm text-gray-600 mb-4">
              <span>Raised: ${{ formatCurrency(campaign.current_amount) }}</span>
              <span>Goal: ${{ formatCurrency(campaign.goal_amount) }}</span>
            </div>

            <router-link
              :to="`/campaigns/${campaign.id}`"
              class="block w-full text-center bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition-colors"
            >
              View Campaign
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-sm p-8 text-center text-white">
      <h2 class="text-2xl font-bold mb-4">Ready to Make a Difference?</h2>
      <p class="text-blue-100 mb-6 max-w-2xl mx-auto">
        Join thousands of ACME Corp employees who are already making an impact through charitable giving.
      </p>
      <div class="flex justify-center space-x-4">
        <router-link
          to="/campaigns"
          class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-50"
        >
          Explore Campaigns
        </router-link>
        <router-link
          v-if="authStore.isAuthenticated"
          to="/campaigns/create"
          class="inline-flex items-center px-6 py-3 border border-white text-base font-medium rounded-md text-white hover:bg-blue-800"
        >
          Start Your Campaign
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import { getProgressWidthClass, getProgressFillClass } from '../utils/progressUtils'

const authStore = useAuthStore()
const loading = ref(false)
const featuredCampaigns = ref<any[]>([])
const stats = ref({
  total_donated: 0,
  total_donated_this_year: 0,
  total_donations: 0,
  donations_this_year: 0,
  favorite_cause: ''
})

const formatCurrency = (amount: number) => {
  return new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(amount)
}

const loadFeaturedCampaigns = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/campaigns/featured', {
      headers: {
        'Content-Type': 'application/json'
      }
    })
    
    if (response.ok) {
      const data = await response.json()
      featuredCampaigns.value = data.data || data
    }
  } catch (error) {
    console.error('Failed to load featured campaigns:', error)
  }
}

const loadStats = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/donations/statistics', {
      headers: {
        'Content-Type': 'application/json'
      }
    })
    
    if (response.ok) {
      const data = await response.json()
      stats.value = data.statistics || data
    }
  } catch (error) {
    console.error('Failed to load statistics:', error)
  }
}

onMounted(async () => {
  loading.value = true
  await Promise.all([
    loadFeaturedCampaigns(),
    loadStats()
  ])
  loading.value = false
})
</script> 