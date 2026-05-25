<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Tạo sách mới</h1>
          <p class="text-gray-500 text-sm mt-1">
            Điền thông tin cơ bản, sau đó thêm trang trong editor
          </p>
        </div>
        <Link
          :href="route('admin.books.index')"
          class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition-colors"
        >
          ← Quay lại
        </Link>
      </div>
    </template>

    <div class="max-w-xl mx-auto">
      <form
        @submit.prevent="submit"
        class="bg-white rounded-xl border border-gray-200 p-6 space-y-5"
      >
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

        <!-- Slug -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5"
            >Slug</label
          >
          <input
            v-model="form.slug"
            type="text"
            placeholder="my-abc-book (để trống tự động tạo)"
            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="form.errors.slug ? 'border-red-400' : 'border-gray-300'"
          />
          <p v-if="form.errors.slug" class="mt-1 text-xs text-red-500">
            {{ form.errors.slug }}
          </p>
        </div>

        <!-- Language + Age -->
        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5"
              >Ngôn ngữ</label
            >
            <select
              v-model="form.language"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="en">English</option>
              <option value="vi">Tiếng Việt</option>
            </select>
          </div>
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
          </div>
        </div>

        <!-- Status -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5"
            >Trạng thái</label
          >
          <div class="flex gap-3">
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
        </div>

        <!-- Description -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5"
            >Mô tả (tuỳ chọn)</label
          >
          <textarea
            v-model="form.description"
            rows="3"
            placeholder="Mô tả ngắn về cuốn sách..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
          />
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
            class="px-5 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 font-semibold"
          >
            {{ form.processing ? 'Đang tạo...' : 'Tạo sách & vào editor →' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const form = useForm({
  title: '',
  slug: '',
  description: '',
  language: 'en',
  target_age_min: null,
  target_age_max: null,
  status: 'draft',
});

function submit() {
  form.post(route('admin.books.store'));
}
</script>
