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
        <h2 class="text-xl text-default-color">Đăng nhập hệ thống</h2>
      </div>

      <div class="bg-white border rounded-xl shadow-lg p-8 animate-slide-up">
        <form @submit.prevent="login" class="space-y-6">
          <div>
            <label
              for="email"
              class="block text-sm font-medium text-default-colormb-2"
            >
              Email
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="w-full px-3 py-2 border border-primary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:border-transparent"
              placeholder="Nhập email của bạn"
            />
          </div>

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
          </div>

          <button
            type="submit"
            :disabled="isLoading"
            class="w-full btn-primary-custom"
          >
            {{ isLoading ? 'Đang đăng nhập...' : 'Đăng nhập' }}
          </button>
        </form>

        <div class="mt-4">
          <div class="relative">
            <div class="absolute inset-0 flex items-center">
              <div class="w-full border-t border-gray-300" />
            </div>
            <div class="relative flex justify-center text-sm">
              <span class="px-2 bg-white text-gray-500">Hoặc</span>
            </div>
          </div>

          <button
            type="button"
            class="w-full mt-4 flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
          >
            <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24">
              <path
                fill="#4285F4"
                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
              />
              <path
                fill="#34A853"
                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
              />
              <path
                fill="#FBBC05"
                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.84.81-.62z"
              />
              <path
                fill="#EA4335"
                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
              />
            </svg>
            Đăng nhập bằng Google
          </button>
        </div>

        <div class="mt-6 text-center">
          <div class="flex justify-between items-center">
            <a
              href="#"
              class="text-sm text-default-color hover:text-primary-500"
            >
              Quên mật khẩu?
            </a>
            <div>
              <span class="text-sm text-gray-600">Chưa có tài khoản? </span>
              <Link
                :href="route('register')"
                class="text-sm text-default-color hover:text-primary-500 font-medium"
              >
                Đăng ký ngay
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
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const form = ref({
  email: 'test@example.com',
  password: 'password',
});

const isLoading = ref(false);

const login = async () => {
  isLoading.value = true;

  try {
    router.post(
      route('login'),
      {
        email: form.value.email,
        password: form.value.password,
      },
      {
        onFinish: () => {
          isLoading.value = false;
        },
      }
    );
  } catch (error) {
    console.error('Login error:', error);
    isLoading.value = false;
  }
};
</script>
