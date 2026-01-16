<template>
  <div
    v-if="show"
    class="fixed inset-0 z-50 overflow-y-auto"
    @click.self="closeModal"
  >
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"></div>

    <!-- Modal -->
    <div class="flex min-h-full items-center justify-center p-4">
      <div
        class="relative transform overflow-hidden rounded-lg bg-white shadow-xl transition-all w-full max-w-5xl max-h-[95vh] flex flex-col"
        @click.stop
      >
        <!-- Header -->
        <div
          class="flex items-center justify-between px-6 py-4 border-b border-gray-200"
        >
          <h3 class="text-lg font-semibold text-gray-900">
            {{ mediaType === 'audio' ? 'Danh sách âm thanh' : 'Danh sách ảnh' }}
          </h3>
          <div class="flex items-center gap-3">
            <!-- Upload Button -->
            <button
              @click="triggerFileUpload"
              class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors"
              title="Upload ảnh"
            >
              <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                />
              </svg>
            </button>
            <input
              ref="fileInput"
              type="file"
              :accept="mediaType === 'audio' ? 'audio/*' : 'image/*'"
              multiple
              class="hidden"
              @change="handleFileUpload"
            />
            <!-- Close Button -->
            <button
              @click="closeModal"
              class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors"
            >
              <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"
                />
              </svg>
            </button>
          </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto px-6 py-4">
          <!-- Loading State -->
          <div v-if="isLoading" class="text-center py-12 text-gray-500">
            <div
              class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"
            ></div>
            <p class="mt-2">Đang tải danh sách ảnh...</p>
          </div>

          <!-- Error State -->
          <div v-else-if="error" class="text-center py-12 text-red-500">
            <p>{{ error }}</p>
            <button
              @click="loadMedia"
              class="mt-4 px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors"
            >
              Thử lại
            </button>
          </div>

          <!-- Empty State -->
          <div
            v-else-if="images.length === 0"
            class="text-center py-12 text-gray-500"
          >
            {{
              mediaType === 'audio'
                ? 'Chưa có âm thanh nào. Hãy upload âm thanh để bắt đầu.'
                : 'Chưa có ảnh nào. Hãy upload ảnh để bắt đầu.'
            }}
          </div>

          <!-- Media Grid -->
          <div
            v-else
            class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 lg:grid-cols-8 xl:grid-cols-10 gap-2"
          >
            <div
              v-for="(image, index) in images"
              :key="image.id || index"
              class="relative group cursor-pointer"
              @click="toggleSelect(image)"
            >
              <!-- Image -->
              <div
                v-if="mediaType === 'image'"
                class="relative aspect-square overflow-hidden rounded-md border-2 transition-all"
                :class="
                  isImageSelected(image.id)
                    ? 'border-blue-500 ring-1 ring-blue-300'
                    : 'border-gray-200 hover:border-gray-300'
                "
              >
                <img
                  :src="image.url"
                  :alt="image.original_name || `Image ${index + 1}`"
                  class="w-full h-full object-contain bg-gray-50"
                  loading="lazy"
                  @error="handleImageError"
                />
              </div>
              <!-- Audio -->
              <div
                v-else
                class="relative aspect-square overflow-hidden rounded-md border-2 transition-all flex items-center justify-center bg-gray-50"
                :class="
                  isImageSelected(image.id)
                    ? 'border-blue-500 ring-1 ring-blue-300'
                    : 'border-gray-200 hover:border-gray-300'
                "
              >
                <svg
                  class="w-12 h-12 text-gray-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                  />
                </svg>
                <div
                  class="absolute bottom-1 left-1 right-1 text-xs text-gray-600 truncate px-1"
                >
                  {{ image.original_name || `Audio ${index + 1}` }}
                </div>
              </div>
              <!-- Checkbox overlay -->
              <div
                v-if="isImageSelected(image.id)"
                class="absolute inset-0 bg-blue-500 bg-opacity-20"
              ></div>
              <!-- Checkbox icon - bottom right -->
              <div
                v-if="isImageSelected(image.id)"
                class="absolute bottom-1 right-1 rounded-full p-1 shadow-md bg-blue-500"
              >
                <svg
                  class="w-3 h-3 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2.5"
                    d="M5 13l4 4L19 7"
                  />
                </svg>
              </div>
            </div>
          </div>

          <!-- Upload Progress -->
          <div
            v-if="Object.keys(uploadProgress).length > 0"
            class="mt-4 space-y-2"
          >
            <div
              v-for="(progress, fileId) in uploadProgress"
              :key="fileId"
              class="bg-gray-100 rounded-lg p-3"
            >
              <div class="flex items-center justify-between mb-1">
                <span class="text-sm text-gray-700 truncate flex-1">{{
                  progress.name
                }}</span>
                <span class="text-sm text-gray-600 ml-2"
                  >{{ progress.progress }}%</span
                >
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div
                  class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                  :style="{ width: `${progress.progress}%` }"
                ></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div
          v-if="images.length > 0"
          class="flex items-center justify-between px-6 py-4 border-t border-gray-200"
        >
          <div class="text-sm text-gray-600">
            Đã chọn: {{ selectedImages.length }} ảnh
          </div>
          <div class="flex gap-3">
            <button
              @click="closeModal"
              class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
            >
              Đóng lại
            </button>
            <button
              @click="confirmSelection"
              :disabled="selectedImages.length === 0"
              class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed"
              :title="
                selectedImages.length === 0
                  ? 'Chọn ít nhất một ảnh'
                  : 'Nhấn Ctrl+Enter để xác nhận nhanh'
              "
            >
              Chọn ảnh ({{ selectedImages.length }})
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, computed, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  mediaType: {
    type: String,
    default: 'image', // 'image' or 'audio'
    validator: value => ['image', 'audio'].includes(value),
  },
});

