<template>
  <div class="min-h-screen bg-gray-50">
    <Header />

    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex" aria-label="Breadcrumb">
          <ol class="flex items-center space-x-4">
            <li>
              <Link
                :href="route('dashboard')"
                class="text-gray-400 hover:text-gray-500"
              >
                <svg
                  class="flex-shrink-0 h-5 w-5"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"
                  />
                </svg>
                <span class="sr-only">Trang chủ</span>
              </Link>
            </li>
            <li>
              <div class="flex items-center">
                <svg
                  class="flex-shrink-0 h-5 w-5 text-gray-300"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
                <span class="ml-4 text-sm font-medium text-gray-500"
                  >Trang cá nhân</span
                >
              </div>
            </li>
            <li>
              <div class="flex items-center">
                <svg
                  class="flex-shrink-0 h-5 w-5 text-gray-300"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
                <span class="ml-4 text-sm font-medium text-gray-900"
                  >Cập nhật</span
                >
              </div>
            </li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex gap-8">
        <!-- Sidebar -->
        <div class="w-64 flex-shrink-0">
          <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">
              Trang cá nhân
            </h3>
            <nav class="space-y-2">
              <Link
                :href="route('profile.show')"
                class="flex items-center px-4 py-3 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg"
              >
                <svg
                  class="w-5 h-5 mr-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  />
                </svg>
                Thông tin cá nhân
              </Link>
              <a
                href="#"
                class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-colors"
              >
                <svg
                  class="w-5 h-5 mr-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
                  />
                </svg>
                Đổi mật khẩu
              </a>
              <a
                href="#"
                class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-colors"
              >
                <svg
                  class="w-5 h-5 mr-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                  />
                </svg>
                Lịch sử thi
              </a>
              <a
                href="#"
                class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-colors"
              >
                <svg
                  class="w-5 h-5 mr-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
                  />
                </svg>
                Lịch sử thanh toán
              </a>
              <div class="border-t border-gray-200 pt-4 mt-4">
                <button
                  @click="handleLogout"
                  class="flex items-center w-full px-4 py-3 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors"
                >
                  <svg
                    class="w-5 h-5 mr-3"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                    />
                  </svg>
                  Đăng xuất
                </button>
              </div>
            </nav>
          </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1">
          <div class="bg-white rounded-xl shadow-lg p-8">
            <!-- Title -->
            <div class="text-center mb-8">
              <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Thông tin cá nhân
              </h1>
              <p class="text-gray-600">Cập nhật thông tin tài khoản của bạn</p>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
              <!-- Avatar Upload -->
              <div class="flex flex-col items-center mb-8">
                <div class="relative">
                  <img
                    :src="
                      avatarPreview ||
                      (user.avatar
                        ? `/storage/${user.avatar}`
                        : '/images/default-avatar.png')
                    "
                    alt="Avatar"
                    class="h-32 w-32 rounded-full object-cover border-4 border-gray-200"
                  />
                  <button
                    type="button"
                    @click="triggerFileInput"
                    class="absolute bottom-0 right-0 bg-blue-600 text-white rounded-full p-2 hover:bg-blue-700 transition-colors"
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
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                      />
                    </svg>
                  </button>
                </div>
                <input
                  ref="fileInput"
                  type="file"
                  @change="handleAvatarChange"
                  accept="image/*"
                  class="hidden"
                />
                <p class="text-sm text-gray-500 mt-2">
                  Nhấn để thay đổi ảnh đại diện
                </p>
              </div>

              <!-- Họ và tên -->
              <div>
                <label
                  for="name"
                  class="block text-sm font-medium text-gray-700 mb-2"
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
                      : 'border-gray-300 focus:ring-blue-500',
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
                  class="block text-sm font-medium text-gray-700 mb-2"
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
                      : 'border-gray-300 focus:ring-blue-500',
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
                  class="block text-sm font-medium text-gray-700 mb-2"
                >
                  Số điện thoại
                </label>
                <input
                  id="phone"
                  v-model="form.phone"
                  type="tel"
                  :class="[
                    'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                    errors.phone
                      ? 'border-red-500 focus:ring-red-500'
                      : 'border-gray-300 focus:ring-blue-500',
                  ]"
                  placeholder="Nhập số điện thoại"
                />
                <div v-if="errors.phone" class="mt-1 text-sm text-red-600">
                  {{ errors.phone }}
                </div>
              </div>

              <!-- Địa chỉ -->
              <div>
                <label
                  for="address"
                  class="block text-sm font-medium text-gray-700 mb-2"
                >
                  Địa chỉ
                </label>
                <input
                  id="address"
                  v-model="form.address"
                  type="text"
                  :class="[
                    'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                    errors.address
                      ? 'border-red-500 focus:ring-red-500'
                      : 'border-gray-300 focus:ring-blue-500',
                  ]"
                  placeholder="Nhập địa chỉ"
                />
                <div v-if="errors.address" class="mt-1 text-sm text-red-600">
                  {{ errors.address }}
                </div>
              </div>

              <!-- Tỉnh/Thành phố -->
              <div>
                <label
                  for="province"
                  class="block text-sm font-medium text-gray-700 mb-2"
                >
                  Tỉnh/Thành phố
                </label>
                <select
                  id="province"
                  v-model="form.province_id"
                  @change="loadWards"
                  :class="[
                    'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                    errors.province_id
                      ? 'border-red-500 focus:ring-red-500'
                      : 'border-gray-300 focus:ring-blue-500',
                  ]"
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
                <div
                  v-if="errors.province_id"
                  class="mt-1 text-sm text-red-600"
                >
                  {{ errors.province_id }}
                </div>
              </div>

              <!-- Phường/Xã -->
              <div>
                <label
                  for="ward"
                  class="block text-sm font-medium text-gray-700 mb-2"
                >
                  Phường/Xã
                </label>
                <select
                  id="ward"
                  v-model="form.ward_id"
                  :disabled="!form.province_id || filteredWards.length === 0"
                  :class="[
                    'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent disabled:bg-gray-100',
                    errors.ward_id
                      ? 'border-red-500 focus:ring-red-500'
                      : 'border-gray-300 focus:ring-blue-500',
                  ]"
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
                  class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 transition-colors"
                >
                  {{ isSubmitting ? 'Đang cập nhật...' : 'Cập nhật thông tin' }}
                </button>
              </div>
            </form>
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
import Header from '@/Components/Layouts/Header.vue';

