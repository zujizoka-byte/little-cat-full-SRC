<template>
  <div>
    <!-- Question Text Editor -->
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung yêu cầu"
      >
        <template #toolbar-actions>
          <!-- Insert Image Button -->
          <button
            type="button"
            @click="showImageModal = true"
            class="px-3 py-1.5 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors flex items-center space-x-2"
            title="Chèn ảnh"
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
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
              />
            </svg>
            <span>Chèn ảnh</span>
          </button>

          <!-- Insert Video Button -->
          <button
            type="button"
            @click="showVideoModal = true"
            class="px-3 py-1.5 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600 transition-colors flex items-center space-x-2"
            title="Chèn video"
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
                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
              />
            </svg>
            <span>Chèn video</span>
          </button>

          <!-- Insert Audio Button -->
          <button
            type="button"
            @click="showAudioModal = true"
            class="px-3 py-1.5 bg-purple-500 text-white text-sm rounded-lg hover:bg-purple-600 transition-colors flex items-center space-x-2"
            title="Chèn audio"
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
                d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
              />
            </svg>
            <span>Chèn audio</span>
          </button>
        </template>
      </RichTextEditor>
    </div>

    <!-- MediaFile Modals for Rich Text Editor -->
    <MediaFile v-model:show="showImageModal" @select="handleImageSelection" />
    <MediaFile v-model:show="showVideoModal" @select="handleVideoSelection" />
    <MediaFile v-model:show="showAudioModal" @select="handleAudioSelection" />

    <!-- MediaFile Modals for Options -->
    <template v-for="(option, index) in options" :key="option.id">
      <MediaFile
        v-model:show="optionImageModals[index]"
        media-type="image"
        @select="images => handleOptionImageSelection(images, index)"
      />
      <MediaFile
        v-model:show="optionAudioModals[index]"
        media-type="audio"
        @select="audios => handleOptionAudioSelection(audios, index)"
      />
    </template>

    <!-- Selection Mode Toggle -->
    <div class="mb-6">
      <label class="block text-lg text-gray-700 mb-3">Loại câu hỏi</label>
      <div class="bg-white rounded-lg border border-gray-200 p-4">
        <div class="flex items-center space-x-4">
          <label class="flex items-center space-x-2 cursor-pointer">
            <input
              v-model="selectionMode"
              type="radio"
              value="single"
              class="w-4 h-4 text-blue-600 focus:ring-blue-500"
            />
            <span class="text-gray-700">Chọn một đáp án</span>
          </label>
          <label class="flex items-center space-x-2 cursor-pointer">
            <input
              v-model="selectionMode"
              type="radio"
              value="multiple"
              class="w-4 h-4 text-blue-600 focus:ring-blue-500"
            />
            <span class="text-gray-700">Chọn nhiều đáp án</span>
          </label>
        </div>
      </div>
    </div>

    <!-- Options Builder -->
    <div class="mb-8">
      <div class="flex items-center justify-between mb-3">
        <label class="block text-lg text-gray-700">Danh sách đáp án</label>
        <button
          type="button"
          @click="addOption"
          class="px-4 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors flex items-center space-x-2"
          :disabled="options.length >= 10"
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
          <span>Thêm đáp án</span>
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div
          v-for="(option, index) in options"
          :key="option.id"
          class="bg-white rounded-lg border border-gray-200 p-4 relative"
        >
          <!-- Option Number Badge -->
          <div
            class="absolute top-0 left-0 bg-blue-600 text-white px-3 py-1 rounded-br-lg rounded-tl-lg text-sm font-semibold shadow-md z-10"
          >
            #{{ index + 1 }}
          </div>

          <!-- Delete Button -->
          <button
            type="button"
            @click="removeOption(index)"
            :disabled="options.length <= 2"
            class="absolute top-0 right-0 p-1.5 bg-red-500 text-white rounded-bl-lg rounded-tr-lg hover:bg-red-600 transition-colors flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed z-10"
            title="Xóa đáp án"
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

          <div class="space-y-3 pt-8">
            <!-- Correct Answer Selector -->
            <div class="flex items-center justify-end mb-3">
              <div class="flex items-center space-x-2">
                <input
                  :type="selectionMode === 'single' ? 'radio' : 'checkbox'"
                  :name="
                    selectionMode === 'single'
                      ? 'correct_answer'
                      : `correct_${option.id}`
                  "
                  :checked="isCorrectAnswer(option.id)"
                  @change="toggleCorrectAnswer(option.id)"
                  class="w-5 h-5 text-blue-600 focus:ring-blue-500 cursor-pointer"
                />
                <label class="text-sm font-medium text-gray-700 cursor-pointer">
                  Đáp án đúng
                </label>
              </div>
            </div>

            <!-- Tab System -->
            <div
              class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden"
            >
              <!-- Tab Headers -->
              <div class="flex border-b border-gray-200 bg-gray-100">
                <button
                  @click="option.type = 'image'"
                  :class="[
                    'flex-1 px-4 py-2 text-sm font-medium transition-colors flex items-center justify-center gap-2',
                    option.type === 'image'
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
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                  </svg>
                  <span>Hình ảnh</span>
                </button>
                <button
                  @click="option.type = 'text'"
                  :class="[
                    'flex-1 px-4 py-2 text-sm font-medium transition-colors flex items-center justify-center gap-2',
                    option.type === 'text'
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
                  <span>Văn bản</span>
                </button>
                <button
                  @click="option.type = 'audio'"
                  :class="[
                    'flex-1 px-4 py-2 text-sm font-medium transition-colors flex items-center justify-center gap-2',
                    option.type === 'audio'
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
                      d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                    />
                  </svg>
                  <span>Âm thanh</span>
                </button>
              </div>

              <!-- Tab Content -->
              <div class="p-4">
                <!-- Image Tab Content -->
                <div v-if="option.type === 'image'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Hình ảnh <span class="text-red-500">*</span>
                  </label>
                  <div v-if="!option.previewUrl && !option.content">
                    <div
                      class="min-h-24 border-2 border-dashed rounded-lg p-3 transition-colors cursor-pointer"
                      :class="
                        optionImageDragOver[index]
                          ? 'border-blue-400 bg-blue-50'
                          : 'border-gray-300 hover:border-gray-400 hover:bg-gray-100'
                      "
                      @drop="handleOptionImageDrop($event, index)"
                      @dragover.prevent="optionImageDragOver[index] = true"
                      @dragenter.prevent="optionImageDragOver[index] = true"
                      @dragleave.prevent="optionImageDragOver[index] = false"
                      @click="openOptionImageModal(index)"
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
                  <!-- Image Preview with Remove Button -->
                  <div v-else class="relative inline-block">
                    <img
                      :src="
                        option.previewUrl || resolveImageUrl(option.content)
                      "
                      :alt="`Option ${index + 1}`"
                      class="max-w-full h-auto object-contain rounded-lg border-2 border-gray-200 bg-gray-50"
                      @error="handleImageError"
                    />
                    <button
                      @click="removeOptionMedia(index)"
                      class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-0 hover:opacity-100 transition-opacity hover:bg-red-600 z-10"
                      title="Xóa ảnh"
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
                </div>

                <!-- Text Tab Content -->
                <div v-else-if="option.type === 'text'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nội dung đáp án <span class="text-red-500">*</span>
                  </label>
                  <textarea
                    v-model="option.content"
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                    placeholder="Nhập nội dung đáp án..."
                  ></textarea>
                </div>

                <!-- Audio Tab Content -->
                <div v-else-if="option.type === 'audio'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Âm thanh <span class="text-red-500">*</span>
                  </label>
                  <div class="space-y-3">
                    <button
                      type="button"
                      @click="openOptionAudioModal(index)"
                      class="w-full px-4 py-2 bg-purple-500 text-white text-sm rounded-lg hover:bg-purple-600 transition-colors flex items-center justify-center gap-2"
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
                          d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                        />
                      </svg>
                      <span>Chọn âm thanh</span>
                    </button>
                    <!-- Audio Preview with Remove Button -->
                    <div v-if="option.content" class="relative">
                      <audio
                        :src="resolveImageUrl(option.content)"
                        controls
                        class="w-full"
                      ></audio>
                      <button
                        @click="removeOptionMedia(index)"
                        class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-0 hover:opacity-100 transition-opacity hover:bg-red-600 z-10"
                        title="Xóa âm thanh"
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
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div
        v-if="options.length === 0"
        class="text-center py-8 text-gray-500 bg-white rounded-lg border border-gray-200"
      >
        Chưa có đáp án nào. Nhấn "Thêm đáp án" để bắt đầu.
      </div>

      <!-- Warning if no correct answer selected -->
      <div
        v-if="options.length > 0 && correctAnswerIds.length === 0"
        class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm"
      >
        ⚠️ Vui lòng chọn ít nhất một đáp án đúng.
      </div>

      <!-- Warning if multiple correct answers in single mode -->
      <div
        v-if="selectionMode === 'single' && correctAnswerIds.length > 1"
        class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm"
      >
        ⚠️ Chế độ "Chọn một đáp án" chỉ cho phép một đáp án đúng. Vui lòng chỉ
        chọn một đáp án.
      </div>
    </div>
  </div>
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
    }),
  },
});

