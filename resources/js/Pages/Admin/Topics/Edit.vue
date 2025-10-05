<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Chỉnh sửa chủ đề
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Cập nhật thông tin chủ đề: {{ topic.name }}
          </p>
        </div>
        <div class="flex space-x-2">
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

    <div class="max-w-4xl mx-auto">
      <form @submit.prevent="submit" class="space-y-6">
        <div class="bg-white rounded-lg border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">
            Thông tin cơ bản
          </h3>

          <div class="grid grid-cols-1 gap-6">
            <!-- Tên chủ đề -->
            <div>
              <label
                for="name"
                class="block text-sm font-medium text-gray-700 mb-2"
              >
                Tên chủ đề <span class="text-red-500">*</span>
              </label>
              <input
                id="name"
                v-model="form.name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                :class="{ 'border-red-500': errors.name }"
                placeholder="Nhập tên chủ đề"
              />
              <p v-if="errors.name" class="mt-1 text-sm text-red-600">
                {{ errors.name }}
              </p>
            </div>

            <!-- Slug -->
            <div>
              <label
                for="slug"
                class="block text-sm font-medium text-gray-700 mb-2"
              >
                Slug
              </label>
              <input
                id="slug"
                v-model="form.slug"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                :class="{ 'border-red-500': errors.slug }"
                placeholder="Slug sẽ được tạo tự động từ tên chủ đề"
              />
              <p v-if="errors.slug" class="mt-1 text-sm text-red-600">
                {{ errors.slug }}
              </p>
              <p class="mt-1 text-sm text-gray-500">
                Slug sẽ được sử dụng trong URL. Nếu để trống, sẽ được tạo tự
                động từ tên chủ đề.
              </p>
            </div>

            <!-- Mô tả -->
            <div>
              <label
                for="description"
                class="block text-sm font-medium text-gray-700 mb-2"
              >
                Mô tả
              </label>
              <textarea
                id="description"
                v-model="form.description"
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                :class="{ 'border-red-500': errors.description }"
                placeholder="Nhập mô tả cho chủ đề"
              ></textarea>
              <p v-if="errors.description" class="mt-1 text-sm text-red-600">
                {{ errors.description }}
              </p>
            </div>

            <!-- Hình ảnh đại diện -->
            <div>
              <label
                for="feature_image"
                class="block text-sm font-medium text-gray-700 mb-2"
              >
                Hình ảnh đại diện
              </label>
              <div class="space-y-3">
                <div class="flex items-center space-x-3">
                  <input
                    type="file"
                    accept="image/*"
                    @change="onImageChange"
                    ref="imageInput"
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                  <button
                    type="button"
                    @click="clearImage"
                    v-if="form.feature_image || imagePreview"
                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm whitespace-nowrap min-w-fit"
                  >
                    Xóa ảnh
                  </button>
                </div>

                <!-- Show image preview if exists -->
                <div v-if="imagePreview" class="mt-2">
                  <div class="relative inline-block">
                    <img
                      :src="imagePreview"
                      alt="Image Preview"
                      class="max-w-full h-48 object-contain rounded-lg border border-gray-200"
                    />
                  </div>
                </div>
                <!-- Show existing image if editing -->
                <div
                  v-else-if="
                    form.feature_image &&
                    (isBase64Image(form.feature_image) ||
                      isImagePath(form.feature_image))
                  "
                  class="mt-2"
                >
                  <div class="relative inline-block">
                    <img
                      :src="form.feature_image"
                      alt="Current Image"
                      class="max-w-full h-48 object-contain rounded-lg border border-gray-200"
                    />
                  </div>
                </div>

                <!-- Image requirements -->
                <div class="text-sm text-gray-500">
                  <p
                    v-if="
                      form.feature_image &&
                      (isBase64Image(form.feature_image) ||
                        isImagePath(form.feature_image))
                    "
                    class="text-blue-600 font-medium"
                  >
                    ℹ️ Đã có ảnh hiện tại. Để thay đổi, hãy chọn ảnh mới. Để giữ
                    ảnh hiện tại, không cần chọn ảnh mới.
                  </p>
                  <p>• Định dạng hỗ trợ: JPG, PNG, GIF, WebP, SVG</p>
                  <p>• Kích thước tối đa: 5MB</p>
                  <p>• Tỷ lệ khuyến nghị: 16:9 hoặc 4:3</p>
                </div>
              </div>
              <p v-if="errors.feature_image" class="mt-1 text-sm text-red-600">
                {{ errors.feature_image }}
              </p>
            </div>
          </div>
        </div>

        <!-- SEO Settings -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Cài đặt SEO</h3>

          <div class="grid grid-cols-1 gap-6">
            <!-- SEO Title -->
            <div>
              <label
                for="seo_title"
                class="block text-sm font-medium text-gray-700 mb-2"
              >
                SEO Title
              </label>
              <input
                id="seo_title"
                v-model="form.seo_title"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                :class="{ 'border-red-500': errors.seo_title }"
                placeholder="Nhập tiêu đề SEO"
              />
              <p v-if="errors.seo_title" class="mt-1 text-sm text-red-600">
                {{ errors.seo_title }}
              </p>
            </div>

            <!-- SEO Description -->
            <div>
              <label
                for="seo_description"
                class="block text-sm font-medium text-gray-700 mb-2"
              >
                SEO Description
              </label>
              <textarea
                id="seo_description"
                v-model="form.seo_description"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                :class="{ 'border-red-500': errors.seo_description }"
                placeholder="Nhập mô tả SEO"
              ></textarea>
              <p
                v-if="errors.seo_description"
                class="mt-1 text-sm text-red-600"
              >
                {{ errors.seo_description }}
              </p>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-3">
          <Link
            :href="route('admin.topics.index')"
            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors"
          >
            Hủy
          </Link>
          <button
            type="submit"
            :disabled="processing"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="processing">Đang cập nhật...</span>
            <span v-else>Cập nhật chủ đề</span>
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onBeforeUnmount } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  topic: Object,
});

