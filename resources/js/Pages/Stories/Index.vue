<template>
  <MasterLayout>
    <div class="pb-12">
      <!-- Courses list (similar layout to Dashboard.vue) -->
      <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
      >
        <div
          v-for="course in filteredCourses"
          :key="course.id"
          class="group cursor-pointer"
          @click="openCourse(course)"
        >
          <div
            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-gray-200 overflow-hidden group-hover:scale-105"
          >
            <div
              class="relative h-48 bg-gradient-to-br from-blue-50 to-indigo-100"
            >
              <div
                class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300"
              ></div>
              <img
                v-if="course.image"
                :src="resolveImageUrl(course.image)"
                :alt="course.name"
                class="w-full h-full object-cover object-center"
              />
            </div>
            <div class="p-4">
              <h3
                class="text-gray-900 text-xl mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200"
              >
                {{ course.name }}
              </h3>

              <p class="text-sm text-gray-600 line-clamp-2">
                {{ course.description }}
              </p>

              <div class="flex items-center justify-between mt-4">
                <span
                  v-if="course.price !== null && course.price !== undefined"
                  class="text-sm font-semibold text-blue-700"
                >
                  {{ formatPrice(course.price) }}
                </span>
                <span v-else class="text-sm font-semibold text-green-700">
                  Miễn phí
                </span>

                <div
                  class="flex items-center text-default-color group-hover:text-blue-700"
                >
                  Xem khóa học
                  <svg
                    class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform duration-200"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                      clip-rule="evenodd"
                    ></path>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="filteredCourses.length === 0" class="text-center py-20">
        <div
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 max-w-md mx-auto"
        >
          <div
            class="w-24 h-24 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6"
          >
            <span class="text-4xl">📚</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">
            Chưa có khóa học nào
          </h3>
          <p class="text-gray-600">Hãy quay lại sau để xem khóa học mới nhé!</p>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';

const props = defineProps({
  auth: Object,
  courses: Array,
});

const filteredCourses = computed(() => props.courses || []);

const openCourse = course => {
  router.visit(route('stories.show', course.slug));
};

const resolveImageUrl = path => {
  if (!path) return '';
  if (path.startsWith('http') || path.startsWith('data:')) return path;
  return `/storage/${path}`;
};

const formatPrice = price => {
  const number = typeof price === 'string' ? Number(price) : price;
  if (!number || Number.isNaN(number)) return '';
  return new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND',
  }).format(number);
};
</script>

<style scoped>
.group:hover .group-hover\:scale-105 {
  transform: scale(1.05);
}

.group:hover .group-hover\:translate-x-1 {
  transform: translateX(0.25rem);
}

.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

button:focus,
a:focus {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

.group:hover {
  transform: translateY(-2px);
}

.shadow-sm {
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

.hover\:shadow-lg:hover {
  box-shadow:
    0 10px 15px -3px rgba(0, 0, 0, 0.1),
    0 4px 6px -2px rgba(0, 0, 0, 0.05);
}
</style>