// Internal state
const questionText = ref('');
const richTextEditorRef = ref(null);
const showImageModal = ref(false);
const showVideoModal = ref(false);
const showAudioModal = ref(false);
const selectionMode = ref('single'); // 'single' or 'multiple'
const options = ref([
  {
    id: generateOptionId(),
    type: 'text', // 'text', 'image', or 'audio'
    content: '',
    previewUrl: null,
    order_index: 0,
  },
  {
    id: generateOptionId(),
    type: 'text',
    content: '',
    previewUrl: null,
    order_index: 1,
  },
]);

// Track modals for each option
const optionImageModals = ref({});
const optionAudioModals = ref({});
const optionImageDragOver = ref({});
const currentOptionIndex = ref(null);

const correctAnswerIds = ref([]);

// Track if component has been initialized
const isInitialized = ref(false);
const lastSerializedData = ref(null);

// Generate unique option ID
function generateOptionId() {
  return `option_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
}

// Helper to serialize current data for comparison
const serializeForComparison = (questionData, correctAnswer) => {
  return JSON.stringify({
    question_data: questionData,
    correct_answer: correctAnswer,
  });
};

// Function to wrap existing media elements in containers with delete buttons
const wrapExistingMediaElements = () => {
  if (!richTextEditorRef.value?.editorRef) return;

  const editor = richTextEditorRef.value.editorRef;

  // Find all media elements that are not already in a container
  const images = Array.from(editor.querySelectorAll('img')).filter(
    img => !img.closest('.media-container')
  );

  const videos = Array.from(editor.querySelectorAll('video')).filter(
    video => !video.closest('.media-container')
  );

  const audios = Array.from(editor.querySelectorAll('audio')).filter(
    audio => !audio.closest('.media-container')
  );

  // Wrap images
  images.forEach(img => {
    const container = document.createElement('div');
    container.className = 'media-container';
    container.setAttribute('data-media-type', 'image');
    container.style.position = 'relative';
    container.style.display = 'inline-block';
    container.style.width = 'auto'; // Keep actual image size
    container.style.margin = '8px 0';

    // Ensure image keeps its actual size
    if (!img.style.width) {
      img.style.width = 'auto';
    }

    if (!img.style.maxWidth) {
      img.style.maxWidth = '100%'; // Prevent overflow
    }

    // Create delete button
    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.className = 'media-delete-btn';
    deleteButton.innerHTML = `
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    `;
    deleteButton.style.cssText = `
      position: absolute;
      top: 8px;
      right: 8px;
      background-color: rgba(239, 68, 68, 0.9);
      color: white;
      border: none;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 10;
      transition: all 0.2s;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    `;

    deleteButton.addEventListener('mouseenter', () => {
      deleteButton.style.backgroundColor = 'rgba(220, 38, 38, 1)';
      deleteButton.style.transform = 'scale(1.1)';
    });

    deleteButton.addEventListener('mouseleave', () => {
      deleteButton.style.backgroundColor = 'rgba(239, 68, 68, 0.9)';
      deleteButton.style.transform = 'scale(1)';
    });

    deleteButton.addEventListener('click', e => {
      e.preventDefault();
      e.stopPropagation();
      container.remove();
      const editor = richTextEditorRef.value?.editorRef;
      if (editor) {
        editor.dispatchEvent(new Event('input', { bubbles: true }));
      }
    });

    // Wrap the image
    img.parentNode?.insertBefore(container, img);
    container.appendChild(img);
    container.appendChild(deleteButton);
  });

  // Wrap videos
  videos.forEach(video => {
    const container = document.createElement('div');
    container.className = 'media-container';
    container.setAttribute('data-media-type', 'video');
    container.style.position = 'relative';
    container.style.display = 'inline-block';
    container.style.width = '100%';
    container.style.margin = '8px 0';

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.className = 'media-delete-btn';
    deleteButton.innerHTML = `
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    `;
    deleteButton.style.cssText = `
      position: absolute;
      top: 8px;
      right: 8px;
      background-color: rgba(239, 68, 68, 0.9);
      color: white;
      border: none;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 10;
      transition: all 0.2s;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    `;

    deleteButton.addEventListener('mouseenter', () => {
      deleteButton.style.backgroundColor = 'rgba(220, 38, 38, 1)';
      deleteButton.style.transform = 'scale(1.1)';
    });

    deleteButton.addEventListener('mouseleave', () => {
      deleteButton.style.backgroundColor = 'rgba(239, 68, 68, 0.9)';
      deleteButton.style.transform = 'scale(1)';
    });

    deleteButton.addEventListener('click', e => {
      e.preventDefault();
      e.stopPropagation();
      container.remove();
      const editor = richTextEditorRef.value?.editorRef;
      if (editor) {
        editor.dispatchEvent(new Event('input', { bubbles: true }));
      }
    });

    video.parentNode?.insertBefore(container, video);
    container.appendChild(video);
    container.appendChild(deleteButton);
  });

  // Wrap audios
  audios.forEach(audio => {
    const container = document.createElement('div');
    container.className = 'media-container';
    container.setAttribute('data-media-type', 'audio');
    container.style.position = 'relative';
    container.style.display = 'inline-block';
    container.style.width = '100%';
    container.style.margin = '8px 0';

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.className = 'media-delete-btn';
    deleteButton.innerHTML = `
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    `;
    deleteButton.style.cssText = `
      position: absolute;
      top: 8px;
      right: 8px;
      background-color: rgba(239, 68, 68, 0.9);
      color: white;
      border: none;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 10;
      transition: all 0.2s;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    `;

    deleteButton.addEventListener('mouseenter', () => {
      deleteButton.style.backgroundColor = 'rgba(220, 38, 38, 1)';
      deleteButton.style.transform = 'scale(1.1)';
    });

    deleteButton.addEventListener('mouseleave', () => {
      deleteButton.style.backgroundColor = 'rgba(239, 68, 68, 0.9)';
      deleteButton.style.transform = 'scale(1)';
    });

    deleteButton.addEventListener('click', e => {
      e.preventDefault();
      e.stopPropagation();
      container.remove();
      const editor = richTextEditorRef.value?.editorRef;
      if (editor) {
        editor.dispatchEvent(new Event('input', { bubbles: true }));
      }
    });

    audio.parentNode?.insertBefore(container, audio);
    container.appendChild(audio);
    container.appendChild(deleteButton);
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
      selectionMode.value = deserialized.selectionMode || 'single';
      options.value = deserialized.options || [
        {
          id: generateOptionId(),
          type: 'text',
          content: '',
          previewUrl: null,
          order_index: 0,
        },
      ];
      correctAnswerIds.value = deserialized.correctAnswerIds || [];
      isInitialized.value = true;
      lastSerializedData.value = serializeForComparison(
        props.initialData.question_data,
        props.initialData.correct_answer || {}
      );
    }
  }

  // Wrap existing media elements after editor is ready
  setTimeout(() => {
    wrapExistingMediaElements();
  }, 100);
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
      newData.correct_answer || {}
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
        selectionMode.value = deserialized.selectionMode || 'single';
        options.value = deserialized.options || [
          {
            id: generateOptionId(),
            type: 'text',
            content: '',
            previewUrl: null,
            order_index: 0,
          },
        ];
        correctAnswerIds.value = deserialized.correctAnswerIds || [];
        lastSerializedData.value = currentSerialized;
        isInitialized.value = true;
      }
    }

    // Wrap existing media elements after content is updated
    setTimeout(() => {
      wrapExistingMediaElements();
    }, 100);
  },
  { deep: true }
);

// Watch questionText to wrap media when it changes
watch(
  () => questionText.value,
  () => {
    setTimeout(() => {
      wrapExistingMediaElements();
    }, 100);
  }
);

// Deserialize data from question_data and correct_answer
function deserializeData(questionData, correctAnswer) {
  try {
    const options = questionData.options || [];
    const selectionMode = questionData.selection_mode || 'single';

    // Extract correct answer IDs
    let correctAnswerIds = [];
    if (correctAnswer) {
      if (Array.isArray(correctAnswer)) {
        correctAnswerIds = correctAnswer;
      } else if (typeof correctAnswer === 'object' && correctAnswer.value) {
        if (Array.isArray(correctAnswer.value)) {
          correctAnswerIds = correctAnswer.value;
        } else {
          correctAnswerIds = [correctAnswer.value];
        }
      } else if (typeof correctAnswer === 'string') {
        correctAnswerIds = [correctAnswer];
      }
    }

    return {
      selectionMode,
      options: options.map((opt, index) => ({
        id: opt.id || generateOptionId(),
        type: opt.type || 'text',
        content: opt.content || '',
        previewUrl: null,
        order_index: opt.order_index ?? index,
      })),
      correctAnswerIds,
    };
  } catch (error) {
    console.error('Error deserializing data:', error);
    return null;
  }
}

// Watch selection mode - if switching to single, keep only first correct answer
watch(selectionMode, newMode => {
  if (newMode === 'single' && correctAnswerIds.value.length > 1) {
    correctAnswerIds.value = [correctAnswerIds.value[0]];
  }
});

// Add new option
const addOption = () => {
  if (options.value.length >= 10) return;

  options.value.push({
    id: generateOptionId(),
    type: 'text',
    content: '',
    previewUrl: null,
    order_index: options.value.length,
  });
};

// Remove option
const removeOption = index => {
  if (options.value.length <= 2) return;

  const removedOption = options.value[index];
  // Remove from correct answers if it was selected
  correctAnswerIds.value = correctAnswerIds.value.filter(
    id => id !== removedOption.id
  );

  options.value.splice(index, 1);
  // Update order_index
  options.value.forEach((opt, idx) => {
    opt.order_index = idx;
  });
};

// Open image modal for specific option
const openOptionImageModal = index => {
  currentOptionIndex.value = index;
  optionImageModals.value[index] = true;
};

// Open audio modal for specific option
const openOptionAudioModal = index => {
  currentOptionIndex.value = index;
  optionAudioModals.value[index] = true;
};

// Handle image selection for option
const handleOptionImageSelection = (selectedImages, index) => {
  if (!selectedImages || selectedImages.length === 0) return;

  // Use first selected image
  const image = selectedImages[0];
  options.value[index].content = image.url || image;
  options.value[index].previewUrl = image.url || image;
  options.value[index].type = 'image';
};

// Handle image drop for option
const handleOptionImageDrop = async (event, index) => {
  event.preventDefault();
  optionImageDragOver.value[index] = false;

  const files = Array.from(event.dataTransfer.files || []).filter(file =>
    file.type.startsWith('image/')
  );

  if (files.length === 0) {
    return;
  }

  // Use first file
  const file = files[0];
  await uploadOptionImageFile(file, index);
};

// Upload image file for option
const uploadOptionImageFile = async (file, index) => {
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
      options.value[index].content = result.url;
      options.value[index].previewUrl = result.url;
      options.value[index].type = 'image';
    } else {
      throw new Error(result.message || 'Upload failed');
    }
  } catch (error) {
    console.error('Upload error:', error);
    alert('Lỗi khi upload ảnh. Vui lòng thử lại.');
  }
};

// Handle audio selection for option
const handleOptionAudioSelection = (selectedAudios, index) => {
  if (!selectedAudios || selectedAudios.length === 0) return;

  // Use first selected audio
  const audio = selectedAudios[0];
  options.value[index].content = audio.url || audio;
  options.value[index].previewUrl = null;
  options.value[index].type = 'audio';
};

// Remove media from option
const removeOptionMedia = index => {
  options.value[index].content = '';
  options.value[index].previewUrl = null;
};

// Check if option is correct answer
const isCorrectAnswer = optionId => {
  return correctAnswerIds.value.includes(optionId);
};

// Toggle correct answer
const toggleCorrectAnswer = optionId => {
  if (selectionMode.value === 'single') {
    // Radio behavior - replace current selection
    correctAnswerIds.value = [optionId];
  } else {
    // Checkbox behavior - toggle selection
    const index = correctAnswerIds.value.indexOf(optionId);
    if (index > -1) {
      correctAnswerIds.value.splice(index, 1);
    } else {
      correctAnswerIds.value.push(optionId);
    }
  }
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
  // Filter out empty options
  const validOptions = options.value
    .filter(opt => opt.content && opt.content.trim())
    .map((opt, index) => ({
      id: opt.id,
      type: opt.type,
      content: opt.content,
      order_index: index,
    }));

  // Format question_data
  const questionData = {
    selection_mode: selectionMode.value,
    options: validOptions,
  };

  // Format correct_answer
  let correctAnswer;
  if (selectionMode.value === 'single') {
    // Single select: return single ID or object with value
    correctAnswer =
      correctAnswerIds.value.length > 0
        ? { value: correctAnswerIds.value[0] }
        : null;
  } else {
    // Multiple select: return array or object with array value
    correctAnswer =
      correctAnswerIds.value.length > 0
        ? { value: correctAnswerIds.value }
        : null;
  }

  return {
    question_data: questionData,
    correct_answer: correctAnswer,
    question_text: questionText.value,
  };
};

// Helper function to get editor and range
const getEditorAndRange = () => {
  if (!richTextEditorRef.value || !richTextEditorRef.value.editorRef) {
    console.error('RichTextEditor ref not found');
    return { editor: null, range: null };
  }

  const editor = richTextEditorRef.value.editorRef;
  if (!editor) {
    console.error('Editor element not found');
    return { editor: null, range: null };
  }

  editor.focus();

  const selection = window.getSelection();
  let range = null;

  if (selection.rangeCount > 0) {
    range = selection.getRangeAt(0);
    if (!editor.contains(range.commonAncestorContainer)) {
      range = null;
    }
  }

  if (!range) {
    range = document.createRange();
    range.selectNodeContents(editor);
    range.collapse(false);
  }

  return { editor, range };
};

// Helper function to create media container with delete button
const createMediaContainer = (mediaElement, mediaType = 'image') => {
  const container = document.createElement('div');
  container.className = 'media-container';
  container.setAttribute('data-media-type', mediaType);
  container.style.position = 'relative';
  container.style.display = 'inline-block';
  // For images, use auto width to fit actual image size
  // For video/audio, use 100% width
  container.style.width = mediaType === 'image' ? 'auto' : '100%';
  container.style.margin = '8px 0';

  // Create delete button
  const deleteButton = document.createElement('button');
  deleteButton.type = 'button';
  deleteButton.className = 'media-delete-btn';
  deleteButton.innerHTML = `
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
    </svg>
  `;
  deleteButton.style.cssText = `
    position: absolute;
    top: 8px;
    right: 8px;
    background-color: rgba(239, 68, 68, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.2s;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  `;

  deleteButton.addEventListener('mouseenter', () => {
    deleteButton.style.backgroundColor = 'rgba(220, 38, 38, 1)';
    deleteButton.style.transform = 'scale(1.1)';
  });

  deleteButton.addEventListener('mouseleave', () => {
    deleteButton.style.backgroundColor = 'rgba(239, 68, 68, 0.9)';
    deleteButton.style.transform = 'scale(1)';
  });

  // Add delete functionality
  deleteButton.addEventListener('click', e => {
    e.preventDefault();
    e.stopPropagation();
    container.remove();
    // Trigger input event to update v-model
    const editor = richTextEditorRef.value?.editorRef;
    if (editor) {
      editor.dispatchEvent(new Event('input', { bubbles: true }));
    }
  });

  // Append media element and delete button to container
  container.appendChild(mediaElement);
  container.appendChild(deleteButton);

  return container;
};

// Helper function to insert media and update editor
const insertMediaAndUpdate = (container, editor, range) => {
  range.insertNode(container);
  range.setStartAfter(container);
  range.setEndAfter(container);

  const br = document.createElement('br');
  range.insertNode(br);
  range.setStartAfter(br);
  range.setEndAfter(br);

  const selection = window.getSelection();
  selection.removeAllRanges();
  selection.addRange(range);

  editor.dispatchEvent(new Event('input', { bubbles: true }));
  editor.focus();
};

// Handle image selection from MediaFile modal
const handleImageSelection = selectedImages => {
  if (!selectedImages || selectedImages.length === 0) return;

  const { editor, range } = getEditorAndRange();
  if (!editor || !range) return;

  selectedImages.forEach((image, index) => {
    const img = document.createElement('img');
    img.src = image.url || image;
    img.alt = image.original_name || `Image ${index + 1}`;
    // Keep actual image size, but limit max width to prevent overflow
    img.style.maxWidth = '100%';
    img.style.width = 'auto';
    img.style.height = 'auto';
    img.style.display = 'block';

    const container = createMediaContainer(img, 'image');
    insertMediaAndUpdate(container, editor, range);
  });
};

// Handle video selection from MediaFile modal
const handleVideoSelection = selectedVideos => {
  if (!selectedVideos || selectedVideos.length === 0) return;

  const { editor, range } = getEditorAndRange();
  if (!editor || !range) return;

  selectedVideos.forEach((video, index) => {
    const videoElement = document.createElement('video');
    videoElement.src = video.url || video;
    videoElement.controls = true;
    videoElement.style.maxWidth = '100%';
    videoElement.style.height = 'auto';
    videoElement.style.display = 'block';
    videoElement.setAttribute(
      'data-original-name',
      video.original_name || `Video ${index + 1}`
    );

    const container = createMediaContainer(videoElement, 'video');
    insertMediaAndUpdate(container, editor, range);
  });
};

// Handle audio selection from MediaFile modal
const handleAudioSelection = selectedAudios => {
  if (!selectedAudios || selectedAudios.length === 0) return;

  const { editor, range } = getEditorAndRange();
  if (!editor || !range) return;

  selectedAudios.forEach((audio, index) => {
    const audioElement = document.createElement('audio');
    audioElement.src = audio.url || audio;
    audioElement.controls = true;
    audioElement.style.width = '100%';
    audioElement.style.display = 'block';
    audioElement.setAttribute(
      'data-original-name',
      audio.original_name || `Audio ${index + 1}`
    );

    const container = createMediaContainer(audioElement, 'audio');
    insertMediaAndUpdate(container, editor, range);
  });
};

defineExpose({
  getFormattedData,
});
</script>

<style scoped>
/* Custom radio and checkbox styling */
input[type='radio'],
input[type='checkbox'] {
  accent-color: #2563eb;
}

/* Media styling in editor */
:deep(.rich-text-editor .editor-content .media-container) {
  position: relative;
  display: inline-block;
  margin: 8px 0;
}

/* Image container - keep actual size */
:deep(
  .rich-text-editor .editor-content .media-container[data-media-type='image']
) {
  width: auto;
}

/* Video and audio container - full width */
:deep(
  .rich-text-editor .editor-content .media-container[data-media-type='video']
),
:deep(
  .rich-text-editor .editor-content .media-container[data-media-type='audio']
) {
  width: 100%;
}

/* Image - keep actual size with max-width constraint */
:deep(.rich-text-editor .editor-content .media-container img) {
  max-width: 100%;
  width: auto;
  height: auto;
  display: block;
}

/* Video - full width */
:deep(.rich-text-editor .editor-content .media-container video) {
  max-width: 100%;
  width: 100%;
  height: auto;
  display: block;
}

/* Audio - full width */
:deep(.rich-text-editor .editor-content .media-container audio) {
  width: 100%;
  display: block;
}

:deep(.rich-text-editor .editor-content .media-delete-btn) {
  position: absolute;
  top: 8px;
  right: 8px;
  background-color: rgba(239, 68, 68, 0.9);
  color: white;
  border: none;
  border-radius: 50%;
  width: 28px;
  height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 10;
  transition: all 0.2s;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

:deep(.rich-text-editor .editor-content .media-delete-btn:hover) {
  background-color: rgba(220, 38, 38, 1);
  transform: scale(1.1);
}

:deep(.rich-text-editor .editor-content .media-delete-btn svg) {
  width: 16px;
  height: 16px;
}
</style>
