<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Tạo category mới</h1>
          <p class="text-gray-600">Thêm danh mục cho khóa học Stories</p>
        </div>
        <Link
          :href="route('admin.categories.index')"
          class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
        >
          Quay lại
        </Link>
      </div>
    </template>

    <div class="max-w-2xl mx-auto">
      <form
        class="bg-white rounded-lg border border-gray-200 p-6 space-y-6"
        @submit.prevent="submit"
      >
        <div>
          <label
            for="name"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Tên category <span class="text-red-500">*</span>
          </label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': form.errors.name }"
            placeholder="VD: Little fox"
          />
          <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
            {{ form.errors.name }}
          </p>
        </div>

        <div>
          <label for="slug" class="block text-sm font-medium text-gray-700 mb-2"
            >Slug</label
          >
          <input
            id="slug"
            v-model="form.slug"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': form.errors.slug }"
            placeholder="little-fox (để trống sẽ tự tạo)"
          />
          <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">
            {{ form.errors.slug }}
          </p>
        </div>

        <div>
          <label
            for="type"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Loại <span class="text-red-500">*</span>
          </label>
          <select
            id="type"
            v-model="form.type"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
          >
            <option v-for="type in typeOptions" :key="type" :value="type">
              {{ type }}
            </option>
          </select>
          <p v-if="form.errors.type" class="mt-1 text-sm text-red-600">
            {{ form.errors.type }}
          </p>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
          <Link
            :href="route('admin.categories.index')"
            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
          >
            Hủy
          </Link>
          <button
            type="submit"
            :disabled="form.processing"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Đang tạo...' : 'Tạo category' }}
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

defineProps({
  typeOptions: { type: Array, default: () => ['story'] },
});

const form = useForm({ name: '', slug: '', type: 'story' });

const submit = () => {
  form.post(route('admin.categories.store'));
};
</script>
