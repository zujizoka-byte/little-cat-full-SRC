<template>
  <div class="min-h-screen bg-gray-50">
    <Header />

    <Breadcrumb />

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
      <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8">
        <Sidebar />

        <!-- Main Content Area -->
        <div class="flex-1">
          <HomeLearningSummary
            v-if="learningSummary"
            :summary="learningSummary"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import HomeLearningSummary from '@/Components/HomeLearningSummary.vue';
import Header from '@/Components/Layouts/Header.vue';
import Breadcrumb from '@/Components/Profiles/Breadcrumb.vue';
import Sidebar from '@/Components/Profiles/Sidebar.vue';

defineProps({
  learningSummary: Object,
});
</script>
