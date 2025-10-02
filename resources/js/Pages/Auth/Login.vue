<template>
  <div class="min-h-screen bg-gradient-to-br from-primary-50 to-secondary-50 flex items-center justify-center">
    <div class="max-w-md w-full space-y-8">
      <div class="text-center">
        <h1 class="text-4xl font-bold text-secondary-600 font-display mb-2 animate-fade-in">🧮 Math Quiz Fun</h1>
        <h2 class="text-2xl font-semibold text-primary-800">Đăng nhập</h2>
        <p class="text-primary-600 mt-2">Đăng nhập để bắt đầu học toán vui vẻ!</p>
      </div>

      <div class="bg-white rounded-xl shadow-lg p-8 animate-slide-up">
        <form @submit.prevent="login" class="space-y-6">
          <div>
            <label for="email" class="block text-sm font-medium text-primary-700 mb-2">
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
            <label for="password" class="block text-sm font-medium text-primary-700 mb-2">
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
            class="w-full quiz-button-primary py-3 text-lg font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ isLoading ? 'Đang đăng nhập...' : 'Đăng nhập' }}
          </button>
        </form>

        <!-- Demo Account Info -->
        <div class="mt-6 p-4 bg-primary-50 rounded-lg">
          <h3 class="text-sm font-semibold text-primary-800 mb-2">Tài khoản demo:</h3>
          <p class="text-sm text-primary-700">
            <strong>Email:</strong> test@example.com<br>
            <strong>Mật khẩu:</strong> password
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

const form = ref({
  email: 'test@example.com',
  password: 'password'
})

const isLoading = ref(false)

const login = async () => {
  isLoading.value = true

  try {
    router.post(route('login'), {
      email: form.value.email,
      password: form.value.password,
    }, {
      onFinish: () => {
        isLoading.value = false
      }
    })
  } catch (error) {
    console.error('Login error:', error)
    isLoading.value = false
  }
}
</script>
