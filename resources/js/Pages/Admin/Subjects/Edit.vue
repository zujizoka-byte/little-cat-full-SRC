<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Chỉnh sửa môn học</h1>
          <p class="text-gray-600">Cập nhật thông tin môn học</p>
        </div>
        <Link
          :href="route('admin.subjects.index')"
          class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
        >
          Quay lại
        </Link>
      </div>
    </template>

    <div class="max-w-2xl mx-auto">
      <form
        @submit.prevent="submit"
        class="bg-white rounded-lg border border-gray-200 p-6"
      >
        <div class="space-y-6">
          <!-- Name Field -->
          <div>
            <label
              for="name"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Tên môn học <span class="text-red-500">*</span>
            </label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': errors.name }"
              placeholder="Nhập tên môn học"
            />
            <p v-if="errors.name" class="mt-1 text-sm text-red-600">
              {{ errors.name }}
            </p>
          </div>

          <!-- Slug Field -->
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
              placeholder="slug-môn-học (để trống sẽ tự động tạo từ tên)"
            />
            <p v-if="errors.slug" class="mt-1 text-sm text-red-600">
              {{ errors.slug }}
            </p>
            <p class="mt-1 text-sm text-gray-500">
              Slug sẽ được sử dụng trong URL. Nếu để trống, hệ thống sẽ tự động
              tạo từ tên môn học.
            </p>
          </div>

          <!-- Draft Status -->
          <div>
            <label class="flex items-center">
              <input
                v-model="form.is_draft"
                type="checkbox"
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
              <span class="ml-2 text-sm text-gray-700"
                >Lưu dưới dạng bản nháp</span
              >
            </label>
            <p class="mt-1 text-sm text-gray-500">
              Bản nháp sẽ không hiển thị cho người dùng cuối.
            </p>
          </div>
        </div>

        <!-- Submit Buttons -->
        <div
          class="flex justify-end space-x-3 mt-8 pt-6 border-t border-gray-200"
        >
          <Link
            :href="route('admin.subjects.index')"
            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
          >
            Hủy
          </Link>
          <button
            type="submit"
            :disabled="processing"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="processing">Đang cập nhật...</span>
            <span v-else>Cập nhật môn học</span>
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  subject: Object,
});

const form = useForm({
  name: props.subject.name,
  slug: props.subject.slug,
  is_draft: props.subject.is_draft,
});

const submit = () => {
  form.put(route('admin.subjects.update', props.subject.id), {
    onSuccess: () => {
      // Success message will be shown via flash message
    },
  });
};

const processing = computed(() => form.processing);
const errors = computed(() => form.errors);
</script>
