<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My Donations</h1>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Donation History</h2>
      </div>
      
      <div class="divide-y divide-gray-200">
        <div v-for="donation in donations" :key="donation.id" class="px-6 py-4">
          <div class="flex justify-between items-center">
            <div>
              <h3 class="text-lg font-medium text-gray-900">{{ donation.campaign }}</h3>
              <p class="text-sm text-gray-500">{{ donation.date }}</p>
            </div>
            <div class="text-right">
              <span class="text-lg font-semibold text-green-600">${{ donation.amount }}</span>
              <p class="text-sm text-gray-500">{{ donation.status }}</p>
            </div>
          </div>
        </div>
      </div>

      <div v-if="loading" class="px-6 py-8 text-center">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="mt-2 text-gray-600">Loading donations...</p>
      </div>

      <div v-if="!loading && donations.length === 0" class="px-6 py-8 text-center">
        <p class="text-gray-600">You haven't made any donations yet.</p>
        <router-link
          to="/campaigns"
          class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
        >
          Browse Campaigns
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'

interface Donation {
  id: number
  campaign: string
  amount: number
  date: string
  status: string
}

const donations = ref<Donation[]>([])
const loading = ref(true)

onMounted(async () => {
  try {
    // TODO: Replace with actual API call
    // const response = await api.get('/my-donations')
    // donations.value = response.data
    
    // Mock data for now
    donations.value = [
      {
        id: 1,
        campaign: "Help Local Food Bank",
        amount: 100,
        date: "2024-01-20",
        status: "Completed"
      },
      {
        id: 2,
        campaign: "Education for All",
        amount: 250,
        date: "2024-01-15",
        status: "Completed"
      }
    ]
  } catch (error) {
    console.error('Error loading donations:', error)
  } finally {
    loading.value = false
  }
})
</script>