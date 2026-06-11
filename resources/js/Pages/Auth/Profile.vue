<template>
  <div class="min-h-screen bg-gray-50 pb-20 md:pb-0">
    <Header />

    <Breadcrumb />

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
      <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8">
        <Sidebar />
        <!-- Main Content Area -->
        <div class="flex-1">
          <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 lg:p-8">
            <!-- Mobile: avatar (ẩn desktop — tránh khoảng trống phía trên form) -->
            <div class="text-center mb-6 sm:hidden">
              <div class="flex flex-col items-center">
                <div class="relative">
                  <img
                    :src="avatarSrc"
                    alt="Avatar"
                    class="h-28 w-28 object-contain rounded-full border-2 border-gray-100 p-2"
                  />
                  <button
                    type="button"
                    @click="triggerFileInput"
                    class="absolute bottom-0 right-0 bg-blue-600 text-white rounded-full p-1.5 hover:bg-blue-700 transition-colors"
                  >
                    <svg
                      class="w-3 h-3"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4m0 0v4m0-4h4m-4 0H8"
                      />
                    </svg>
                  </button>
                </div>
                <input
                  ref="fileInputMobile"
                  type="file"
                  @change="handleAvatarChange"
                  accept="image/*"
                  class="hidden"
                />
              </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-8">
              <div
                v-if="successMessage"
                class="bg-green-50 border border-green-200 rounded-lg p-4"
              >
                <div class="text-sm text-green-600">{{ successMessage }}</div>
              </div>

              <div
                v-if="errors.error"
                class="bg-red-50 border border-red-200 rounded-lg p-4"
              >
                <div class="text-sm text-red-600">{{ errors.error }}</div>
              </div>

              <!-- ── Thông tin phụ huynh ── -->
              <section class="pt-0">
                <h3
                  class="text-base sm:text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-5 mt-0"
                >
                  Thông tin phụ huynh
                </h3>
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">
                  <!-- Left Column -->
                  <div class="lg:col-span-2 space-y-4 sm:space-y-6">
                    <!-- Họ và tên -->
                    <div>
                      <label
                        for="name"
                        class="block text-sm font-medium text-gray-700 mb-2"
                      >
                        Họ và tên <span class="text-red-500">*</span>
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
                        disabled
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed"
                      />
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
                        maxlength="10"
                        pattern="^0[0-9]{9}$"
                        :class="[
                          'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
                          errors.phone
                            ? 'border-red-500 focus:ring-red-500'
                            : 'border-gray-300 focus:ring-blue-500',
                        ]"
                        placeholder="Nhập số điện thoại (10 số, bắt đầu bằng 0)"
                      />
                      <div
                        v-if="errors.phone"
                        class="mt-1 text-sm text-red-600"
                      >
                        {{ errors.phone }}
                      </div>
                    </div>
                  </div>

                  <!-- Center Column - Avatar (Desktop only) -->
                  <div
                    class="hidden lg:flex lg:col-span-1 flex-col items-center justify-center"
                  >
                    <div class="relative">
                      <img
                        :src="avatarSrc"
                        alt="Avatar"
                        class="h-28 w-28 object-contain rounded-full border-2 border-gray-100 p-2"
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
                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                          />
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8v4m0 0v4m0-4h4m-4 0H8"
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
                  </div>

                  <!-- Right Column -->
                  <div class="lg:col-span-2 space-y-4 sm:space-y-6">
                    <!-- Địa chỉ -->
                    <div>
                      <label
                        for="address"
                        class="block text-sm font-medium text-gray-700 mb-2"
                      >
                        Địa chỉ <span class="text-red-500">*</span>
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
                      <div
                        v-if="errors.address"
                        class="mt-1 text-sm text-red-600"
                      >
                        {{ errors.address }}
                      </div>
                    </div>

                    <!-- Tỉnh/Thành phố -->
                    <div>
                      <label
                        for="province"
                        class="block text-sm font-medium text-gray-700 mb-2"
                      >
                        Tỉnh/Thành phố <span class="text-red-500">*</span>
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
                        Phường/Xã <span class="text-red-500">*</span>
                      </label>
                      <select
                        id="ward"
                        v-model="form.ward_id"
                        :disabled="
                          !form.province_id || filteredWards.length === 0
                        "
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
                      <div
                        v-if="errors.ward_id"
                        class="mt-1 text-sm text-red-600"
                      >
                        {{ errors.ward_id }}
                      </div>
                    </div>
                  </div>
                </div>
              </section>

              <!-- ── Thông tin của con ── -->
              <section>
                <h3
                  class="text-base sm:text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-5"
                >
                  Thông tin của con
                </h3>
                <div
                  class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 max-w-3xl"
                >
                  <div class="sm:col-span-2">
                    <label
                      for="child_name"
                      class="block text-sm font-medium text-gray-700 mb-2"
                    >
                      Họ tên con
                    </label>
                    <input
                      id="child_name"
                      v-model="form.child_name"
                      type="text"
                      :class="inputClass(errors.child_name)"
                      placeholder="Nhập họ tên con"
                    />
                    <div
                      v-if="errors.child_name"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ errors.child_name }}
                    </div>
                  </div>

                  <div>
                    <label
                      for="child_birth_year"
                      class="block text-sm font-medium text-gray-700 mb-2"
                    >
                      Năm sinh
                    </label>
                    <select
                      id="child_birth_year"
                      v-model="form.child_birth_year"
                      :class="inputClass(errors.child_birth_year)"
                    >
                      <option value="">Chọn năm sinh</option>
                      <option
                        v-for="year in birthYearOptions"
                        :key="year"
                        :value="year"
                      >
                        {{ year }}
                      </option>
                    </select>
                    <div
                      v-if="errors.child_birth_year"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ errors.child_birth_year }}
                    </div>
                  </div>

                  <div class="sm:col-span-2">
                    <span class="block text-sm font-medium text-gray-700 mb-3">
                      Mục tiêu học tập
                    </span>
                    <div class="flex flex-wrap gap-3">
                      <label
                        v-for="goal in learningGoalOptions"
                        :key="goal.key"
                        class="inline-flex items-center gap-2 px-3 py-2 border rounded-lg cursor-pointer select-none transition-colors"
                        :class="
                          isGoalSelected(goal.key)
                            ? 'border-blue-500 bg-blue-50 text-blue-800'
                            : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400'
                        "
                      >
                        <input
                          type="checkbox"
                          class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                          :value="goal.key"
                          v-model="form.child_learning_goals"
                        />
                        <span class="text-sm">{{ goal.label }}</span>
                      </label>
                    </div>
                    <div
                      v-if="errors.child_learning_goals"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ errors.child_learning_goals }}
                    </div>
                  </div>
                </div>
              </section>

              <!-- Submit Button -->
              <div class="pt-4 flex justify-center">
                <button
                  type="submit"
                  :disabled="isSubmitting"
                  class="max-w-48 mx-auto px-6 py-2 btn-primary-custom text-white rounded-lg font-medium"
                >
                  {{ isSubmitting ? 'Đang cập nhật...' : 'Cập nhật' }}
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
import { ref, computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { useWards } from '@/composables/useWards';
import Header from '@/Components/Layouts/Header.vue';
import Breadcrumb from '@/Components/Profiles/Breadcrumb.vue';
import Sidebar from '@/Components/Profiles/Sidebar.vue';
import avatarDefault from '@/assets/img/avatar-default.png';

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
const fileInputMobile = ref(null);
const avatarPreview = ref(null);

// Computed property for avatar source
const avatarSrc = computed(() => {
  if (avatarPreview.value) {
    return avatarPreview.value;
  }
  if (props.user.avatar) {
    return props.user.avatar;
  }
  return avatarDefault;
});

const learningGoalOptions = [
  { key: 'english', label: 'Tiếng Anh' },
  { key: 'math', label: 'Toán' },
  { key: 'chinese', label: 'Tiếng Trung' },
  { key: 'japanese', label: 'Tiếng Nhật' },
  { key: 'programming', label: 'Lập trình' },
];

const currentYear = new Date().getFullYear();
const birthYearOptions = Array.from(
  { length: currentYear - 1999 },
  (_, i) => currentYear - i
);

const inputClass = hasError =>
  [
    'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:border-transparent',
    hasError
      ? 'border-red-500 focus:ring-red-500'
      : 'border-gray-300 focus:ring-blue-500',
  ].join(' ');

const form = useForm({
  name: props.user.name || '',
  email: props.user.email || '',
  phone: props.user.phone || '',
  address: props.user.address || '',
  province_id: props.user.province_id || '',
  ward_id: props.user.ward_id || '',
  child_name: props.user.child_name || '',
  child_birth_year: props.user.child_birth_year || '',
  child_learning_goals: Array.isArray(props.user.child_learning_goals)
    ? [...props.user.child_learning_goals]
    : [],
  avatar: null,
});

const isGoalSelected = key => form.child_learning_goals.includes(key);

// Khởi tạo danh sách phường/xã theo tỉnh đã lưu (giữ ward_id sau reload)
const { filteredWards, loadWards: loadWardsFromComposable } = useWards(
  props.provinces,
  props.wards,
  props.user.province_id
);

// Khi user đổi tỉnh → nạp lại phường/xã và xóa lựa chọn cũ
const loadWards = () => {
  form.ward_id = loadWardsFromComposable(form.province_id, true) ?? '';
};

// Handle avatar change
const handleAvatarChange = event => {
  const file = event.target.files[0];
  if (file) {
    // Create preview
    const reader = new FileReader();
    reader.onload = e => {
      avatarPreview.value = e.target.result;
      // Store base64 data for form submission
      form.avatar = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};

// Trigger file input
const triggerFileInput = () => {
  // Check if we're on mobile (avatar in header) or desktop (avatar in center)
  if (window.innerWidth < 1024) {
    fileInputMobile.value.click();
  } else {
    fileInput.value.click();
  }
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
</script>
