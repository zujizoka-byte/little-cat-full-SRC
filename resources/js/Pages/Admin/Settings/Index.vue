<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Cài đặt hệ thống
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Quản lý các cài đặt toàn trang
          </p>
        </div>
      </div>
    </template>

    <div class="max-w-6xl mx-auto">
      <form @submit.prevent="submit" class="space-y-6">
        <!-- Tabs for different setting groups -->
        <div class="bg-white rounded-lg border border-gray-200">
          <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
              <button
                v-for="group in groups"
                :key="group"
                type="button"
                @click="activeTab = group"
                :class="[
                  activeTab === group
                    ? 'border-blue-500 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                  'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm',
                ]"
              >
                {{ getGroupLabel(group) }}
              </button>
            </nav>
          </div>

          <!-- Tab content -->
          <div class="p-6">
            <div
              v-for="group in groups"
              :key="group"
              v-show="activeTab === group"
            >
              <div class="space-y-6">
                <div
                  v-for="setting in getFilteredSettings(group)"
                  :key="setting.id"
                  class="border border-gray-200 rounded-lg p-4"
                >
                  <div class="flex items-start justify-between">
                    <div class="flex-1">
                      <label
                        class="block text-sm font-medium text-gray-900 mb-2"
                      >
                        {{
                          setting?.description ||
                          setting?.key ||
                          'Unknown Setting'
                        }}
                      </label>

                      <!-- String input -->
                      <input
                        v-if="setting?.type === 'string'"
                        v-model="form.settings[setting?.key]"
                        type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        :placeholder="`Nhập ${setting?.description || setting?.key || 'giá trị'}`"
                      />

                      <!-- Text input -->
                      <textarea
                        v-else-if="setting?.type === 'text'"
                        v-model="form.settings[setting?.key]"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        :placeholder="`Nhập ${setting?.description || setting?.key || 'giá trị'}`"
                      />

                      <!-- Boolean input -->
                      <div
                        v-else-if="setting?.type === 'boolean'"
                        class="flex items-center space-x-2"
                      >
                        <input
                          :id="`setting-${setting?.key || 'unknown'}`"
                          v-model="form.settings[setting?.key]"
                          type="checkbox"
                          class="h-4 w-4 text-blue-600 border-gray-300 rounded"
                        />
                        <label
                          :for="`setting-${setting?.key || 'unknown'}`"
                          class="text-sm text-gray-700"
                        >
                          {{
                            setting?.description ||
                            setting?.key ||
                            'Unknown Setting'
                          }}
                        </label>
                      </div>

                      <!-- Image input -->
                      <div
                        v-else-if="setting?.type === 'image'"
                        class="space-y-3"
                      >
                        <div class="flex items-center space-x-3">
                          <input
                            type="file"
                            accept="image/*"
                            @change="onImageChange($event, setting?.key || '')"
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                          />
                          <button
                            type="button"
                            @click="clearImage(setting?.key || '')"
                            v-if="
                              form.settings[setting?.key] ||
                              imagePreviews[setting?.key]
                            "
                            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm"
                          >
                            Xóa ảnh
                          </button>
                        </div>

                        <!-- Show current image -->
                        <div
                          v-if="
                            form.settings[setting?.key] &&
                            !imagePreviews[setting?.key]
                          "
                          class="mt-2"
                        >
                          <img
                            :src="getImageUrl(form.settings[setting?.key])"
                            alt="Current image"
                            class="w-32 h-32 object-cover rounded-lg border border-gray-200"
                          />
                        </div>

                        <!-- Show preview -->
                        <div v-if="imagePreviews[setting?.key]" class="mt-2">
                          <img
                            :src="imagePreviews[setting?.key]"
                            alt="Image preview"
                            class="w-32 h-32 object-cover rounded-lg border border-gray-200"
                          />
                        </div>
                      </div>

                      <!-- JSON input -->
                      <textarea
                        v-else-if="setting?.type === 'json'"
                        v-model="form.settings[setting?.key]"
                        rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 font-mono text-sm"
                        placeholder="Nhập JSON hợp lệ"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Submit button -->
        <div class="flex justify-end space-x-3">
          <button
            type="submit"
            :disabled="processing"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="processing">Đang lưu...</span>
            <span v-else>Lưu cài đặt</span>
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { useAlert } from '@/composables/useAlert';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  settings: Object,
  groups: Array,
});