const emit = defineEmits(['update:show', 'select']);

const images = ref([]);
const selectedImageIds = ref(new Set());
const fileInput = ref(null);
const isLoading = ref(false);
const error = ref(null);
const uploadProgress = ref({});

// Computed: Get selected images array
const selectedImages = computed(() => {
  return images.value.filter(img => selectedImageIds.value.has(img.id));
});

// Computed: Check if image is selected (O(1) lookup)
const isImageSelected = imageId => {
  return selectedImageIds.value.has(imageId);
};

// Load media from API
const loadMedia = async () => {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await axios.get('/media-file/list', {
      params: {
        per_page: 100, // Load more images
      },
    });

    if (response.data.success) {
      // Map to URLs for display
      images.value = response.data.data.map(item => ({
        id: item.id,
        url: item.url,
        path: item.path,
        filename: item.filename,
        original_name: item.original_name,
      }));
    } else {
      throw new Error('Failed to load media');
    }
  } catch (err) {
    error.value = 'Không thể tải danh sách ảnh. Vui lòng thử lại.';
    images.value = [];
  } finally {
    isLoading.value = false;
  }
};

const closeModal = () => {
  emit('update:show', false);
  selectedImageIds.value.clear();
};

const toggleSelect = image => {
  if (selectedImageIds.value.has(image.id)) {
    selectedImageIds.value.delete(image.id);
  } else {
    selectedImageIds.value.add(image.id);
  }
};

const confirmSelection = () => {
  if (selectedImages.value.length > 0) {
    emit('select', selectedImages.value);
    closeModal();
  }
};

// Handle keyboard shortcuts
const handleKeydown = event => {
  if (!props.show) return;

  if (event.key === 'Escape') {
    closeModal();
  } else if (
    event.key === 'Enter' &&
    selectedImages.value.length > 0 &&
    event.ctrlKey
  ) {
    confirmSelection();
  }
};

const triggerFileUpload = () => {
  fileInput.value?.click();
};

const handleFileUpload = async event => {
  const files = Array.from(event.target.files || []).filter(file =>
    props.mediaType === 'audio'
      ? file.type.startsWith('audio/')
      : file.type.startsWith('image/')
  );

  if (files.length === 0) {
    return;
  }

  // Upload files in parallel with progress tracking
  const uploadPromises = files.map(async file => {
    const fileId = `${file.name}_${Date.now()}`;
    uploadProgress.value[fileId] = { name: file.name, progress: 0 };

    try {
      const formData = new FormData();
      if (props.mediaType === 'audio') {
        formData.append('audio', file);
      } else {
        formData.append('image', file);
      }

      const endpoint =
        props.mediaType === 'audio'
          ? '/media-file/upload-audio'
          : '/media-file/upload-image';

      const response = await axios.post(endpoint, formData, {
        onUploadProgress: progressEvent => {
          if (progressEvent.total) {
            uploadProgress.value[fileId].progress = Math.round(
              (progressEvent.loaded * 100) / progressEvent.total
            );
          }
        },
      });

      if (response.data.success) {
        // Add new image to the list at the beginning
        images.value.unshift({
          id: response.data.id,
          url: response.data.url,
          path: response.data.path,
          filename: response.data.filename,
          original_name: response.data.original_name,
        });
      }

      delete uploadProgress.value[fileId];
      return { success: true, file };
    } catch (err) {
      console.error('Error uploading file:', err);
      delete uploadProgress.value[fileId];
      return {
        success: false,
        file,
        error: err.response?.data?.message || 'Lỗi không xác định',
      };
    }
  });

  const results = await Promise.all(uploadPromises);
  const failed = results.filter(r => !r.success);

  if (failed.length > 0) {
    const errorMessages = failed
      .map(r => `${r.file.name}: ${r.error}`)
      .join('\n');
    alert(`Lỗi khi upload một số file:\n${errorMessages}`);
  }

  // Reset input
  if (fileInput.value) {
    fileInput.value.value = '';
  }
};

// Handle image load error
const handleImageError = event => {
  event.target.src =
    'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="200" height="200"%3E%3Crect fill="%23f3f4f6" width="200" height="200"/%3E%3Ctext x="50%25" y="50%25" dominant-baseline="middle" text-anchor="middle" fill="%239ca3af" font-family="sans-serif" font-size="14"%3ELỗi tải ảnh%3C/text%3E%3C/svg%3E';
};

// Load media when modal opens
watch(
  () => props.show,
  newVal => {
    if (newVal) {
      loadMedia();
    } else {
      selectedImageIds.value.clear();
    }
  }
);

// Load media on mount if modal is already open
onMounted(() => {
  if (props.show) {
    loadMedia();
  }
  // Add keyboard event listener
  document.addEventListener('keydown', handleKeydown);
});

// Cleanup
onBeforeUnmount(() => {
  document.removeEventListener('keydown', handleKeydown);
});
</script>

<style scoped></style>
