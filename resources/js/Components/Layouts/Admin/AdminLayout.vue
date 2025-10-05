<template>
  <div class="admin-layout min-h-screen bg-gray-50">
    <!-- Admin Header -->
    <AdminHeader />

    <div class="flex pt-16">
      <!-- Admin Sidebar -->
      <AdminSidebar />

      <!-- Main Content Area -->
      <main class="flex-1 p-2 sm:p-4 lg:p-6 mt-6 lg:ml-72">
        <div class="max-w-7xl mx-auto">
          <!-- Page Header -->
          <div class="mb-4" v-if="$slots.header">
            <slot name="header" />
          </div>

          <!-- Page Content -->
          <div
            class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 sm:p-5 lg:p-6"
          >
            <slot />
          </div>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import AdminHeader from './AdminHeader.vue';
import AdminSidebar from './AdminSidebar.vue';

// Mobile sidebar toggle
const toggleMobileSidebar = () => {
  window.dispatchEvent(new CustomEvent('toggle-admin-sidebar'));
};
</script>

<style scoped>
.admin-layout {
  font-family:
    'Inter',
    system-ui,
    -apple-system,
    sans-serif;
}

/* Responsive behavior for sidebar and main content */
@media (max-width: 1024px) {
  .admin-layout .flex {
    position: relative;
  }

  .admin-layout main {
    margin-left: 0 !important;
  }
}

@media (max-width: 768px) {
  .admin-layout {
    overflow-x: hidden;
  }
}
</style>
