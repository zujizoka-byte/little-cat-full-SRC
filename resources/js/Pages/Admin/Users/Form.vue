<template>
  <div class="space-y-6">
    <!-- Thông tin cơ bản -->
    <div class="bg-white rounded-lg border border-gray-200 p-6">
      <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin cơ bản</h3>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label
            for="name"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Họ và tên <span class="text-red-500">*</span>
          </label>
          <input
            id="name"
            :value="form.name"
            @input="updateForm('name', $event.target.value)"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.name }"
            placeholder="Nhập họ và tên"
          />
          <p v-if="errors.name" class="mt-1 text-sm text-red-600">
            {{ errors.name }}
          </p>
        </div>

        <div>
          <label
            for="email"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Email <span class="text-red-500">*</span>
          </label>
          <input
            id="email"
            :value="form.email"
            @input="updateForm('email', $event.target.value)"
            type="email"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.email }"
            placeholder="Nhập email"
          />
          <p v-if="errors.email" class="mt-1 text-sm text-red-600">
            {{ errors.email }}
          </p>
        </div>

        <div>
          <label
            for="phone"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Số điện thoại
          </label>
          <input
            id="phone"
            :value="form.phone"
            @input="updateForm('phone', $event.target.value)"
            type="tel"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.phone }"
            placeholder="Nhập số điện thoại"
          />
          <p v-if="errors.phone" class="mt-1 text-sm text-red-600">
            {{ errors.phone }}
          </p>
        </div>

        <div>
          <label
            for="type"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Loại người dùng <span class="text-red-500">*</span>
          </label>
          <select
            id="type"
            :value="form.type"
            @change="updateForm('type', $event.target.value)"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.type }"
          >
            <option value="">Chọn loại người dùng</option>
            <option :value="1">Member</option>
            <option :value="2">Parent</option>
            <option :value="3">Admin</option>
          </select>
          <p v-if="errors.type" class="mt-1 text-sm text-red-600">
            {{ errors.type }}
          </p>
        </div>
      </div>

      <div v-if="isEdit" class="mt-6 border-t border-gray-100 pt-6">
        <label class="flex items-start gap-3 cursor-pointer select-none">
          <input
            type="checkbox"
            :checked="!!form.is_manual_verify"
            class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
            @change="updateForm('is_manual_verify', $event.target.checked)"
          />
          <span>
            <span class="block text-sm font-medium text-gray-900">
              Đã kích hoạt thủ công (Stories)
            </span>
            <span class="block text-xs text-gray-500 mt-0.5">
              Khi bật, user được phép truy cập các route /stories/*. Tương đương
              bấm "Kích hoạt" trong danh sách user.
            </span>
          </span>
        </label>
        <p v-if="errors.is_manual_verify" class="mt-1 text-sm text-red-600">
          {{ errors.is_manual_verify }}
        </p>
      </div>
    </div>

    <!-- Mật khẩu -->
    <div class="bg-white rounded-lg border border-gray-200 p-6">
      <h3 class="text-lg font-medium text-gray-900 mb-4">Mật khẩu</h3>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label
            for="password"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Mật khẩu <span v-if="!isEdit" class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input
              id="password"
              :value="form.password"
              @input="updateForm('password', $event.target.value)"
              :type="showPassword ? 'text' : 'password'"
              class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': errors.password }"
              :placeholder="
                isEdit ? 'Để trống nếu không thay đổi' : 'Nhập mật khẩu'
              "
            />
            <button
              type="button"
              @click="showPassword = !showPassword"
              class="absolute inset-y-0 right-0 pr-3 flex items-center"
            >
              <svg
                v-if="!showPassword"
                class="h-5 w-5 text-gray-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                ></path>
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                ></path>
              </svg>
              <svg
                v-else
                class="h-5 w-5 text-gray-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"
                ></path>
              </svg>
            </button>
          </div>
          <p v-if="errors.password" class="mt-1 text-sm text-red-600">
            {{ errors.password }}
          </p>
          <p v-if="!isEdit" class="mt-1 text-sm text-gray-500">
            Mật khẩu phải có ít nhất 8 ký tự
          </p>
        </div>

        <div v-if="!isEdit">
          <label
            for="password_confirmation"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Xác nhận mật khẩu <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input
              id="password_confirmation"
              :value="form.password_confirmation"
              @input="updateForm('password_confirmation', $event.target.value)"
              :type="showPasswordConfirmation ? 'text' : 'password'"
              class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': errors.password_confirmation }"
              placeholder="Nhập lại mật khẩu"
            />
            <button
              type="button"
              @click="showPasswordConfirmation = !showPasswordConfirmation"
              class="absolute inset-y-0 right-0 pr-3 flex items-center"
            >
              <svg
                v-if="!showPasswordConfirmation"
                class="h-5 w-5 text-gray-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                ></path>
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                ></path>
              </svg>
              <svg
                v-else
                class="h-5 w-5 text-gray-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"
                ></path>
              </svg>
            </button>
          </div>
          <p
            v-if="errors.password_confirmation"
            class="mt-1 text-sm text-red-600"
          >
            {{ errors.password_confirmation }}
          </p>
        </div>
      </div>
    </div>

    <!-- Thông tin bổ sung -->
    <div class="bg-white rounded-lg border border-gray-200 p-6">
      <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin bổ sung</h3>

      <div class="space-y-6">
        <div>
          <label
            for="address"
            class="block text-sm font-medium text-gray-700 mb-2"
          >
            Địa chỉ
          </label>
          <textarea
            id="address"
            :value="form.address"
            @input="updateForm('address', $event.target.value)"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.address }"
            placeholder="Nhập địa chỉ"
          ></textarea>
          <p v-if="errors.address" class="mt-1 text-sm text-red-600">
            {{ errors.address }}
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label
              for="province_id"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Tỉnh/Thành phố
            </label>
            <select
              id="province_id"
              :value="form.province_id"
              @change="updateForm('province_id', $event.target.value)"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': errors.province_id }"
            >
              <option value="">Chọn tỉnh/thành phố</option>
              <option
                v-for="province in provinces"
                :key="province.id"
                :value="province.id"
              >
                {{ province.name }}
              </option>
            </select>
            <p v-if="errors.province_id" class="mt-1 text-sm text-red-600">
              {{ errors.province_id }}
            </p>
          </div>

          <div>
            <label
              for="ward_id"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Phường/Xã
            </label>
            <select
              id="ward_id"
              :value="form.ward_id"
              @change="updateForm('ward_id', $event.target.value)"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': errors.ward_id }"
              :disabled="!form.province_id"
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
            <p v-if="errors.ward_id" class="mt-1 text-sm text-red-600">
              {{ errors.ward_id }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  form: {
    type: Object,
    required: true,
  },
  errors: {
    type: Object,
    default: () => ({}),
  },
  isEdit: {
    type: Boolean,
    default: false,
  },
  provinces: {
    type: Array,
    default: () => [],
  },
  wards: {
    type: Array,
    default: () => [],
  },
});

const emit = defineEmits(['update:form']);

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const filteredWards = computed(() => {
  if (!props.form.province_id) return [];
  return props.wards.filter(ward => ward.province_id == props.form.province_id);
});

// Update form data through emit
const updateForm = (field, value) => {
  emit('update:form', { ...props.form, [field]: value });
};

// Reset ward selection when province changes
watch(
  () => props.form.province_id,
  () => {
    updateForm('ward_id', '');
  }
);
</script>
