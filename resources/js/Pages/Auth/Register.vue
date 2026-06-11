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
              :class="[
                'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                errors.name
                  ? 'border-red-500 focus:ring-red-500'
                  : 'border-primary-300 focus:ring-secondary-500',
              ]"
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
            <p class="text-xs text-gray-500 mb-2">
              Hãy nhập đúng email của bạn để xác thực
            </p>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              :class="[
                'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                errors.email
                  ? 'border-red-500 focus:ring-red-500'
                  : 'border-primary-300 focus:ring-secondary-500',
              ]"
              placeholder="Nhập email"
            />
            <div v-if="errors.email" class="mt-1 text-sm text-red-600">
              {{ errors.email }}
            </div>
          </div>

          <!-- Số điện thoại -->
          <div>
            <label
              for="phone"
              class="block text-sm font-medium text-default-color mb-2"
            >
              Số điện thoại
            </label>
            <p class="text-xs text-gray-500 mb-2">
              Dùng số điện thoại này để đăng nhập sau khi đăng ký
            </p>
            <input
              id="phone"
              v-model="form.phone"
              type="tel"
              required
              maxlength="10"
              pattern="^0[0-9]{9}$"
              :class="[
                'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                errors.phone
                  ? 'border-red-500 focus:ring-red-500'
                  : 'border-primary-300 focus:ring-secondary-500',
              ]"
              placeholder="Nhập số điện thoại (10 số, bắt đầu bằng 0)"
            />
            <div v-if="errors.phone" class="mt-1 text-sm text-red-600">
              {{ errors.phone }}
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
            <div class="relative">
              <input
                id="password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                required
                :class="[
                  'w-full px-3 py-2 pr-10 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                  errors.password
                    ? 'border-red-500 focus:ring-red-500'
                    : 'border-primary-300 focus:ring-secondary-500',
                ]"
                placeholder="Nhập mật khẩu"
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
              >
                <svg
                  v-if="!showPassword"
                  class="h-5 w-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                  />
                </svg>
                <svg
                  v-else
                  class="h-5 w-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"
                  />
                </svg>
              </button>
            </div>
            <div v-if="errors.password" class="mt-1 text-sm text-red-600">
              {{ errors.password }}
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

const props = defineProps({
  errors: Object,
  success: String,
  auth: Object,
});

// Form state
const isSubmitting = ref(false);
const successMessage = ref(props.success);
const showPassword = ref(false);

const form = useForm({
  name: '',
  email: '',
  phone: '',
  password: '',
});

// Handle form submission
const handleSubmit = () => {
  isSubmitting.value = true;
  successMessage.value = '';

  form.post(route('register.submit'), {
    onFinish: () => {
      isSubmitting.value = false;
    },
    onSuccess: () => {
      successMessage.value = 'Đăng ký thành công!';
    },
  });
};
</script>
