<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Conditional Header -->
    <Header v-if="!isQuizPage" />
    <div class="flex">
      <!-- Sidebar - Only show if not on home page -->
      <div v-if="showSidebar" class="w-96 bg-white shadow-lg min-h-screen">
        <slot name="sidebar" />
      </div>

      <!-- Main Content -->
      <div class="flex-1">
        <div
          v-if="showSidebar"
          class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 md:space-y-10 space-y-5 py-6"
        >
          <slot />
        </div>
        <!-- Full width content for home page -->
        <div
          v-else
          class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 md:space-y-10 space-y-5 py-6"
        >
          <slot />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import Header from './Header.vue';

// Get auth data from Inertia
const page = usePage();
const user = page.props.auth?.user || null;
const currentRoute = page.url;

// Profile dropdown state
const showProfileDropdown = ref(false);

// Toggle profile dropdown
const toggleProfileDropdown = () => {
  showProfileDropdown.value = !showProfileDropdown.value;
};

// Close dropdown when clicking outside
const closeDropdown = event => {
  if (!event.target.closest('.relative')) {
    showProfileDropdown.value = false;
  }
};

// Logout function
const logout = () => {
  router.post(route('logout'));
};

// Check if current page is a quiz page
const isQuizPage = computed(() => {
  return (
    currentRoute.startsWith('/quizzes/') && currentRoute.includes('/start')
  );
});

// Show sidebar for all pages except home and quiz pages
const showSidebar = computed(() => {
  return (
    currentRoute !== '/' &&
    !currentRoute.startsWith('/home') &&
    !currentRoute.startsWith('/quizzes/') &&
    !currentRoute.startsWith('/quiz/')
  );
});

// Add event listeners
onMounted(() => {
  document.addEventListener('click', closeDropdown);
});

onUnmounted(() => {
  document.removeEventListener('click', closeDropdown);
});
</script>