const props = defineProps({
  user: Object,
  provinces: Array,
  wards: Array,
  errors: Object,
  success: String,
});

// Form state
const isSubmitting = ref(false);
const successMessage = ref(props.success);
const fileInput = ref(null);
const avatarPreview = ref(null);

const form = useForm({
  name: props.user.name || '',
  email: props.user.email || '',
  phone: props.user.phone || '',
  address: props.user.address || '',
  province_id: props.user.province_id || '',
  ward_id: props.user.ward_id || '',
  avatar: null,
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

// Handle avatar change
const handleAvatarChange = event => {
  const file = event.target.files[0];
  if (file) {
    form.avatar = file;

    // Create preview
    const reader = new FileReader();
    reader.onload = e => {
      avatarPreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};

// Trigger file input
const triggerFileInput = () => {
  fileInput.value.click();
};

// Handle form submission
const handleSubmit = () => {
  isSubmitting.value = true;
  successMessage.value = '';

  form.post(route('profile.updateProfile'), {
    onFinish: () => {
      isSubmitting.value = false;
    },
    onSuccess: () => {
      successMessage.value = 'Cập nhật thông tin thành công!';
    },
  });
};

// Handle logout
const handleLogout = () => {
  if (confirm('Bạn có chắc chắn muốn đăng xuất?')) {
    // You can implement logout logic here
    // For now, we'll redirect to login page
    window.location.href = route('login');
  }
};
</script>
