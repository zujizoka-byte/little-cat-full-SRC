<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Tạo Story mới
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Ảnh JPG/PNG/GIF sẽ được tự động chuyển sang WebP khi lưu
          </p>
        </div>
        <Link
          :href="route('admin.stories.index')"
          class="px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors"
        >
          Quay lại
        </Link>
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
                @input="syncSlugFromName"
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
                  <option :value="true">Bản nháp</option>
                  <option :value="false">Đã xuất bản</option>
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
            {{ processing ? 'Đang tạo...' : 'Tạo story' }}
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
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  tags: Array,
  categories: Array,
  levelOptions: Array,
});

const processing = ref(false);
const imagePreview = ref(null);
const imageInput = ref(null);
const slugTouched = ref(false);

const form = useForm({
  name: '',
  slug: '',
  description: '',
  image: '',
  level: 'easy',
  is_draft: true,
  order_by: 0,
  price: null,
  seo_tittle: '',
  seo_description: '',
  tag_ids: [],
  category_ids: [],
});

const errors = computed(() => form.errors);

const slugify = value =>
  value
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');

const syncSlugFromName = () => {
  if (slugTouched.value) return;
  form.slug = slugify(form.name);
};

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
  };
  reader.readAsDataURL(file);
};

const clearImage = () => {
  imagePreview.value = null;
  form.image = '';
  if (imageInput.value) imageInput.value.value = '';
};

const submit = () => {
  processing.value = true;
  form.post(route('admin.stories.store'), {
    onFinish: () => {
      processing.value = false;
    },
  });
};
</script>
