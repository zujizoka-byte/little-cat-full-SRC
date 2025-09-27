<template>
  <header class="bg-white shadow-lg border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center py-4">
        <div class="flex items-center">
          <h1 class="text-3xl font-bold text-gray-800 font-display animate-fade-in">Litle Cat</h1>
        </div>
        <div class="flex items-center gap-4">
          <!-- User not logged in -->
          <template v-if="!user">
            <Link
              :href="route('register')"
              class="px-6 py-2 rounded-lg transition-all duration-200 hover:scale-105 bg-yellow-400 hover:bg-yellow-500 text-black font-medium shadow-sm hover:shadow-md"
            >
              Đăng ký
            </Link>
          </template>
          <!-- User logged in -->
          <template v-else>
            <!-- User dropdown menu -->
            <div class="relative" ref="dropdownRef">
              <button
                @click="toggleDropdown"
                class="flex items-center space-x-2 px-3 py-2 text-primary-700 hover:bg-primary-100 rounded-lg transition-colors"
              >
                <div class="w-8 h-8 bg-secondary-600 rounded-full flex items-center justify-center">
                  <span class="text-white font-semibold text-sm">{{ user.name.charAt(0).toUpperCase() }}</span>
                </div>
                <span class="font-medium">{{ user.name }}</span>
                <svg class="w-4 h-4" :class="{ 'rotate-180': isDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </button>

              <!-- Dropdown menu -->
              <div
                v-show="isDropdownOpen"
                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-primary-200 py-1 z-50"
              >
                <Link
                  :href="route('profile.edit')"
                  class="block px-4 py-2 text-sm text-primary-700 hover:bg-primary-100 transition-colors"
                >
                  ⚙️ Cài đặt profile
                </Link>
                <Link
                  :href="route('quiz.results.index')"
                  class="block px-4 py-2 text-sm text-primary-700 hover:bg-primary-100 transition-colors"
                >
                  📊 Kết quả thi
                </Link>
                <hr class="my-1">
                <button
                  @click="logout"
                  class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors"
                >
                  🚪 Đăng xuất
                </button>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

// Get auth data directly from Inertia
const page = usePage()
const user = page.props.auth?.user || null

// Dropdown state
const isDropdownOpen = ref(false)
const dropdownRef = ref(null)

// Toggle dropdown
const toggleDropdown = () => {
  isDropdownOpen.value = !isDropdownOpen.value
}

// Close dropdown when clicking outside
const handleClickOutside = (event) => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    isDropdownOpen.value = false
  }
}

// Logout function
const logout = () => {
  router.post(route('logout'))
}

// Add/remove event listener
onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>
