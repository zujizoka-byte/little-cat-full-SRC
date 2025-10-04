<template>
  <div class="min-h-screen bg-gray-50">
    <Header />

    <Breadcrumb />

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
      <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8">
        <Sidebar />
        <!-- Main Content Area -->
        <div class="flex-1">
          <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 lg:p-8">
            <form @submit.prevent="handleSubmit" class="space-y-6">
              <!-- Form Layout -->
              <div class="max-w-md mx-auto space-y-6">
                <!-- Mật khẩu hiện tại -->
                <div>
                  <label
                    for="current_password"
                    class="block text-sm font-medium text-gray-700 mb-2"
                  >
                    Mật khẩu hiện tại <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <input
                      id="current_password"
                      v-model="form.current_password"
                      :type="showCurrentPassword ? 'text' : 'password'"
                      required
                      :class="[
                        'w-full px-3 py-2 pr-10 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                        errors.current_password
                          ? 'border-red-500 focus:ring-red-500'
                          : 'border-gray-300 focus:ring-blue-500',
                      ]"
                      placeholder="Nhập mật khẩu hiện tại"
                    />
                    <button
                      type="button"
                      @click="toggleCurrentPassword"
                      class="absolute inset-y-0 right-0 pr-3 flex items-center"
                    >
                      <svg
                        v-if="!showCurrentPassword"
                        class="h-5 w-5 text-gray-400 hover:text-gray-600"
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
                        class="h-5 w-5 text-gray-400 hover:text-gray-600"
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
                  <div
                    v-if="errors.current_password"
                    class="mt-1 text-sm text-red-600"
                  >
                    {{ errors.current_password }}
                  </div>
                </div>

                <!-- Mật khẩu mới -->
                <div>
                  <label
                    for="password"
                    class="block text-sm font-medium text-gray-700 mb-2"
                  >
                    Mật khẩu mới <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <input
                      id="password"
                      v-model="form.password"
                      :type="showNewPassword ? 'text' : 'password'"
                      required
                      :class="[
                        'w-full px-3 py-2 pr-10 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                        errors.password
                          ? 'border-red-500 focus:ring-red-500'
                          : 'border-gray-300 focus:ring-blue-500',
                      ]"
                      placeholder="Nhập mật khẩu mới"
                    />
                    <button
                      type="button"
                      @click="toggleNewPassword"
                      class="absolute inset-y-0 right-0 pr-3 flex items-center"
                    >
                      <svg
                        v-if="!showNewPassword"
                        class="h-5 w-5 text-gray-400 hover:text-gray-600"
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
                        class="h-5 w-5 text-gray-400 hover:text-gray-600"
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

                <!-- Xác nhận mật khẩu mới -->
                <div>
                  <label
                    for="password_confirmation"
                    class="block text-sm font-medium text-gray-700 mb-2"
                  >
                    Xác nhận mật khẩu mới <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <input
                      id="password_confirmation"
                      v-model="form.password_confirmation"
                      :type="showConfirmPassword ? 'text' : 'password'"
                      required
                      :class="[
                        'w-full px-3 py-2 pr-10 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                        errors.password_confirmation
                          ? 'border-red-500 focus:ring-red-500'
                          : 'border-gray-300 focus:ring-blue-500',
                      ]"
                      placeholder="Nhập lại mật khẩu mới"
                    />
                    <button
                      type="button"
                      @click="toggleConfirmPassword"
                      class="absolute inset-y-0 right-0 pr-3 flex items-center"
                    >
                      <svg
                        v-if="!showConfirmPassword"
                        class="h-5 w-5 text-gray-400 hover:text-gray-600"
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
                        class="h-5 w-5 text-gray-400 hover:text-gray-600"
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
                  <div
                    v-if="errors.password_confirmation"
                    class="mt-1 text-sm text-red-600"
                  >
                    {{ errors.password_confirmation }}
                  </div>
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

              <!-- Submit Button -->
              <div class="pt-4 flex justify-center">
                <button
                  type="submit"
                  :disabled="isSubmitting"
                  class="max-w-48 mx-auto px-6 py-2 btn-primary-custom text-white rounded-lg font-medium"
                >
                  {{ isSubmitting ? 'Đang cập nhật...' : 'Đổi mật khẩu' }}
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
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import Header from '@/Components/Layouts/Header.vue';
import Breadcrumb from '@/Components/Profiles/Breadcrumb.vue';
import Sidebar from '@/Components/Profiles/Sidebar.vue';

const props = defineProps({
  errors: Object,
  success: String,
});

// Form state
const isSubmitting = ref(false);
const successMessage = ref(props.success);

// Password visibility states
const showCurrentPassword = ref(false);
const showNewPassword = ref(false);
const showConfirmPassword = ref(false);

const form = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
});

// Toggle password visibility functions
const toggleCurrentPassword = () => {
  showCurrentPassword.value = !showCurrentPassword.value;
};

const toggleNewPassword = () => {
  showNewPassword.value = !showNewPassword.value;
};

const toggleConfirmPassword = () => {
  showConfirmPassword.value = !showConfirmPassword.value;
};

// Handle form submission
const handleSubmit = () => {
  isSubmitting.value = true;
  successMessage.value = '';

  form.post(route('password.setting.update'), {
    onFinish: () => {
      isSubmitting.value = false;
    },
    onSuccess: () => {
      successMessage.value = 'Đổi mật khẩu thành công!';
      // Clear form after successful submission
      form.reset();
    },
  });
};
</script>
