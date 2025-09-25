<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-100 to-purple-100">
    <Header />

    <main class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-8">
          <h1 class="text-3xl font-bold text-gray-900 mb-2">Đăng ký tài khoản</h1>
          <p class="text-gray-600">Tạo tài khoản để bắt đầu học toán vui vẻ!</p>
        </div>

        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Họ và tên -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
              placeholder="Nhập họ và tên"
            />
            <div v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</div>
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
              placeholder="Nhập email"
            />
            <div v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</div>
          </div>

          <!-- Mật khẩu -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu</label>
            <input
              v-model="form.password"
              type="password"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
              placeholder="Nhập mật khẩu"
            />
            <div v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password }}</div>
          </div>


          <!-- Province -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tỉnh/Thành phố</label>
            <select
              v-model="form.province_id"
              @change="loadWards"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
            >
              <option value="">Chọn tỉnh/thành phố</option>
              <option v-for="province in provinces" :key="province.id" :value="province.id">
                {{ province.short_name }}
              </option>
            </select>
            <div v-if="errors.province_id" class="mt-1 text-sm text-red-600">{{ errors.province_id }}</div>
          </div>

          <!-- Ward -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Phường/Xã</label>
            <select
              v-model="form.ward_id"
              :disabled="!form.province_id || filteredWards.length === 0"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent disabled:bg-gray-100"
            >
              <option value="">Chọn phường/xã</option>
              <option v-for="ward in filteredWards" :key="ward.id" :value="ward.id">
                {{ ward.name }}
              </option>
            </select>
            <div v-if="errors.ward_id" class="mt-1 text-sm text-red-600">{{ errors.ward_id }}</div>
          </div>

          <!-- Error message -->
          <div v-if="errors.error" class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="text-sm text-red-600">{{ errors.error }}</div>
          </div>

          <!-- Success message -->
          <div v-if="successMessage" class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="text-sm text-green-600">{{ successMessage }}</div>
          </div>

          <!-- Buttons -->
          <div class="flex space-x-4 pt-4">
            <Link
              :href="route('dashboard')"
              class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-center"
            >
              Hủy
            </Link>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="flex-1 px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 disabled:opacity-50 transition-colors"
            >
              {{ isSubmitting ? 'Đang xử lý...' : 'Đăng ký' }}
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import { useWards } from '@/composables/useWards'
import Header from '@/Components/Layouts/Header.vue'

const props = defineProps({
  provinces: Array,
  wards: Array,
  errors: Object,
  success: String,
  auth: Object
})


// Form state
const isSubmitting = ref(false)
const successMessage = ref(props.success)

const form = useForm({
  name: '',
  email: '',
  password: '',
  province_id: '',
  ward_id: ''
})

// Use wards composable
const { filteredWards, loadWards: loadWardsFromComposable } = useWards(props.provinces, props.wards)

// Load wards when province is selected
const loadWards = () => {
  form.ward_id = loadWardsFromComposable(form.province_id)
}

// Handle form submission
const handleSubmit = () => {
  isSubmitting.value = true
  successMessage.value = ''

  form.post(route('register'), {
    onFinish: () => {
      isSubmitting.value = false
    },
    onSuccess: () => {
      successMessage.value = 'Đăng ký thành công!'
    }
  })
}
</script>
