<template>
  <div>
    <!-- Question Text Editor -->
    <div class="mb-6">
      <RichTextEditor v-model="questionText" placeholder="Nội dung yêu cầu" />
    </div>

    <!-- Content Builder -->
    <div class="mb-8">
      <label class="block text-lg text-gray-700 mb-3"
        >Nội dung cần sắp xếp</label
      >

      <div class="bg-white rounded-lg border border-gray-200 p-4 relative">
        <div class="grid grid-cols-1 lg:grid-cols-[2fr_1fr] gap-4">
          <!-- Tab System -->
          <div
            class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden"
          >
            <!-- Tab Headers -->
            <div class="flex border-b border-gray-200 bg-gray-100">
              <button
                @click="contentType = 'word'"
                :class="[
                  'flex-1 px-4 py-2 text-sm font-medium transition-colors flex items-center justify-center gap-2',
                  contentType === 'word'
                    ? 'bg-white text-blue-600 border-b-2 border-blue-600'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50',
                ]"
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
                    d="M4 6h16M4 12h16M4 18h16"
                  />
                </svg>
                <span>Từ</span>
              </button>
              <button
                @click="contentType = 'sentence'"
                :class="[
                  'flex-1 px-4 py-2 text-sm font-medium transition-colors flex items-center justify-center gap-2',
                  contentType === 'sentence'
                    ? 'bg-white text-blue-600 border-b-2 border-blue-600'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50',
                ]"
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
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                  />
                </svg>
                <span>Câu văn</span>
              </button>
            </div>

            <!-- Tab Content -->
            <div class="p-4">
              <!-- Word Tab Content -->
              <div v-if="contentType === 'word'">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Từ đúng <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="correctContent"
                  type="text"
                  @input="updateScrambledItems"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Nhập từ đúng (ví dụ: brother)"
                />

                <!-- Scrambled Letters Display -->
                <div v-if="scrambledItems.length > 0" class="mt-4">
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Chữ cái đảo lộn (kéo thả để sắp xếp)
                  </label>
                  <div
                    class="flex flex-wrap gap-2 min-h-[60px] p-3 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300"
                  >
                    <div
                      v-for="(item, itemIndex) in scrambledItems"
                      :key="item.id"
                      :draggable="true"
                      @dragstart="onDragStart($event, itemIndex)"
                      @dragover.prevent
                      @drop="onDrop($event, itemIndex)"
                      @dragenter.prevent="dragOverIndex = itemIndex"
                      @dragleave="dragOverIndex = null"
                      class="px-3 py-2 bg-white border-2 rounded-lg cursor-move transition-all hover:shadow-md"
                      :class="
                        dragOverIndex === itemIndex
                          ? 'border-blue-500 bg-blue-50'
                          : 'border-gray-300 hover:border-blue-400'
                      "
                    >
                      <span class="text-lg font-semibold text-gray-800">
                        {{ item.content }}
                      </span>
                    </div>
                  </div>
                  <button
                    type="button"
                    @click="shuffleItems"
                    class="mt-2 px-3 py-1.5 bg-gray-500 text-white text-sm rounded-lg hover:bg-gray-600 transition-colors"
                  >
                    🔀 Xáo trộn lại
                  </button>
                </div>
              </div>

              <!-- Sentence Tab Content -->
              <div v-else-if="contentType === 'sentence'">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Câu đúng <span class="text-red-500">*</span>
                </label>
                <textarea
                  v-model="correctContent"
                  rows="2"
                  @input="updateScrambledItems"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                  placeholder="Nhập câu đúng (ví dụ: I love you)"
                ></textarea>

                <!-- Scrambled Words Display -->
                <div v-if="scrambledItems.length > 0" class="mt-4">
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Từ đảo lộn (kéo thả để sắp xếp)
                  </label>
                  <div
                    class="flex flex-wrap gap-2 min-h-[60px] p-3 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300"
                  >
                    <div
                      v-for="(item, itemIndex) in scrambledItems"
                      :key="item.id"
                      :draggable="true"
                      @dragstart="onDragStart($event, itemIndex)"
                      @dragover.prevent
                      @drop="onDrop($event, itemIndex)"
                      @dragenter.prevent="dragOverIndex = itemIndex"
                      @dragleave="dragOverIndex = null"
                      class="px-3 py-2 bg-white border-2 rounded-lg cursor-move transition-all hover:shadow-md"
                      :class="
                        dragOverIndex === itemIndex
                          ? 'border-blue-500 bg-blue-50'
                          : 'border-gray-300 hover:border-blue-400'
                      "
                    >
                      <span class="text-base font-semibold text-gray-800">
                        {{ item.content }}
                      </span>
                    </div>
                  </div>
                  <button
                    type="button"
                    @click="shuffleItems"
                    class="mt-2 px-3 py-1.5 bg-gray-500 text-white text-sm rounded-lg hover:bg-gray-600 transition-colors"
                  >
                    🔀 Xáo trộn lại
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Image Hint Section -->
          <div class="bg-gray-50 rounded-lg border border-gray-200 p-3">
            <label class="block text-xs font-medium text-gray-700 mb-2">
              Ảnh gợi ý
            </label>
            <div v-if="!hintImage">
              <div
                class="min-h-24 border-2 border-dashed rounded-lg p-3 transition-colors cursor-pointer"
                :class="
                  isDraggingOverImage
                    ? 'border-blue-400 bg-blue-50'
                    : 'border-gray-300 hover:border-gray-400 hover:bg-gray-100'
                "
                @drop="handleImageDrop"
                @dragover.prevent="isDraggingOverImage = true"
                @dragenter.prevent="isDraggingOverImage = true"
                @dragleave.prevent="isDraggingOverImage = false"
                @click="openImageModal"
              >
                <div
                  class="flex flex-col items-center justify-center text-center"
                >
                  <svg
                    class="w-8 h-8 text-gray-400 mb-2"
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
                  <p class="text-xs text-gray-600">
                    Kéo thả ảnh vào đây<br />
                    hoặc click để chọn
                  </p>
                </div>
              </div>
            </div>
            <div v-else class="relative inline-block">
              <img
                :src="resolveImageUrl(hintImage)"
                alt="Hint image"
                class="max-w-full h-auto object-contain rounded-lg border-2 border-gray-200 bg-gray-50"
                @error="handleImageError"
              />
              <button
                @click="removeHintImage"
                class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-0 hover:opacity-100 transition-opacity hover:bg-red-600 z-10"
                title="Xóa ảnh"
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
        </div>
      </div>
    </div>
  </div>

  <!-- MediaFile Modal for Hint Image -->
  <MediaFile
    v-model:show="showImageModal"
    media-type="image"
    @select="handleImageSelection"
  />
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import MediaFile from '@/Components/MediaFile.vue';

