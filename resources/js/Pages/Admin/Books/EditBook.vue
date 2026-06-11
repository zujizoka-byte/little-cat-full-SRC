<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">
            Chỉnh sửa thông tin sách
          </h1>
          <p class="text-sm text-gray-500 mt-1">{{ book.title }}</p>
        </div>
        <div class="flex items-center gap-2">
          <Link
            :href="route('admin.books.editor', book.id)"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-50 text-blue-700 text-sm font-semibold rounded-lg hover:bg-blue-100 transition-colors"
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
              />
            </svg>
            Vào Editor
          </Link>
          <Link
            :href="route('admin.books.index')"
            class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition-colors"
          >
            ← Quay lại
          </Link>
        </div>
      </div>
    </template>

    <!-- Success flash -->
    <div
      v-if="$page.props.flash?.success"
      class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg flex items-center gap-2"
    >
      <svg
        class="w-4 h-4 flex-shrink-0"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M5 13l4 4L19 7"
        />
      </svg>
      {{ $page.props.flash.success }}
    </div>

    <div class="max-w-2xl mx-auto">
      <form
        @submit.prevent="submit"
        class="bg-white rounded-xl border border-gray-200 p-6 space-y-6"
      >
        <!-- Cover image -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2"
            >Ảnh bìa</label
          >
          <div class="flex items-start gap-4">
            <!-- Preview -->
            <div
              class="w-28 h-36 rounded-lg border-2 border-dashed border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden flex-shrink-0"
            >
              <img
                v-if="coverPreview || book.cover_image_url"
                :src="coverPreview || book.cover_image_url"
                alt="Ảnh bìa"
                class="w-full h-full object-cover"
              />
              <span v-else class="text-3xl">📖</span>
            </div>
            <!-- Upload -->
            <div class="flex-1 space-y-2">
              <label
                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 cursor-pointer transition-colors"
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
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"
                  />
                </svg>
                Chọn ảnh
                <input
                  type="file"
                  accept="image/*"
                  class="hidden"
                  @change="onCoverChange"
                />
              </label>
              <p class="text-xs text-gray-400">JPG, PNG, WebP — tối đa 5MB</p>
              <p v-if="form.errors.cover_image" class="text-xs text-red-500">
                {{ form.errors.cover_image }}
              </p>
            </div>
          </div>
        </div>

        <hr class="border-gray-100" />

        <!-- Title -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">
            Tên sách <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.title"
            type="text"
            placeholder="VD: My ABC Book"
            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="form.errors.title ? 'border-red-400' : 'border-gray-300'"
          />
          <p v-if="form.errors.title" class="mt-1 text-xs text-red-500">
            {{ form.errors.title }}
          </p>
        </div>

        <!-- Status -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2"
            >Trạng thái</label
          >
          <div class="flex gap-4">
            <label class="flex items-center gap-2 cursor-pointer">
              <input
                v-model="form.status"
                type="radio"
                value="draft"
                class="text-blue-600"
              />
              <span class="text-sm text-gray-700">Nháp</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input
                v-model="form.status"
                type="radio"
                value="published"
                class="text-blue-600"
              />
              <span class="text-sm text-gray-700">Xuất bản</span>
            </label>
          </div>
          <p v-if="form.errors.status" class="mt-1 text-xs text-red-500">
            {{ form.errors.status }}
          </p>
        </div>

        <!-- Slug -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5"
            >Slug (URL)</label
          >
          <input
            v-model="form.slug"
            type="text"
            placeholder="my-abc-book"
            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="form.errors.slug ? 'border-red-400' : 'border-gray-300'"
          />
          <p v-if="form.errors.slug" class="mt-1 text-xs text-red-500">
            {{ form.errors.slug }}
          </p>
          <p class="mt-1 text-xs text-gray-400">
            Dùng cho đường dẫn: /books/<strong>{{ form.slug || '...' }}</strong>
          </p>
        </div>

        <!-- Age range -->
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5"
              >Tuổi từ</label
            >
            <input
              v-model.number="form.target_age_min"
              type="number"
              min="1"
              max="18"
              placeholder="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <p
              v-if="form.errors.target_age_min"
              class="mt-1 text-xs text-red-500"
            >
              {{ form.errors.target_age_min }}
            </p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5"
              >Tuổi đến</label
            >
            <input
              v-model.number="form.target_age_max"
              type="number"
              min="1"
              max="18"
              placeholder="8"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <p
              v-if="form.errors.target_age_max"
              class="mt-1 text-xs text-red-500"
            >
              {{ form.errors.target_age_max }}
            </p>
          </div>
        </div>

        <!-- Description -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5"
            >Mô tả</label
          >
          <textarea
            v-model="form.description"
            rows="4"
            placeholder="Mô tả ngắn về cuốn sách..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
          />
          <p v-if="form.errors.description" class="mt-1 text-xs text-red-500">
            {{ form.errors.description }}
          </p>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3 pt-2 border-t border-gray-100">
          <Link
            :href="route('admin.books.index')"
            class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
          >
            Hủy
          </Link>
          <button
            type="submit"
            :disabled="form.processing"
            class="px-6 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 font-semibold"
          >
            {{ form.processing ? 'Đang lưu...' : 'Lưu thay đổi' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  book: { type: Object, required: true },
});

const form = useForm({
  title: props.book.title ?? '',
  slug: props.book.slug ?? '',
  description: props.book.description ?? '',
  target_age_min: props.book.target_age_min ?? null,
  target_age_max: props.book.target_age_max ?? null,
  status: props.book.status ?? 'draft',
  cover_image: null,
});

const coverPreview = ref(null);

function onCoverChange(e) {
  const file = e.target.files[0];
  if (!file) return;
  form.cover_image = file;
  coverPreview.value = URL.createObjectURL(file);
}

function submit() {
  form.post(route('admin.books.update-info', props.book.id), {
    forceFormData: true,
  });
}
</script>
