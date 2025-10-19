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
              class="block text-sm font-medium text-default-color mb-2"
            >
              Email
            </label>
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
              placeholder="Nhập email của bạn"
            />
            <div v-if="errors.email" class="mt-1 text-sm text-red-600">
              {{ errors.email }}
            </div>
          </div>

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

          <button
            type="submit"
            :disabled="isLoading"
            class="w-full btn-primary-custom"
          >
            {{ isLoading ? 'Đang đăng nhập...' : 'Đăng nhập' }}
          </button>
        </form>

        <!-- General error message -->
        <div
          v-if="errors.general"
          class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4"
        >
          <div class="text-sm text-red-600">{{ errors.general }}</div>
        </div>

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
            @click="loginWithGoogle"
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

          <button
            type="button"
            @click="loginWithZalo"
            class="w-full mt-3 flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
          >
            <img
              src="@/assets/img/icons8-zalo.svg"
              alt="Zalo"
              class="w-6 h-6 mr-2"
            />
            Đăng nhập bằng Zalo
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
  email: '',
  password: '',
});

const isLoading = ref(false);
const showPassword = ref(false);
const errors = ref({
  email: '',
  password: '',
  general: '',
});

const login = async () => {
  isLoading.value = true;

  // Clear previous errors
  errors.value = {
    email: '',
    password: '',
    general: '',
  };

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
      onError: errorData => {
        // Handle validation errors
        if (errorData && typeof errorData === 'object') {
          errors.value.email = errorData.email || '';
          errors.value.password = errorData.password || '';
          errors.value.general = errorData.general || '';
        } else {
          // Handle general login failure
          errors.value.general = 'Email hoặc mật khẩu không đúng.';
        }
      },
      onSuccess: () => {
        // Clear errors on successful login
        errors.value = {
          email: '',
          password: '',
          general: '',
        };
      },
    }
  );
};

const loginWithZalo = () => {
  // Check if user is on mobile device
  const isMobile =
    /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
      navigator.userAgent
    );

  if (isMobile) {
    // For mobile devices, try to open Zalo app first
    const zaloAppUrl =
      'zalo://oauth?app_id=762885569696449699&redirect_uri=' +
      encodeURIComponent(window.location.origin + '/auth/zalo-auth/callback');

    // Create a temporary link element to attempt opening the app
    const link = document.createElement('a');
    link.href = zaloAppUrl;
    link.style.display = 'none';
    document.body.appendChild(link);

    // Try to open the app
    link.click();

    // Set a timeout to fallback to web browser if app doesn't open
    setTimeout(() => {
      document.body.removeChild(link);
      // Fallback to web browser
      window.location.href = route('zalo-auth.redirect');
    }, 1500);

    // Also try direct window.location as backup
    try {
      window.location.href = zaloAppUrl;
    } catch (e) {
      // If direct navigation fails, fallback to web
      window.location.href = route('zalo-auth.redirect');
    }
  } else {
    // Desktop users go directly to web browser
    window.location.href = route('zalo-auth.redirect');
  }
};

const loginWithGoogle = () => {
  window.location.href = route('google-auth.redirect');
};
</script>