const activeTab = ref(props.groups[0] || 'general');
const processing = ref(false);
const imagePreviews = ref({});
const { alert } = useAlert();

// Initialize form with settings data
const form = useForm({
  settings: {},
});

// Initialize form data
onMounted(() => {
  const settingsData = {};
  if (props.settings) {
    Object.values(props.settings)
      .flat()
      .forEach(setting => {
        if (setting && setting.key) {
          if (setting.type === 'boolean') {
            settingsData[setting.key] =
              setting.value === '1' ||
              setting.value === 1 ||
              setting.value === true;
          } else if (setting.type === 'image') {
            // For images, keep the existing path for display
            settingsData[setting.key] = setting.value || '';
          } else {
            settingsData[setting.key] = setting.value || '';
          }
        }
      });
  }
  form.settings = settingsData;
});

// Group labels
const getGroupLabel = group => {
  const labels = {
    general: 'Thông tin chung',
    seo: 'SEO',
    contact: 'Liên hệ',
    social: 'Mạng xã hội',
    system: 'Hệ thống',
  };
  return labels[group] || group;
};

// Computed property to filter settings for each group
const getFilteredSettings = group => {
  const groupSettings = props.settings[group] || [];
  return groupSettings.filter(
    setting => setting && setting.key && setting.key !== 'page_title'
  );
};

// Handle image upload
const onImageChange = (event, key) => {
  const file = event.target.files?.[0];

  if (file) {
    // Validate file size (5MB max)
    const maxSize = 5 * 1024 * 1024;
    if (file.size > maxSize) {
      alert('Kích thước file quá lớn. Vui lòng chọn file nhỏ hơn 5MB.');
      event.target.value = '';
      return;
    }

    // Validate file type
    const allowedTypes = [
      'image/jpeg',
      'image/jpg',
      'image/png',
      'image/gif',
      'image/webp',
      'image/svg+xml',
    ];
    if (!allowedTypes.includes(file.type)) {
      alert(
        'Định dạng file không được hỗ trợ. Vui lòng chọn file JPG, PNG, GIF, WebP hoặc SVG.'
      );
      event.target.value = '';
      return;
    }

    // Create preview and convert to base64
    const reader = new FileReader();
    reader.onload = e => {
      const base64Data = e.target.result;
      imagePreviews.value[key] = base64Data;
      // Store base64 data in form for submission
      form.settings[key] = base64Data;
    };
    reader.readAsDataURL(file);
  }
};

// Clear image
const clearImage = key => {
  form.settings[key] = '';
  imagePreviews.value[key] = null;
};

// Get image URL
const getImageUrl = path => {
  if (!path) return '';
  if (path.startsWith('http://') || path.startsWith('https://')) {
    return path;
  }
  return `/storage/${path}`;
};

// Submit form
const submit = () => {
  processing.value = true;

  // Create form data with settings structure
  const formData = {
    settings: form.settings,
  };

  form.post(route('admin.settings.update'), {
    data: formData,
    onSuccess: () => {
      processing.value = false;
      alert('Thành công!', 'Cài đặt đã được lưu thành công.', 'success');
    },
    onError: () => {
      processing.value = false;
    },
    onFinish: () => {
      processing.value = false;
    },
  });
};

// Cleanup
onBeforeUnmount(() => {
  Object.values(imagePreviews.value).forEach(url => {
    if (url) URL.revokeObjectURL(url);
  });
});
</script>
