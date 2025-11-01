<template>
  <div class="mb-8">
    <label class="block text-sm font-medium text-gray-700 mb-3">
      Dữ liệu của câu hỏi
    </label>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <!-- Header Resource Data Question -->
      <div
        class="text-gray-600 bg-gray-200 px-2 pt-2 pb-2 text-lg flex items-center"
      >
        <!-- Type Selector Icons -->
        <div class="flex gap-2">
          <!-- Image Icon -->
          <button
            @click="openImageModal"
            :class="getTypeButtonClass('image')"
            title="Ảnh"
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
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
              />
            </svg>
          </button>

          <!-- Text Icon -->
          <button
            @click="updateSelectedType('text')"
            :class="getTypeButtonClass('text')"
            title="Văn bản"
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
                d="M4 6h16M4 12h16M4 18h16"
              />
            </svg>
          </button>

          <!-- Audio Icon -->
          <button
            @click="updateSelectedType('audio')"
            :class="getTypeButtonClass('audio')"
            title="Âm thanh"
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
                d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
              />
            </svg>
          </button>

          <!-- Video Icon -->
          <button
            @click="updateSelectedType('video')"
            :class="getTypeButtonClass('video')"
            title="Video"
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
                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
              />
            </svg>
          </button>
        </div>
      </div>

      <!-- Resource Items Container -->
      <div class="p-4">
        <div v-if="isEmpty" class="text-center py-8 text-gray-500">
          Chưa có dữ liệu cho câu hỏi
        </div>
        <VueDraggable
          v-else
          v-model="resourceItems"
          class="flex gap-3 overflow-x-auto pb-2"
          :animation="200"
          ghost-class="ghost-resource-item"
          chosen-class="chosen-resource-item"
          item-key="id"
        >
          <div
            v-for="resource in resourceItems"
            :key="resource.id"
            class="relative flex-shrink-0 group cursor-move"
          >
            <!-- Image Display -->
            <div
              v-if="resource.type === 'image' && resource.content"
              class="relative"
            >
              <img
                :src="resource.content"
                :alt="resource.original_name || 'Resource image'"
                class="w-32 h-32 object-contain rounded-lg border-2 border-gray-200 bg-gray-50"
                @error="handleImageError"
                loading="lazy"
              />
              <!-- Delete Button -->
              <button
                @click.stop="removeResource(resource.id)"
                @mousedown.stop
                class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-600 z-10"
                title="Xóa"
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
                    d="M6 18L18 6M6 6l12 12"
                  />
                </svg>
              </button>
            </div>

            <!-- Text Display as Tag -->
            <div
              v-if="resource.type === 'text' && resource.content"
              class="relative inline-flex items-center gap-2 bg-blue-100 text-blue-800 px-2 py-2 rounded-lg border-2 border-blue-200"
            >
              <span class="text-xl font-medium">{{ resource.content }}</span>
              <!-- Delete Button -->
              <button
                @click.stop="removeResource(resource.id)"
                @mousedown.stop
                class="bg-red-500 text-white rounded-full p-0.5 opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-600 z-10"
                title="Xóa"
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
                    d="M6 18L18 6M6 6l12 12"
                  />
                </svg>
              </button>
            </div>
          </div>
        </VueDraggable>
      </div>
    </div>

    <!-- MediaFile Modal -->
    <MediaFile v-model:show="showImageModal" @select="handleImageSelection" />
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { VueDraggable } from 'vue-draggable-plus';
import MediaFile from '@/Components/MediaFile.vue';

const props = defineProps({
  modelValue: {
    type: Array,
    default: undefined, // Use undefined to detect if v-model is provided
  },
});

const emit = defineEmits(['update:modelValue']);

// Selected resource type for header icons
const selectedResourceType = ref(null);
const showImageModal = ref(false);
const nextResourceId = ref(1);

// Internal state for when v-model is not provided
const internalResourceItems = ref([]);

// Check if v-model is being used (if modelValue prop is provided)
const hasModelValue = computed(() => props.modelValue !== undefined);

// Use modelValue if provided, otherwise use internal state
const resourceItems = computed({
  get: () => {
    // If modelValue is explicitly provided, use it
    if (hasModelValue.value) {
      return props.modelValue || [];
    }
    // Otherwise use internal state
    return internalResourceItems.value;
  },
  set: value => {
    // If modelValue is explicitly provided, emit update
    if (hasModelValue.value) {
      emit('update:modelValue', value);
    } else {
      // Otherwise update internal state
      internalResourceItems.value = value;
    }
  },
});

// Computed for empty state
const isEmpty = computed(() => resourceItems.value.length === 0);

// Generate unique ID
const generateResourceId = () => {
  return `resource_${Date.now()}_${nextResourceId.value++}_${Math.random().toString(36).substr(2, 9)}`;
};

// Get button class for type selector
const getTypeButtonClass = type => {
  return selectedResourceType.value === type
    ? 'p-2 rounded-lg transition-colors bg-gray-100 text-gray-600'
    : 'p-2 rounded-lg transition-colors text-gray-400 hover:bg-gray-100';
};

const updateSelectedType = type => {
  selectedResourceType.value = type;
};

const openImageModal = () => {
  updateSelectedType('image');
  showImageModal.value = true;
};

const handleImageSelection = selectedImages => {
  if (!Array.isArray(selectedImages) || selectedImages.length === 0) {
    return;
  }

  const newResources = selectedImages.map(image => ({
    id: generateResourceId(),
    type: 'image',
    content: image.url || image,
    media_id: image.id,
    media_path: image.path,
    filename: image.filename,
    original_name: image.original_name,
  }));

  resourceItems.value = [...resourceItems.value, ...newResources];
};

// Resource management methods
const removeResource = resourceId => {
  resourceItems.value = resourceItems.value.filter(r => r.id !== resourceId);
};

// Handle image load error
const handleImageError = event => {
  event.target.src =
    'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="128" height="128"%3E%3Crect fill="%23f3f4f6" width="128" height="128"/%3E%3Ctext x="50%25" y="50%25" dominant-baseline="middle" text-anchor="middle" fill="%239ca3af" font-family="sans-serif" font-size="12"%3ELỗi tải ảnh%3C/text%3E%3C/svg%3E';
};

// Sync modelValue changes to internal state when using v-model
watch(
  () => props.modelValue,
  newValue => {
    if (hasModelValue.value && newValue !== undefined) {
      // This ensures we react to external changes when using v-model
      // The computed property will handle the rest
    }
  },
  { deep: true }
);
</script>

<style scoped>
/* Drag and drop styles for resource items */
.ghost-resource-item {
  opacity: 0.4;
  background-color: #f3f4f6;
  border: 2px dashed #9ca3af;
  transform: rotate(2deg) scale(0.95);
}

.chosen-resource-item {
  transform: scale(1.02);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  border-color: #3b82f6;
}

.drag-handle:hover {
  opacity: 0.8;
}
</style>