const props = defineProps({
  initialData: {
    type: Object,
    default: () => ({
      question_data: {},
      correct_answer: {},
      question_text: '',
    }),
  },
});

// Internal state
const questionText = ref('');
const contentType = ref('word'); // 'word' or 'sentence'
const correctContent = ref('');
const scrambledItems = ref([]);
const hintImage = ref('');
const dragOverIndex = ref(null);
const draggedItem = ref(null);
const showImageModal = ref(false);
const isDraggingOverImage = ref(false);

// Track if component has been initialized
const isInitialized = ref(false);
const lastSerializedData = ref(null);

// Generate unique ID
function generateId() {
  return `id_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
}

// Helper to serialize current data for comparison
const serializeForComparison = (questionData, correctAnswer, questionText) => {
  return JSON.stringify({
    question_data: questionData,
    correct_answer: correctAnswer,
    question_text: questionText,
  });
};

// Initialize from props (for edit mode)
onMounted(() => {
  // Get question_text from initialData if available
  if (props.initialData?.question_text !== undefined) {
    questionText.value = props.initialData.question_text || '';
  }

  if (props.initialData?.question_data) {
    const deserialized = deserializeData(
      props.initialData.question_data,
      props.initialData.correct_answer || {}
    );

    if (deserialized) {
      contentType.value = deserialized.contentType || 'word';
      correctContent.value = deserialized.correctContent || '';
      scrambledItems.value = deserialized.scrambledItems || [];
      hintImage.value = deserialized.hintImage || '';
      isInitialized.value = true;
      lastSerializedData.value = serializeForComparison(
        props.initialData.question_data,
        props.initialData.correct_answer || {},
        questionText.value
      );
    }
  }
});

// Watch for prop changes (when editing different questions)
watch(
  () => props.initialData,
  newData => {
    // Update question_text if available
    if (newData?.question_text !== undefined) {
      questionText.value = newData.question_text || '';
    }

    if (!newData?.question_data) return;

    const currentSerialized = serializeForComparison(
      newData.question_data,
      newData.correct_answer || {},
      questionText.value
    );

    if (
      !isInitialized.value ||
      lastSerializedData.value !== currentSerialized
    ) {
      const deserialized = deserializeData(
        newData.question_data,
        newData.correct_answer || {}
      );

      if (deserialized) {
        contentType.value = deserialized.contentType || 'word';
        correctContent.value = deserialized.correctContent || '';
        scrambledItems.value = deserialized.scrambledItems || [];
        hintImage.value = deserialized.hintImage || '';
        lastSerializedData.value = currentSerialized;
        isInitialized.value = true;
      }
    }
  },
  { deep: true }
);

// Watch contentType to update scrambled items
watch(contentType, () => {
  if (correctContent.value) {
    updateScrambledItems();
  }
});

// Deserialize data from question_data and correct_answer
function deserializeData(questionData, correctAnswer) {
  try {
    const contentType = questionData.content_type || 'word';
    let correctContent = '';
    let scrambledItems = [];
    const hintImage = questionData.hint_image || '';

    // Extract correct content from correct_answer
    if (correctAnswer) {
      if (typeof correctAnswer === 'string') {
        correctContent = correctAnswer;
      } else if (typeof correctAnswer === 'object' && correctAnswer.value) {
        correctContent = Array.isArray(correctAnswer.value)
          ? correctAnswer.value.join(' ')
          : correctAnswer.value;
      } else if (Array.isArray(correctAnswer)) {
        correctContent = correctAnswer.join(' ');
      }
    }

    // If question_data has correct_content, use it
    if (questionData.correct_content) {
      correctContent = questionData.correct_content;
    }

    // Get scrambled items from question_data
    if (
      questionData.scrambled_items &&
      Array.isArray(questionData.scrambled_items)
    ) {
      scrambledItems = questionData.scrambled_items.map((item, index) => ({
        id: item.id || generateId(),
        content: item.content || item.letter || item.word || '',
        order_index: item.order_index ?? index,
      }));
    } else if (correctContent) {
      // Generate scrambled items if not exists
      scrambledItems =
        contentType === 'sentence'
          ? scrambleSentence(correctContent)
          : scrambleWord(correctContent);
    }

    return {
      contentType,
      correctContent,
      scrambledItems,
      hintImage,
    };
  } catch (error) {
    console.error('Error deserializing data:', error);
    return null;
  }
}

// Scramble word into letters
function scrambleWord(word) {
  if (!word) return [];

  const letters = word.trim().split('');
  const shuffled = [...letters];

  // Fisher-Yates shuffle
  for (let i = shuffled.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
  }

  return shuffled.map((letter, index) => ({
    id: generateId(),
    content: letter,
    order_index: index,
  }));
}

// Scramble sentence into words
function scrambleSentence(sentence) {
  if (!sentence) return [];

  const words = sentence.trim().split(/\s+/);
  const shuffled = [...words];

  // Fisher-Yates shuffle
  for (let i = shuffled.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
  }

  return shuffled.map((word, index) => ({
    id: generateId(),
    content: word,
    order_index: index,
  }));
}

// Update scrambled items when correct content changes
const updateScrambledItems = () => {
  if (!correctContent.value || !correctContent.value.trim()) {
    scrambledItems.value = [];
    return;
  }

  if (contentType.value === 'sentence') {
    scrambledItems.value = scrambleSentence(correctContent.value);
  } else {
    scrambledItems.value = scrambleWord(correctContent.value);
  }
};

// Shuffle items
const shuffleItems = () => {
  if (scrambledItems.value.length === 0) return;

  const contents = scrambledItems.value.map(item => item.content);
  const shuffled = [...contents];

  // Fisher-Yates shuffle
  for (let i = shuffled.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
  }

  scrambledItems.value = shuffled.map((content, index) => ({
    id: scrambledItems.value[index].id,
    content: content,
    order_index: index,
  }));
};

// Drag and drop handlers
const onDragStart = (event, itemIndex) => {
  draggedItem.value = itemIndex;
  event.dataTransfer.effectAllowed = 'move';
  event.dataTransfer.setData('text/html', event.target.outerHTML);
};

const onDrop = (event, targetIndex) => {
  event.preventDefault();
  dragOverIndex.value = null;

  if (draggedItem.value === null || draggedItem.value === undefined) return;

  const sourceIndex = draggedItem.value;
  const items = [...scrambledItems.value];

  // Remove from source
  const [removed] = items.splice(sourceIndex, 1);

  // Insert at target
  items.splice(targetIndex, 0, removed);

  // Update order_index
  scrambledItems.value = items.map((item, index) => ({
    ...item,
    order_index: index,
  }));

  draggedItem.value = null;
};

// Image selection handlers
const openImageModal = () => {
  showImageModal.value = true;
};

const handleImageSelection = selectedImages => {
  if (!selectedImages || selectedImages.length === 0) return;

  // Use first selected image
  const image = selectedImages[0];
  hintImage.value = image.url || image;
};

const handleImageDrop = async event => {
  event.preventDefault();
  isDraggingOverImage.value = false;

  const files = Array.from(event.dataTransfer.files || []).filter(file =>
    file.type.startsWith('image/')
  );

  if (files.length === 0) {
    return;
  }

  // Use first file
  const file = files[0];
  await uploadImageFile(file);
};

const uploadImageFile = async file => {
  try {
    const formData = new FormData();
    formData.append('image', file);

    const response = await fetch('/media-file/upload-image', {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN':
          document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content') || '',
      },
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const result = await response.json();

    if (result.success && result.url) {
      hintImage.value = result.url;
    } else {
      throw new Error(result.message || 'Upload failed');
    }
  } catch (error) {
    console.error('Upload error:', error);
    alert('Lỗi khi upload ảnh. Vui lòng thử lại.');
  }
};

const removeHintImage = () => {
  hintImage.value = '';
};

// Helper to resolve image URL
const resolveImageUrl = path => {
  if (!path) return '';
  if (path.startsWith('http://') || path.startsWith('https://')) {
    return path;
  }
  if (path.startsWith('data:image/')) {
    return path;
  }
  return `/storage/${path}`;
};

// Handle image load error
const handleImageError = event => {
  event.target.src =
    'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="112" height="112"%3E%3Crect fill="%23f3f4f6" width="112" height="112"/%3E%3Ctext x="50%25" y="50%25" dominant-baseline="middle" text-anchor="middle" fill="%239ca3af" font-family="sans-serif" font-size="10"%3ELỗi tải ảnh%3C/text%3E%3C/svg%3E';
};

// Expose method to get formatted data for submission
const getFormattedData = () => {
  if (!correctContent.value || !correctContent.value.trim()) {
    return {
      question_data: {},
      correct_answer: null,
      question_text: questionText.value,
    };
  }

  const trimmedContent = correctContent.value.trim();

  // Format question_data
  const questionData = {
    content_type: contentType.value,
    correct_content: trimmedContent,
    scrambled_items: scrambledItems.value.map((item, index) => ({
      id: item.id,
      content: item.content,
      order_index: item.order_index ?? index,
    })),
  };

  // Add hint_image if exists
  if (hintImage.value) {
    questionData.hint_image = hintImage.value;
  }

  // Format correct_answer
  const correctAnswer = { value: trimmedContent };

  return {
    question_data: questionData,
    correct_answer: correctAnswer,
    question_text: questionText.value,
  };
};

defineExpose({
  getFormattedData,
});
</script>

<style scoped>
/* Drag and drop styles */
.dragging {
  opacity: 0.5;
}
</style>
