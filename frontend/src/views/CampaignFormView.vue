<template>
  <div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
          {{ isEditing ? 'Edit Campaign' : 'Create New Campaign' }}
        </h1>
        <p class="text-gray-600 mt-2">
          {{ isEditing ? 'Update your campaign details below.' : 'Fill in the details below to create your campaign.' }}
        </p>
      </div>

      <form @submit.prevent="handleSubmit" class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Title -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Campaign Title *</label>
            <input
              v-model="form.title"
              type="text"
              required
              placeholder="Enter campaign title"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>

          <!-- Description -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
            <textarea
              v-model="form.description"
              required
              rows="4"
              placeholder="Describe your campaign and its goals..."
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            ></textarea>
          </div>

          <!-- Category -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Cause/Category *</label>
            <select
              v-model="form.category_id"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Select a cause</option>
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
          </div>

          <!-- Target Amount -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Target Amount ($) *</label>
            <input
              v-model="form.target_amount"
              type="number"
              required
              min="1"
              step="0.01"
              placeholder="1000"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>

          <!-- End Date -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">End Date *</label>
            <input
              v-model="form.end_date"
              type="date"
              required
              :min="minDate"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>

          <!-- Image URL -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Image URL (Optional)</label>
            <input
              v-model="form.image_url"
              type="url"
              placeholder="https://example.com/image.jpg"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <p class="text-sm text-gray-500 mt-1">Provide a URL to an image for your campaign</p>
          </div>
        </div>

        <!-- Preview -->
        <div v-if="form.image_url" class="mt-6">
          <label class="block text-sm font-medium text-gray-700 mb-2">Image Preview</label>
          <div class="w-full h-48 bg-gray-200 rounded-md overflow-hidden">
            <img
              :src="form.image_url"
              :alt="form.title"
              class="w-full h-full object-cover"
              @error="handleImageError"
            />
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-4 mt-8">
          <button
            type="button"
            @click="$router.back()"
            class="px-6 py-2 text-sm font-medium text-gray-700 bg-gray-300 border border-transparent rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="loading"
            class="px-6 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="loading" class="flex items-center">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ isEditing ? 'Updating...' : 'Creating...' }}
            </span>
            <span v-else>{{ isEditing ? 'Update Campaign' : 'Create Campaign' }}</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useToast } from 'vue-toastification'
import { campaignAPI } from '../services/api'

const route = useRoute()
const router = useRouter()
const toast = useToast()

const loading = ref(false)
const campaignId = computed(() => route.params.id as string)
const isEditing = computed(() => !!campaignId.value)

const form = ref({
  title: '',
  description: '',
  target_amount: '',
  end_date: '',
  image_url: '',
  category_id: '' // Added category_id to form
})

const minDate = computed(() => {
  const tomorrow = new Date()
  tomorrow.setDate(tomorrow.getDate() + 1)
  return tomorrow.toISOString().split('T')[0]
})

const categories = ref([]) // Added categories state

const loadCampaign = async () => {
  if (!isEditing.value) return

  try {
    const response = await campaignAPI.show(parseInt(campaignId.value))
    const campaign = response.data.campaign
    
    form.value = {
      title: campaign.title,
      description: campaign.description,
      target_amount: campaign.target_amount.toString(),
      end_date: campaign.end_date,
      image_url: campaign.image_url || '',
      category_id: campaign.category_id // Load category_id
    }
  } catch (error: any) {
    console.error('Error loading campaign:', error)
    toast.error('Failed to load campaign details.')
    router.push('/my-campaigns')
  }
}

const loadCategories = async () => {
  try {
    const response = await campaignAPI.getCategories()
    categories.value = response.data.categories
  } catch (error: any) {
    console.error('Error loading categories:', error)
    toast.error('Failed to load categories.')
  }
}

const handleSubmit = async () => {
  loading.value = true
  
  try {
    const data = {
      title: form.value.title,
      description: form.value.description,
      target_amount: parseFloat(form.value.target_amount),
      end_date: form.value.end_date,
      image_url: form.value.image_url || null,
      category_id: parseInt(form.value.category_id) // Convert category_id to number
    }

    if (isEditing.value) {
      await campaignAPI.update(parseInt(campaignId.value), data)
      toast.success('Campaign updated successfully!')
    } else {
      await campaignAPI.create(data)
      toast.success('Campaign created successfully!')
    }

    router.push('/my-campaigns')
  } catch (error: any) {
    console.error('Error saving campaign:', error)
    const message = error.response?.data?.message || 'Failed to save campaign. Please try again.'
    toast.error(message)
  } finally {
    loading.value = false
  }
}

const handleImageError = () => {
  toast.error('Invalid image URL. Please check the URL and try again.')
}

onMounted(() => {
  loadCampaign()
  loadCategories() // Load categories on mount
})
</script>