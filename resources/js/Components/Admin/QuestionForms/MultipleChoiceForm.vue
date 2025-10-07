<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Tùy chọn trả lời</h3>

    <div class="space-y-3">
      <div
        v-for="(option, index) in localOptions"
        :key="index"
        class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg"
      >
        <select
          v-model="option.option_type"
          class="px-3 py-2 w-32 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="text">Văn bản</option>
          <option value="image">Hình ảnh</option>
        </select>

        <!-- Text input for text type -->
        <input
          v-if="option.option_type === 'text'"
          v-model="option.content"
          type="text"
          :placeholder="`Tùy chọn ${index + 1}`"
          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <!-- File input for image type -->
        <div v-else class="flex-1 flex items-center space-x-3">
          <input
            :name="`answer_option_${index}_image`"
            type="file"
            accept="image/*"
            @change="onOptionFileChange($event, index)"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <!-- Show image preview if exists -->
          <div v-if="option.previewUrl">
            <img
              :src="option.previewUrl"
              :alt="`Preview ${index + 1}`"
              class="w-12 object-contain"
            />
          </div>
          <!-- Show existing image if editing -->
          <div v-else-if="option.content && isImagePath(option.content)">
            <img
              :src="resolveImageUrl(option.content)"
              :alt="`Option ${index + 1}`"
              class="w-12 object-contain"
            />
          </div>
        </div>

        <input
          type="checkbox"
          :name="`correct_option_${index}`"
          :checked="option.is_correct"
          @change="toggleCorrectOption(index)"
          class="w-6 h-6 text-blue-500 focus:ring-blue-200 cursor-pointer"
        />

        <button
          type="button"
          @click="removeOption(index)"
          class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer"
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
              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
            ></path>
          </svg>
        </button>
      </div>
    </div>

    <button
      type="button"
      @click="addOption"
      class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors flex items-center justify-center space-x-2"
      :disabled="localOptions.length >= 6"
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
        ></path>
      </svg>
      <span>Thêm tùy chọn</span>
    </button>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['update:modelValue']);

const localOptions = ref([
  {
    id: null,
    content: '',
    option_type: 'text',
    is_correct: false,
    file: null,
    previewUrl: null,
  },
  {
    id: null,
    content: '',
    option_type: 'text',
    is_correct: false,
    file: null,
    previewUrl: null,
  },
]);

// Track removed option IDs
const removedOptionIds = ref([]);

// Initialize with existing options
if (props.modelValue.options && props.modelValue.options.length > 0) {
  localOptions.value = props.modelValue.options.map(option => ({
    id: option.id || null,
    content: option.content || '',
    option_type: option.option_type || 'text',
    is_correct: option.is_correct || false,
    file: null,
    previewUrl: null,
  }));
}

// Watch for changes and emit
watch(
  [localOptions, removedOptionIds],
  ([newOptions, removedIds]) => {
    emit('update:modelValue', {
      ...props.modelValue,
      options: newOptions,
      removed_option_ids: removedIds,
    });
  },
  { deep: true }
);

const addOption = () => {
  if (localOptions.value.length < 6) {
    localOptions.value.push({
      id: null,
      content: '',
      option_type: 'text',
      is_correct: false,
      file: null,
      previewUrl: null,
    });
  }
};

const removeOption = index => {
  const optionToRemove = localOptions.value[index];
  // If the option has an ID (existing option), add it to removed list
  if (optionToRemove.id) {
    removedOptionIds.value.push(optionToRemove.id);
  }

  localOptions.value.splice(index, 1);
};

const toggleCorrectOption = index => {
  // Toggle the selected option's correct status
  localOptions.value[index].is_correct = !localOptions.value[index].is_correct;
};

// Handle file upload for image options
const onOptionFileChange = (event, index) => {
  const file = event.target.files[0];
  if (file) {
    // Create preview URL
    const reader = new FileReader();
    reader.onload = e => {
      const base64Data = e.target.result;
      localOptions.value[index].previewUrl = base64Data;
      localOptions.value[index].content = base64Data; // Store base64 data
      localOptions.value[index].file = null; // Clear file object since we use base64
    };
    reader.readAsDataURL(file);
  }
};

// Helper to check if content is an image path
const isImagePath = content => {
  if (!content) return false;
  const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg'];
  return imageExtensions.some(ext => content.toLowerCase().includes(ext));
};

// Helper to resolve image URL
const resolveImageUrl = path => {
  if (!path) return '';
  if (path.startsWith('http://') || path.startsWith('https://')) {
    return path;
  }
  return `/storage/${path}`;
};
</script>
