<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Tạo người dùng mới
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Thêm người dùng mới vào hệ thống
          </p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.users.index')"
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

    <form @submit.prevent="submitForm">
      <div class="space-y-6">
        <!-- Form Component -->
        <UserForm
          :form="form"
          :errors="errors"
          :is-edit="false"
          :provinces="provinces"
          :wards="wards"
          @update:form="newForm => Object.assign(form, newForm)"
        />

        <!-- Action Buttons -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
          <div class="flex justify-end space-x-3">
            <Link
              :href="route('admin.users.index')"
              class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
            >
              Hủy
            </Link>
            <button
              type="submit"
              :disabled="processing"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center space-x-2"
            >
              <svg
                v-if="processing"
                class="animate-spin h-4 w-4"
                fill="none"
                viewBox="0 0 24 24"
              >
                <circle
                  class="opacity-25"
                  cx="12"
                  cy="12"
                  r="10"
                  stroke="currentColor"
                  stroke-width="4"
                ></circle>
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                ></path>
              </svg>
              <span>{{ processing ? 'Đang tạo...' : 'Tạo người dùng' }}</span>
            </button>
          </div>
        </div>
      </div>
    </form>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import UserForm from './Form.vue';

defineProps({
  provinces: { type: Array, default: () => [] },
  wards: { type: Array, default: () => [] },
  errors: { type: Object, default: () => ({}) },
});

const form = useForm({
  name: '',
  email: '',
  phone: '',
  password: '',
  password_confirmation: '',
  type: '',
  address: '',
  province_id: '',
  ward_id: '',
});

const processing = ref(false);

const submitForm = () => {
  processing.value = true;

  form.post(route('admin.users.store'), {
    onFinish: () => {
      processing.value = false;
    },
  });
};
</script>
