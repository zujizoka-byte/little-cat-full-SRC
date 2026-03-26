<template>
  <MasterLayout>
    <template #sidebar>
      <StoryLesson :course="course" />
    </template>

    <div class="pb-12">
      <div class="overflow-hidden">
        <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">
          {{ course.name }}
        </h1>
        <div
          class="relative h-56 mt-3 bg-gradient-to-br from-blue-50 to-indigo-100"
        >
          <img
            v-if="course.image"
            :src="resolveImageUrl(course.image)"
            :alt="course.name"
            class="w-full h-full object-cover object-center"
          />
        </div>

        <div class="">
          <div
            class="flex flex-col md:flex-row md:items-start md:justify-between gap-4"
          >
            <div class="min-w-0">
              <p class="mt-3 text-gray-700">
                {{ course.description }}
              </p>
            </div>
          </div>

          <div class="mt-8">
            <div
              v-if="!course.lessons || course.lessons.length === 0"
              class="mt-6 text-gray-500"
            >
              Chưa có lesson nào trong khóa học này.
            </div>
          </div>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';

const props = defineProps({
  course: Object,
});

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
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-1 {
  display: -webkit-box;
  -webkit-line-clamp: 1;
  line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
