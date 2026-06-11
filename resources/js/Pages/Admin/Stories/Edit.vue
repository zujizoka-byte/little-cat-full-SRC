<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Chỉnh sửa Story
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            {{ course.name }}
          </p>
        </div>
        <div class="flex flex-wrap gap-2">
          <Link
            :href="route('admin.stories.lessons', course.id)"
            class="px-3 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition-colors"
          >
            Quản lý bài học
          </Link>
          <a
            :href="route('stories.show', { course: course.slug })"
            target="_blank"
            rel="noopener"
            class="px-3 py-2 border border-gray-300 text-gray-700 text-sm rounded-lg hover:bg-gray-50 transition-colors"
          >
            Xem trước
          </a>
          <Link
            :href="route('admin.stories.index')"
            class="px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors"
          >
            Quay lại
          </Link>
        </div>
      </div>
    </template>

    <div class="max-w-4xl mx-auto">
      <form class="space-y-6" @submit.prevent="submit">
        <div class="bg-white rounded-lg border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">
            Thông tin cơ bản
          </h3>

          <div class="grid grid-cols-1 gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Tên story <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                :class="{ 'border-red-500': errors.name }"
              />
              <p v-if="errors.name" class="mt-1 text-sm text-red-600">
                {{ errors.name }}
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Slug <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.slug"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono text-sm"
                :class="{ 'border-red-500': errors.slug }"
              />
              <p v-if="errors.slug" class="mt-1 text-sm text-red-600">
                {{ errors.slug }}
              </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Level (type)
                </label>
                <select
                  v-model="form.level"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option
                    v-for="opt in levelOptions"
                    :key="opt.value"
                    :value="opt.value"
                  >
                    {{ opt.label }}
                  </option>
                </select>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Trạng thái
                </label>
                <select
                  v-model="form.is_draft"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option :value="false">Đã xuất bản</option>
                  <option :value="true">Bản nháp</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Thứ tự hiển thị
                </label>
                <input
                  v-model.number="form.order_by"
                  type="number"
                  min="0"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Giá (VNĐ)
                </label>
                <input
                  v-model="form.price"
                  type="number"
                  min="0"
                  step="1000"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Để trống nếu miễn phí"
                />
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Mô tả
              </label>
              <textarea
                v-model="form.description"
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Ảnh đại diện
              </label>
              <div class="space-y-3">
                <div class="flex items-center gap-3">
                  <input
                    ref="imageInput"
                    type="file"
                    accept="image/*"
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    @change="onImageChange"
                  />
                  <button
                    v-if="imagePreview"
                    type="button"
                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-sm"
                    @click="clearImage"
                  >
                    Xóa ảnh
                  </button>
                </div>
                <p class="text-sm text-gray-500">
                  JPG, PNG, GIF → WebP · SVG giữ nguyên · WebP không convert lại
                </p>
                <div
                  v-if="showConvertToWebpButton"
                  class="flex flex-wrap items-center gap-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2"
                >
                  <p class="text-sm text-amber-900 min-w-0 flex-1">
                    Ảnh hiện tại chưa phải WebP.
                    <span
                      class="block text-xs text-amber-700 mt-0.5 font-mono truncate"
                    >
                      {{ originalImage }}
                    </span>
                  </p>
                  <button
                    type="button"
                    class="px-3 py-1.5 bg-amber-600 text-white text-sm rounded-lg hover:bg-amber-700 disabled:opacity-50 whitespace-nowrap"
                    :disabled="convertingImage"
                    @click="convertImageToWebp"
                  >
                    {{
                      convertingImage ? 'Đang convert...' : 'Convert to WebP'
                    }}
                  </button>
                </div>
                <p
                  v-if="convertImageMessage"
                  class="text-sm"
                  :class="convertImageError ? 'text-red-600' : 'text-green-700'"
                >
                  {{ convertImageMessage }}
                </p>
                <div v-if="imagePreview" class="mt-2">
                  <img
                    :src="imagePreview"
                    alt="Preview"
                    class="max-h-48 rounded-lg border border-gray-200 object-contain"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Phân loại</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Tags
              </label>
              <div
                class="max-h-48 overflow-y-auto rounded-lg border border-gray-200 p-3 space-y-2"
              >
                <label
                  v-for="tag in tags"
                  :key="tag.id"
                  class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"
                >
                  <input
                    v-model="form.tag_ids"
                    type="checkbox"
                    :value="tag.id"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                  />
                  {{ tag.name }}
                </label>
                <p v-if="!tags.length" class="text-sm text-gray-400">
                  Chưa có tag.
                </p>
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Categories
              </label>
              <div
                class="max-h-48 overflow-y-auto rounded-lg border border-gray-200 p-3 space-y-2"
              >
                <label
                  v-for="category in categories"
                  :key="category.id"
                  class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"
                >
                  <input
                    v-model="form.category_ids"
                    type="checkbox"
                    :value="category.id"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                  />
                  {{ category.name }}
                </label>
                <p v-if="!categories.length" class="text-sm text-gray-400">
                  Chưa có category.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">SEO</h3>
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                SEO Title
              </label>
              <input
                v-model="form.seo_tittle"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                SEO Description
              </label>
              <textarea
                v-model="form.seo_description"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
            </div>
          </div>
        </div>

        <div class="flex justify-end gap-3">
          <Link
            :href="route('admin.stories.index')"
            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors"
          >
            Hủy
          </Link>
          <button
            type="submit"
            :disabled="processing"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 transition-colors"
          >
            {{ processing ? 'Đang lưu...' : 'Lưu thay đổi' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import axios from 'axios';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  course: Object,
  tags: Array,
  categories: Array,
  levelOptions: Array,
});

