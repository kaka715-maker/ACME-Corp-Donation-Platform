<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Platform Settings</h1>

    <div class="bg-white rounded-lg shadow-md p-8">
      <form @submit.prevent="saveSettings" class="space-y-6">
        <div>
          <label for="appName" class="block text-sm font-medium text-gray-700 mb-2">
            Application Name
          </label>
          <input
            id="appName"
            v-model="settings.appName"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label for="minDonation" class="block text-sm font-medium text-gray-700 mb-2">
            Minimum Donation Amount ($)
          </label>
          <input
            id="minDonation"
            v-model="settings.minDonation"
            type="number"
            min="0"
            step="0.01"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label for="maxDonation" class="block text-sm font-medium text-gray-700 mb-2">
            Maximum Donation Amount ($)
          </label>
          <input
            id="maxDonation"
            v-model="settings.maxDonation"
            type="number"
            min="0"
            step="0.01"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label for="currency" class="block text-sm font-medium text-gray-700 mb-2">
            Default Currency
          </label>
          <select
            id="currency"
            v-model="settings.currency"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="USD">USD ($)</option>
            <option value="EUR">EUR (€)</option>
            <option value="GBP">GBP (£)</option>
          </select>
        </div>

        <div>
          <label for="defaultCategory" class="block text-sm font-medium text-gray-700 mb-2">
            Default Campaign Category
          </label>
          <select
            id="defaultCategory"
            v-model="settings.defaultCategory"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Select a category</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="flex items-center">
            <input
              v-model="settings.allowAnonymousDonations"
              type="checkbox"
              class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
            />
            <span class="ml-2 text-sm text-gray-700">Allow anonymous donations</span>
          </label>
        </div>

        <div>
          <label class="flex items-center">
            <input
              v-model="settings.showDonorNames"
              type="checkbox"
              class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
            />
            <span class="ml-2 text-sm text-gray-700">Show donor names on campaign pages</span>
          </label>
        </div>

        <div class="flex justify-end space-x-4">
          <button
            type="button"
            @click="resetSettings"
            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors"
          >
            Reset
          </button>
          <button
            type="submit"
            :disabled="saving"
            class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors disabled:opacity-50"
          >
            {{ saving ? 'Saving...' : 'Save Settings' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useToast } from 'vue-toastification'
import { useAuthStore } from '../../stores/auth'

const toast = useToast()
const authStore = useAuthStore()

interface Settings {
  appName: string
  minDonation: number
  maxDonation: number
  currency: string
  defaultCategory: number | null
  allowAnonymousDonations: boolean
  showDonorNames: boolean
}

interface Category {
  id: number
  name: string
}

const settings = ref<Settings>({
  appName: 'ACME Corp Donation Platform',
  minDonation: 1.00,
  maxDonation: 10000.00,
  currency: 'USD',
  defaultCategory: null,
  allowAnonymousDonations: true,
  showDonorNames: true
})

const categories = ref<Category[]>([])
const saving = ref(false)

const loadSettings = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/admin/settings', {
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
        'Content-Type': 'application/json'
      }
    })
    
    if (response.ok) {
      const data = await response.json()
      settings.value = { ...settings.value, ...data.settings }
    }
  } catch (error) {
    console.error('Error loading settings:', error)
  }
}

const loadCategories = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/categories', {
      headers: {
        'Content-Type': 'application/json'
      }
    })
    
    if (response.ok) {
      const data = await response.json()
      categories.value = data.categories || []
    }
  } catch (error) {
    console.error('Error loading categories:', error)
  }
}

const saveSettings = async () => {
  saving.value = true
  try {
    const response = await fetch('http://127.0.0.1:8000/api/admin/settings', {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(settings.value)
    })
    
    if (response.ok) {
      toast.success('Settings saved successfully')
    } else {
      toast.error('Failed to save settings')
    }
  } catch (error) {
    console.error('Error saving settings:', error)
    toast.error('Failed to save settings')
  } finally {
    saving.value = false
  }
}

const resetSettings = () => {
  settings.value = {
    appName: 'ACME Corp Donation Platform',
    minDonation: 1.00,
    maxDonation: 10000.00,
    currency: 'USD',
    defaultCategory: null,
    allowAnonymousDonations: true,
    showDonorNames: true
  }
}

onMounted(async () => {
  await Promise.all([
    loadSettings(),
    loadCategories()
  ])
})
</script>