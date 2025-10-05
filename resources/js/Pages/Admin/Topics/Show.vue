<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Chi tiết chủ đề
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Xem thông tin chi tiết chủ đề: {{ topic.name }}
          </p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.topics.edit', topic.id)"
            class="px-3 py-2 sm:px-4 sm:py-2 bg-blue-600 text-white text-sm sm:text-base rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
              ></path>
            </svg>
            <span class="hidden sm:block">Chỉnh sửa</span>
            <span class="sm:hidden">Sửa</span>
          </Link>
          <Link
            :href="route('admin.topics.index')"
            class="px-3 py-2 sm:px-4 sm:py-2 bg-gray-600 text-white text-sm sm:text-base rounded-lg hover:bg-gray-700 transition-colors flex items-center space-x-2"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 19l-7-7m0 0l7-7m-7 7h18"
              ></path>
            </svg>
            <span class="hidden sm:block">Quay lại</span>
            <span class="sm:hidden">Quay lại</span>
          </Link>
        </div>
      </div>
    </template>

    <div class="max-w-4xl mx-auto space-y-6">
      <!-- Basic Information -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin cơ bản</h3>

        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
          <div>
            <dt class="text-sm font-medium text-gray-500">Tên chủ đề</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ topic.name }}</dd>
          </div>

          <div>
            <dt class="text-sm font-medium text-gray-500">Slug</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ topic.slug }}</dd>
          </div>

          <div class="sm:col-span-2">
            <dt class="text-sm font-medium text-gray-500">Mô tả</dt>
            <dd class="mt-1 text-sm text-gray-900">
              {{ topic.description || 'Không có mô tả' }}
            </dd>
          </div>

          <div class="sm:col-span-2" v-if="topic.feature_image">
            <dt class="text-sm font-medium text-gray-500">Hình ảnh đại diện</dt>
            <dd class="mt-1">
              <img
                :src="topic.feature_image"
                :alt="topic.name"
                class="h-32 w-32 object-cover rounded-lg"
              />
            </dd>
          </div>
        </dl>
      </div>

      <!-- SEO Information -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin SEO</h3>

        <dl class="grid grid-cols-1 gap-6">
          <div>
            <dt class="text-sm font-medium text-gray-500">SEO Title</dt>
            <dd class="mt-1 text-sm text-gray-900">
              {{ topic.seo_title || 'Chưa thiết lập' }}
            </dd>
          </div>

          <div>
            <dt class="text-sm font-medium text-gray-500">SEO Description</dt>
            <dd class="mt-1 text-sm text-gray-900">
              {{ topic.seo_description || 'Chưa thiết lập' }}
            </dd>
          </div>
        </dl>
      </div>

      <!-- Timestamps -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
          Thông tin thời gian
        </h3>

        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
          <div>
            <dt class="text-sm font-medium text-gray-500">Ngày tạo</dt>
            <dd class="mt-1 text-sm text-gray-900">
              {{ formatDate(topic.created_at) }}
            </dd>
          </div>

          <div>
            <dt class="text-sm font-medium text-gray-500">Cập nhật lần cuối</dt>
            <dd class="mt-1 text-sm text-gray-900">
              {{ formatDate(topic.updated_at) }}
            </dd>
          </div>
        </dl>
      </div>

      <!-- Actions -->
      <div class="flex justify-end space-x-3">
        <button
          @click="deleteTopic"
          class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
        >
          Xóa chủ đề
        </button>
        <Link
          :href="route('admin.topics.edit', topic.id)"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
        >
          Chỉnh sửa
        </Link>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  topic: Object,
});

const { confirm, notice, error } = useAlert();

const formatDate = date => {
  return new Date(date).toLocaleDateString('vi-VN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const deleteTopic = async () => {
  const confirmed = await confirm(
    'Xác nhận xóa',
    'Bạn có chắc chắn muốn xóa chủ đề này?',
    'Xóa',
    'Hủy'
  );

  if (confirmed) {
    router.delete(route('admin.topics.destroy', props.topic.id), {
      onSuccess: () => {
        notice('Thành công', 'Chủ đề đã được xóa thành công!');
      },
      onError: () => {
        error('Lỗi', 'Không thể xóa chủ đề. Vui lòng thử lại.');
      },
    });
  }
};
</script>