const form = useForm({
  name: props.topic.name,
  slug: props.topic.slug,
  description: props.topic.description || '',
  feature_image: props.topic.feature_image || '',
  seo_title: props.topic.seo_title || '',
  seo_description: props.topic.seo_description || '',
});

const processing = ref(false);
const imagePreview = ref(null);
const imageInput = ref(null);
const hasNewImage = ref(false);

// Helper functions
const isBase64Image = content => {
  if (!content) return false;
  return content.startsWith('data:image/');
};

const isImagePath = content => {
  if (!content) return false;
  const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg'];
  return imageExtensions.some(ext => content.toLowerCase().includes(ext));
};

// Handle image upload
const onImageChange = event => {
  const file = event.target.files?.[0];

  if (file) {
    // Validate file size (5MB max)
    const maxSize = 5 * 1024 * 1024; // 5MB
    if (file.size > maxSize) {
      alert('Kích thước file quá lớn. Vui lòng chọn file nhỏ hơn 5MB.');
      event.target.value = '';
      return;
    }

    // Validate file type
    const allowedTypes = [
      'image/jpeg',
      'image/jpg',
      'image/png',
      'image/gif',
      'image/webp',
      'image/svg+xml',
    ];
    if (!allowedTypes.includes(file.type)) {
      alert(
        'Định dạng file không được hỗ trợ. Vui lòng chọn file JPG, PNG, GIF, WebP hoặc SVG.'
      );
      event.target.value = '';
      return;
    }

    // Create base64 data
    const reader = new FileReader();
    reader.onload = e => {
      const base64Data = e.target.result;
      imagePreview.value = base64Data;
      form.feature_image = base64Data;
      hasNewImage.value = true;
    };
    reader.onerror = () => {
      alert('Lỗi khi đọc file. Vui lòng thử lại.');
      event.target.value = '';
    };
    reader.readAsDataURL(file);
  }
};

// Clear image
const clearImage = () => {
  form.feature_image = '';
  imagePreview.value = null;
  hasNewImage.value = false;
  if (imageInput.value) {
    imageInput.value.value = '';
  }
};

const submit = () => {
  processing.value = true;

  // Only send feature_image if a new image was selected
  if (!hasNewImage.value) {
    form.feature_image = '';
  }

  form.put(route('admin.topics.update', props.topic.id), {
    onFinish: () => {
      processing.value = false;
    },
  });
};

const errors = computed(() => form.errors);

// Cleanup
onBeforeUnmount(() => {
  if (imagePreview.value) {
    URL.revokeObjectURL(imagePreview.value);
  }
});
</script>