const processing = ref(false);
const imagePreview = ref(props.course.image_url || null);
const imageInput = ref(null);
const hasNewImage = ref(false);
const originalImage = ref(props.course.image || '');
const imageCanConvertToWebp = ref(
  Boolean(props.course.image_can_convert_to_webp)
);
const convertingImage = ref(false);
const convertImageMessage = ref('');
const convertImageError = ref(false);
const imageCacheBust = ref(Date.now());

const form = useForm({
  name: props.course.name,
  slug: props.course.slug,
  description: props.course.description || '',
  image: originalImage.value,
  level: props.course.level,
  is_draft: props.course.is_draft,
  order_by: props.course.order_by ?? 0,
  price: props.course.price,
  seo_tittle: props.course.seo_tittle || '',
  seo_description: props.course.seo_description || '',
  tag_ids: [...(props.course.tag_ids || [])],
  category_ids: [...(props.course.category_ids || [])],
});

const errors = computed(() => form.errors);

const showConvertToWebpButton = computed(
  () => imageCanConvertToWebp.value && !hasNewImage.value && originalImage.value
);

const onImageChange = event => {
  const file = event.target.files?.[0];
  if (!file) return;

  const maxSize = 5 * 1024 * 1024;
  if (file.size > maxSize) {
    alert('Kích thước file tối đa 5MB.');
    event.target.value = '';
    return;
  }

  const reader = new FileReader();
  reader.onload = e => {
    imagePreview.value = e.target.result;
    form.image = e.target.result;
    hasNewImage.value = true;
  };
  reader.readAsDataURL(file);
};

const clearImage = () => {
  imagePreview.value = null;
  form.image = '';
  hasNewImage.value = true;
  if (imageInput.value) imageInput.value.value = '';
};

const convertImageToWebp = async () => {
  convertingImage.value = true;
  convertImageMessage.value = '';
  convertImageError.value = false;

  try {
    const { data } = await axios.post(
      route('admin.stories.convert-image-webp', props.course.id)
    );

    originalImage.value = data.course.image;
    form.image = data.course.image;
    imageCanConvertToWebp.value = Boolean(
      data.course.image_can_convert_to_webp
    );
    imageCacheBust.value = Date.now();

    if (data.course.image_url) {
      const separator = data.course.image_url.includes('?') ? '&' : '?';
      imagePreview.value = `${data.course.image_url}${separator}t=${imageCacheBust.value}`;
    }

    convertImageMessage.value = data.message;
  } catch (err) {
    convertImageError.value = true;
    convertImageMessage.value =
      err.response?.data?.message ||
      err.message ||
      'Không thể convert ảnh sang WebP.';
  } finally {
    convertingImage.value = false;
  }
};

const submit = () => {
  processing.value = true;

  if (!hasNewImage.value) {
    form.image = originalImage.value;
  }

  form.put(route('admin.stories.update', props.course.id), {
    onFinish: () => {
      processing.value = false;
    },
  });
};
</script>
