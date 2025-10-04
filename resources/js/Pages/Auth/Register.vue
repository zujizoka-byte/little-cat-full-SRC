<template>
  <div
    class="min-h-screen bg-gradient-to-br from-primary-50 to-secondary-50 flex items-center justify-center"
  >
    <div class="max-w-md w-full space-y-8">
      <!-- Logo -->
      <div class="flex justify-center">
        <Link :href="route('dashboard')">
          <img src="@/assets/img/logo.png" alt="Logo" class="h-10 w-auto" />
        </Link>
      </div>

      <!-- Title -->
      <div class="text-center">
        <h2 class="text-xl text-default-color">Đăng ký tài khoản</h2>
      </div>

      <div class="bg-white border rounded-xl shadow-lg p-8 animate-slide-up">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Họ và tên -->
          <div>
            <label
              for="name"
              class="block text-sm font-medium text-default-color mb-2"
            >
              Họ và tên
            </label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="w-full px-3 py-2 border border-primary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:border-transparent"
              placeholder="Nhập họ và tên"
            />
            <div v-if="errors.name" class="mt-1 text-sm text-red-600">
              {{ errors.name }}
            </div>
          </div>

          <!-- Email -->
          <div>
            <label
              for="email"
              class="block text-sm font-medium text-default-color mb-2"
            >
              Email
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="w-full px-3 py-2 border border-primary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:border-transparent"
              placeholder="Nhập email"
            />
            <div v-if="errors.email" class="mt-1 text-sm text-red-600">
              {{ errors.email }}
            </div>
          </div>

          <!-- Mật khẩu -->
          <div>
            <label
              for="password"
              class="block text-sm font-medium text-default-color mb-2"
            >
              Mật khẩu
            </label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              required
              class="w-full px-3 py-2 border border-primary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:border-transparent"
              placeholder="Nhập mật khẩu"
            />
            <div v-if="errors.password" class="mt-1 text-sm text-red-600">
              {{ errors.password }}
            </div>
          </div>

          <!-- Province -->
          <div>
            <label
              for="province"
              class="block text-sm font-medium text-default-color mb-2"
            >
              Tỉnh/Thành phố
            </label>
            <select
              id="province"
              v-model="form.province_id"
              @change="loadWards"
              required
              class="w-full px-3 py-2 border border-primary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:border-transparent"
            >
              <option value="">Chọn tỉnh/thành phố</option>
              <option
                v-for="province in provinces"
                :key="province.id"
                :value="province.id"
              >
                {{ province.short_name }}
              </option>
            </select>
            <div v-if="errors.province_id" class="mt-1 text-sm text-red-600">
              {{ errors.province_id }}
            </div>
          </div>

          <!-- Ward -->
          <div>
            <label
              for="ward"
              class="block text-sm font-medium text-default-color mb-2"
            >
              Phường/Xã
            </label>
            <select
              id="ward"
              v-model="form.ward_id"
              :disabled="!form.province_id || filteredWards.length === 0"
              required
              class="w-full px-3 py-2 border border-primary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:border-transparent disabled:bg-gray-100"
            >
              <option value="">Chọn phường/xã</option>
              <option
                v-for="ward in filteredWards"
                :key="ward.id"
                :value="ward.id"
              >
                {{ ward.name }}
              </option>
            </select>
            <div v-if="errors.ward_id" class="mt-1 text-sm text-red-600">
              {{ errors.ward_id }}
            </div>
          </div>

          <!-- Error message -->
          <div
            v-if="errors.error"
            class="bg-red-50 border border-red-200 rounded-lg p-4"
          >
            <div class="text-sm text-red-600">{{ errors.error }}</div>
          </div>

          <!-- Success message -->
          <div
            v-if="successMessage"
            class="bg-green-50 border border-green-200 rounded-lg p-4"
          >
            <div class="text-sm text-green-600">{{ successMessage }}</div>
          </div>

          <button
            type="submit"
            :disabled="isSubmitting"
            class="w-full btn-primary-custom"
          >
            {{ isSubmitting ? 'Đang đăng ký...' : 'Đăng ký' }}
          </button>
        </form>

        <div class="mt-6 text-center">
          <div class="flex justify-between items-center">
            <a
              href="#"
              class="text-sm text-default-color hover:text-primary-500"
            >
              Quên mật khẩu?
            </a>
            <div>
              <span class="text-sm text-gray-600">Đã có tài khoản? </span>
              <Link
                :href="route('login')"
                class="text-sm text-default-color hover:text-primary-500 font-medium"
              >
                Đăng nhập ngay
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { useWards } from '@/composables/useWards';

const props = defineProps({
  provinces: Array,
  wards: Array,
  errors: Object,
  success: String,
  auth: Object,
});

// Form state
const isSubmitting = ref(false);
const successMessage = ref(props.success);

const form = useForm({
  name: '',
  email: '',
  password: '',
  province_id: '',
  ward_id: '',
});

// Use wards composable
const { filteredWards, loadWards: loadWardsFromComposable } = useWards(
  props.provinces,
  props.wards
);

// Load wards when province is selected
const loadWards = () => {
  form.ward_id = loadWardsFromComposable(form.province_id);
};

// Handle form submission
const handleSubmit = () => {
  isSubmitting.value = true;
  successMessage.value = '';

  form.post(route('register'), {
    onFinish: () => {
      isSubmitting.value = false;
    },
    onSuccess: () => {
      successMessage.value = 'Đăng ký thành công!';
    },
  });
};
</script>
