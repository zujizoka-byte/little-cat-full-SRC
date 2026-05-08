<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Chỉnh sửa người dùng
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Cập nhật thông tin người dùng: {{ user.name }}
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
        <!-- User Info Summary -->
        <div class="bg-blue-50 rounded-lg border border-blue-200 p-6">
          <div class="flex items-center space-x-4">
            <div class="flex-shrink-0">
              <img
                v-if="user.avatar"
                class="h-16 w-16 rounded-full object-cover"
                :src="user.avatar"
                :alt="user.name"
              />
              <div
                v-else
                class="h-16 w-16 rounded-full bg-gray-300 flex items-center justify-center"
              >
                <svg
                  class="h-8 w-8 text-gray-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  ></path>
                </svg>
              </div>
            </div>
            <div class="flex-1">
              <h3 class="text-lg font-medium text-gray-900">{{ user.name }}</h3>
              <p class="text-sm text-gray-600">{{ user.email }}</p>
              <div class="flex items-center space-x-4 mt-2">
                <span
                  :class="getUserTypeBadgeClass(user.type)"
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                >
                  {{ getUserTypeLabel(user.type) }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Form Component -->
        <UserForm
          :form="form"
          :errors="errors"
          :is-edit="true"
          :provinces="provinces"
          :wards="wards"
          @update:form="newForm => Object.assign(form, newForm)"
        />

        <!-- Action Buttons -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
          <div class="flex justify-between items-center gap-3">
            <button
              type="button"
              :disabled="deleting"
              class="px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
              @click="confirmDelete"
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
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"
                />
              </svg>
              <span>{{ deleting ? 'Đang xoá...' : 'Xoá người dùng' }}</span>
            </button>
            <div class="flex items-center gap-3">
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
                <span>{{
                  processing ? 'Đang cập nhật...' : 'Cập nhật người dùng'
                }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import UserForm from './Form.vue';

const props = defineProps({
  user: { type: Object, required: true },
  provinces: { type: Array, default: () => [] },
  wards: { type: Array, default: () => [] },
  errors: { type: Object, default: () => ({}) },
});

const form = useForm({
  name: props.user.name,
  email: props.user.email,
  phone: props.user.phone || '',
  password: '',
  type: props.user.type,
  address: props.user.address || '',
  province_id: props.user.province_id || '',
  ward_id: props.user.ward_id || '',
  is_active: props.user.is_active,
  is_manual_verify: !!props.user.is_manual_verify,
});

const processing = ref(false);
const deleting = ref(false);

const submitForm = () => {
  processing.value = true;

  form.put(route('admin.users.update', props.user.id), {
    onFinish: () => {
      processing.value = false;
    },
  });
};

const confirmDelete = () => {
  if (
    !confirm(
      `Bạn có chắc chắn muốn xoá người dùng "${props.user.name}" (${props.user.email})?\n\nThao tác này sẽ xoá mềm tài khoản.`
    )
  ) {
    return;
  }

  deleting.value = true;
  router.delete(route('admin.users.destroy', props.user.id), {
    onFinish: () => {
      deleting.value = false;
    },
  });
};

function getUserTypeLabel(type) {
  const types = {
    1: 'Member',
    2: 'Parent',
    3: 'Admin',
  };
  return types[type] || 'Không xác định';
}

function getUserTypeBadgeClass(type) {
  const classes = {
    1: 'bg-blue-100 text-blue-800',
    2: 'bg-green-100 text-green-800',
    3: 'bg-red-100 text-red-800',
  };
  return classes[type] || 'bg-gray-100 text-gray-800';
}
</script>
