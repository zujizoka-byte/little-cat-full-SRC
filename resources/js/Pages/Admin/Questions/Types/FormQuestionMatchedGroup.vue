<template>
  <AdminLayout>
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">
        {{
          isEdit ? 'Chỉnh sửa câu hỏi phân nhóm từ' : 'Tạo câu hỏi phân nhóm từ'
        }}
      </h1>
      <Link
        :href="route('admin.questions.index')"
        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors"
      >
        Quay lại
      </Link>
    </div>
    <form @submit.prevent="submitForm" class="space-y-6">
      <!-- Basic Information -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">
          Thông tin cơ bản
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Subject -->
          <div>
            <label
              for="subject_id"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Môn học <span class="text-red-500">*</span>
            </label>
            <select
              id="subject_id"
              v-model="form.subject_id"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              required
            >
              <option value="">Chọn môn học</option>
              <option
                v-for="subject in subjects"
                :key="subject.id"
                :value="subject.id"
              >
                {{ subject.name }}
              </option>
            </select>
            <div v-if="errors.subject_id" class="text-red-500 text-sm mt-1">
              {{ errors.subject_id }}
            </div>
          </div>

          <!-- Grade Level -->
          <div>
            <label
              for="grade_level"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Khối lớp <span class="text-red-500">*</span>
            </label>
            <select
              id="grade_level"
              v-model="form.grade_level"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              required
            >
              <option value="">Chọn khối lớp</option>
              <option
                v-for="(label, value) in gradeLevels"
                :key="value"
                :value="value"
              >
                {{ label }}
              </option>
            </select>
            <div v-if="errors.grade_level" class="text-red-500 text-sm mt-1">
              {{ errors.grade_level }}
            </div>
          </div>

          <!-- Points -->
          <div>
            <label
              for="points"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Điểm số <span class="text-red-500">*</span>
            </label>
            <input
              id="points"
              v-model.number="form.points"
              type="number"
              min="1"
              max="100"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              required
            />
            <div v-if="errors.points" class="text-red-500 text-sm mt-1">
              {{ errors.points }}
            </div>
          </div>

          <!-- Level -->
          <div>
            <label
              for="level"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Độ khó <span class="text-red-500">*</span>
            </label>
            <select
              id="level"
              v-model="form.level"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              required
            >
              <option value="">Chọn độ khó</option>
              <option
                v-for="(label, value) in levels"
                :key="value"
                :value="value"
              >
                {{ label }}
              </option>
            </select>
            <div v-if="errors.level" class="text-red-500 text-sm mt-1">
              {{ errors.level }}
            </div>
          </div>

          <!-- Quiz -->
          <div>
            <label
              for="quiz_id"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Bài thi <span class="text-red-500">*</span>
            </label>
            <select
              id="quiz_id"
              v-model="form.quiz_id"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              required
            >
              <option value="">Chọn bài thi</option>
              <option v-for="quiz in quizzes" :key="quiz.id" :value="quiz.id">
                {{ quiz.title }}
              </option>
            </select>
            <div v-if="errors.quiz_id" class="text-red-500 text-sm mt-1">
              {{ errors.quiz_id }}
            </div>
          </div>

          <!-- Order Index -->
          <div>
            <label
              for="order_index"
              class="block text-sm font-medium text-gray-700 mb-2"
            >
              Thứ tự
            </label>
            <input
              id="order_index"
              v-model.number="form.order_index"
              type="number"
              min="1"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            />
            <div v-if="errors.order_index" class="text-red-500 text-sm mt-1">
              {{ errors.order_index }}
            </div>
          </div>
        </div>
      </div>

      <!-- Question Text with QuillEditor -->
      <div>
        <label
          for="question_text"
          class="block text-sm font-medium text-gray-700 mb-2"
        >
          Nội dung câu hỏi <span class="text-red-500">*</span>
        </label>
        <QuillEditor
          v-model="form.question_text"
          placeholder="Nhập nội dung câu hỏi..."
          height="200px"
        />
        <div v-if="errors.question_text" class="text-red-500 text-sm mt-1">
          {{ errors.question_text }}
        </div>
      </div>

      <!-- Instruction -->
      <div>
        <label
          for="instruction"
          class="block text-sm font-medium text-gray-700 mb-2"
        >
          Hướng dẫn (tùy chọn)
        </label>
        <textarea
          id="instruction"
          v-model="form.instruction"
          rows="2"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          placeholder="Nhập hướng dẫn cho câu hỏi..."
        ></textarea>
        <div v-if="errors.instruction" class="text-red-500 text-sm mt-1">
          {{ errors.instruction }}
        </div>
      </div>

      <!-- Source Data Section -->
      <div class="border-t pt-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">
            Dữ liệu nguồn <span class="text-red-500">*</span>
          </h3>
        </div>

        <!-- Data Type Selection -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Loại dữ liệu
          </label>
          <div class="flex space-x-4">
            <label class="flex items-center">
              <input
                type="radio"
                :value="'text'"
                v-model="form.data_type"
                @change="toggleSourceDataType('text')"
                class="mr-2"
              />
              Văn bản
            </label>
            <label class="flex items-center">
              <input
                type="radio"
                :value="'image'"
                v-model="form.data_type"
                @change="toggleSourceDataType('image')"
                class="mr-2"
              />
              Hình ảnh
            </label>
          </div>
        </div>

        <!-- Text Input -->
        <div v-if="form.data_type === 'text'">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Nhập từ (phân cách bằng dấu "/")
          </label>
          <div class="flex space-x-2">
            <input
              v-model="form.sourceTextInput"
              type="text"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              placeholder="Ví dụ: lên/ nến/ ngon/ ngăn/ kem/ sân/ mận/ tên/ bận/ dặn/ nhận/ nhện/ giọt/ chin/ mặn/ lặn"
              @keyup.enter="processSourceText"
            />
            <button
              type="button"
              @click="processSourceText"
              class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors"
            >
              Thêm
            </button>
          </div>
          <p class="text-xs text-gray-500 mt-1">
            Nhập các từ phân cách bằng dấu "/", hệ thống sẽ tự động tách và thêm
            vào danh sách
          </p>
        </div>

        <!-- Image Upload -->
        <div v-else>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Upload ảnh
          </label>
          <input
            ref="sourceImageInput"
            type="file"
            accept="image/*"
            @change="onSourceImageChange"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>

        <!-- Display Source Data -->
        <div v-if="availableWords.length > 0" class="mt-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Dữ liệu nguồn hiện tại:
          </label>
          <div class="border-2 border-dashed border-gray-300 rounded-lg p-4">
            <div class="flex flex-wrap gap-3">
              <div
                v-for="(word, index) in availableWords"
                :key="index"
                class="flex items-center group w-auto"
                :draggable="true"
                @dragstart="onDragStart($event, word)"
              >
                <!-- Text Display -->
                <div
                  v-if="word.type === 'text'"
                  class="bg-blue-100 text-blue-800 px-3 py-2 rounded-lg text-center w-auto flex items-center space-x-2"
                >
                  <span>{{ word.content }}</span>
                  <button
                    type="button"
                    @click="removeSourceWord(index)"
                    class="bg-red-500 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs hover:bg-red-600 transition-colors"
                  >
                    ×
                  </button>
                </div>
                <!-- Image Display -->
                <div v-else class="relative">
                  <img
                    :src="word.previewUrl || resolveImageUrl(word.content)"
                    :alt="`Ảnh ${index + 1}`"
                    class="w-28 h-28 object-contain rounded-lg"
                  />
                  <button
                    type="button"
                    @click="removeSourceWord(index)"
                    class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs hover:bg-red-600 transition-colors"
                  >
                    ×
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-if="errors.words" class="text-red-500 text-sm mt-1">
          {{ errors.words }}
        </div>
      </div>

      <!-- Groups Section -->
      <div class="border-t pt-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">
            Tạo nhóm <span class="text-red-500">*</span>
          </h3>
          <button
            type="button"
            @click="addGroup"
            class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
          >
            Tạo nhóm
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div
            v-for="(group, groupIndex) in form.groups"
            :key="groupIndex"
            class="border border-gray-300 rounded-lg p-4"
          >
            <div class="flex items-center justify-between mb-3">
              <h4 class="font-medium text-gray-900">
                Nhóm {{ groupIndex + 1 }}
              </h4>
              <button
                type="button"
                @click="removeGroup(groupIndex)"
                class="p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors flex items-center justify-center"
                title="Xóa nhóm"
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
                  ></path>
                </svg>
              </button>
            </div>

            <div class="space-y-3">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Tên nhóm <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="group.name"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Ví dụ: Có vần 'an'"
                  required
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Nội dung trong nhóm (kéo thả từ dữ liệu nguồn)
                </label>
                <div
                  class="min-h-20 border-2 border-dashed border-gray-300 rounded-lg p-4"
                  @drop="onDrop($event, groupIndex)"
                  @dragover.prevent
                  @dragenter.prevent
                >
                  <div
                    v-if="group.words.length === 0"
                    class="text-gray-500 text-center"
                  >
                    Kéo thả từ dữ liệu nguồn vào đây
                  </div>
                  <div v-else class="flex flex-wrap gap-2">
                    <div
                      v-for="(wordRef, wordIndex) in group.words"
                      :key="wordIndex"
                      class="flex items-center space-x-1 text-green-800 px-2 py-1 rounded-full"
                    >
                      <!-- Find the actual word object -->
                      <template v-if="typeof wordRef === 'string'">
                        <!-- If wordRef is just an ID string, find the word object -->
                        <template v-for="word in form.words" :key="word.id">
                          <template v-if="word.id === wordRef">
                            <!-- Text content -->
                            <span
                              v-if="word.type === 'text'"
                              class="text-lg font-medium"
                              >{{ word.content }}</span
                            >
                            <!-- Image content -->
                            <div v-else class="relative">
                              <img
                                :src="
                                  word.previewUrl ||
                                  resolveImageUrl(word.content)
                                "
                                :alt="`Ảnh ${wordIndex + 1}`"
                                class="w-28 h-28 object-contain rounded-lg"
                              />
                              <button
                                type="button"
                                @click="
                                  removeWordFromGroup(groupIndex, wordIndex)
                                "
                                class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs hover:bg-red-600 transition-colors"
                              >
                                ×
                              </button>
                            </div>
                          </template>
                        </template>
                      </template>
                      <template v-else>
                        <!-- If wordRef is already a word object -->
                        <!-- Text content -->
                        <span
                          v-if="wordRef.type === 'text'"
                          class="text-lg font-medium"
                          >{{ wordRef.content }}</span
                        >
                        <!-- Image content -->
                        <div v-else class="relative">
                          <img
                            :src="
                              wordRef.previewUrl ||
                              resolveImageUrl(wordRef.content)
                            "
                            :alt="`Ảnh ${wordIndex + 1}`"
                            class="w-28 h-28 object-contain rounded-lg"
                          />
                          <button
                            type="button"
                            @click="removeWordFromGroup(groupIndex, wordIndex)"
                            class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs hover:bg-red-600 transition-colors"
                          >
                            ×
                          </button>
                        </div>
                      </template>
                      <!-- Only show remove button for text content -->
                      <button
                        v-if="
                          typeof wordRef === 'string'
                            ? form.words.find(w => w.id === wordRef)?.type ===
                              'text'
                            : wordRef.type === 'text'
                        "
                        type="button"
                        @click="removeWordFromGroup(groupIndex, wordIndex)"
                        class="text-red-600 hover:text-red-800"
                      >
                        ×
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-if="errors.groups" class="text-red-500 text-sm mt-1">
          {{ errors.groups }}
        </div>
      </div>

      <!-- Submit Buttons -->
      <div class="flex justify-end space-x-4 pt-6 border-t">
        <Link
          :href="route('admin.questions.index')"
          class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors"
        >
          Hủy
        </Link>
        <button
          type="submit"
          :disabled="isSubmitting"
          class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors disabled:opacity-50"
        >
          {{
            isSubmitting ? 'Đang lưu...' : isEdit ? 'Cập nhật' : 'Tạo câu hỏi'
          }}
        </button>
      </div>
    </form>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import QuillEditor from '@/Components/QuillEditor.vue';
import { useAlert } from '@/composables/useAlert.js';

const props = defineProps({
  subjects: Array,
  quizzes: Array,
  gradeLevels: Object,
  levels: Object,
  questionType: String,
  question: Object,
  isEdit: Boolean,
  errors: Object,
});

const isSubmitting = ref(false);
const { error, warning } = useAlert();

// Generate unique word ID that doesn't conflict with existing words
const generateUniqueWordId = () => {
  let counter = 1;
  let newId = `word_${counter}`;

  // Get all existing word IDs (including those in groups)
  const existingIds = new Set();

  // Add IDs from form.words
  form.words.forEach(word => {
    existingIds.add(word.id);
  });

  // Add IDs from groups
  form.groups.forEach(group => {
    group.words.forEach(word => {
      if (typeof word === 'string') {
        existingIds.add(word);
      } else {
        existingIds.add(word.id);
      }
    });
  });

  // Keep generating until we find a unique ID
  while (existingIds.has(newId)) {
    counter++;
    newId = `word_${counter}`;
  }

  return newId;
};

// Computed property to get words that are not in any group
const availableWords = computed(() => {
  // Get all word IDs that are currently in groups
  const usedWordIds = new Set();
  form.groups.forEach(group => {
    group.words.forEach(word => {
      if (typeof word === 'string') {
        usedWordIds.add(word);
      } else {
        usedWordIds.add(word.id);
      }
    });
  });

  // Return only words that are not in any group
  return form.words.filter(word => !usedWordIds.has(word.id));
});

// Initialize form data
const form = useForm({
  subject_id: props.question?.subject_id || '',
  quiz_id: props.question?.quiz_id || '',
  question_text: props.question?.question_text || '',
  instruction: props.question?.instruction || '',
  data_type: props.question?.question_data?.data_type || 'text',
  sourceTextInput: '',
  words: props.question?.question_data?.words || [],
  groups: props.question?.question_data?.groups || [
    {
      id: 'group_1',
      name: '',
      words: [],
    },
  ],
  points: props.question?.points || 1,
  order_index: props.question?.order_index || 1,
  level: props.question?.level || 'easy',
  grade_level: props.question?.grade_level || 'grade_1',
});

// Toggle source data type
const toggleSourceDataType = type => {
  form.data_type = type;
  form.words = []; // Clear existing words when switching type
  form.sourceTextInput = '';

  // Clear all data in groups when switching data type
  form.groups.forEach(group => {
    group.words = [];
  });
};

// Process source text input
const processSourceText = () => {
  if (!form.sourceTextInput.trim()) {
    return;
  }

  // Split by "/" and clean up each word
  const newWords = form.sourceTextInput
    .split('/')
    .map(word => word.trim())
    .filter(word => word !== '');

  if (newWords.length > 0) {
    // Add new words, avoiding duplicates
    newWords.forEach(word => {
      if (!form.words.some(existing => existing.content === word)) {
        form.words.push({
          id: generateUniqueWordId(),
          type: 'text',
          content: word,
        });
      }
    });

    // Clear input
    form.sourceTextInput = '';
  }
};

// Handle source image upload
const onSourceImageChange = async event => {
  const file = event.target.files[0];
  if (file) {
    // Validate file size (5MB max)
    const maxSize = 5 * 1024 * 1024; // 5MB
    if (file.size > maxSize) {
      error(
        'Lỗi upload',
        'Kích thước file quá lớn. Vui lòng chọn file nhỏ hơn 5MB.'
      );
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
      error(
        'Lỗi upload',
        'Định dạng file không được hỗ trợ. Vui lòng chọn file JPG, PNG, GIF, WebP hoặc SVG.'
      );
      event.target.value = '';
      return;
    }

    try {
      // Create FormData for upload
      const formData = new FormData();
      formData.append('image', file);

      // Upload image to server
      const response = await fetch(route('admin.media.upload-image'), {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content'),
        },
        body: formData,
      });

      if (response.ok) {
        const result = await response.json();

        // Add word with uploaded image URL
        form.words.push({
          id: generateUniqueWordId(),
          type: 'image',
          content: result.url, // Server URL
          previewUrl: result.url,
        });

        // Reset the file input to allow uploading another image
        event.target.value = '';
      } else {
        throw new Error('Upload failed');
      }
    } catch (error) {
      error('Lỗi upload', 'Lỗi khi upload ảnh. Vui lòng thử lại.');
      event.target.value = '';
    }
  }
};

// Remove source word
const removeSourceWord = index => {
  const wordToRemove = availableWords.value[index];
  const actualIndex = form.words.findIndex(w => w.id === wordToRemove.id);
  if (actualIndex !== -1) {
    form.words.splice(actualIndex, 1);
  }
};

// Add new group
const addGroup = () => {
  const groupId = `group_${form.groups.length + 1}`;
  form.groups.push({
    id: groupId,
    name: '',
    words: [],
  });
};

// Remove group
const removeGroup = groupIndex => {
  if (form.groups.length > 1) {
    form.groups.splice(groupIndex, 1);
  }
};

// Drag and drop handlers
const onDragStart = (event, word) => {
  event.dataTransfer.setData('application/json', JSON.stringify(word));
};

const onDrop = (event, groupIndex) => {
  event.preventDefault();
  const wordData = JSON.parse(event.dataTransfer.getData('application/json'));

  // Add word to group if not already present
  const existingWord = form.groups[groupIndex].words.find(
    w => (typeof w === 'string' ? w : w.id) === wordData.id
  );
  if (!existingWord) {
    form.groups[groupIndex].words.push(wordData);

    // Remove word from source data
    const sourceIndex = form.words.findIndex(w => w.id === wordData.id);
    if (sourceIndex !== -1) {
      form.words.splice(sourceIndex, 1);
    }
  }
};

// Remove word from group
const removeWordFromGroup = (groupIndex, wordIndex) => {
  const wordToRemove = form.groups[groupIndex].words[wordIndex];
  form.groups[groupIndex].words.splice(wordIndex, 1);

  // Add word back to source data only if it's not already there
  if (typeof wordToRemove === 'object') {
    // Check if word already exists in form.words
    const existsInSource = form.words.some(w => w.id === wordToRemove.id);
    if (!existsInSource) {
      form.words.push(wordToRemove);
    }
  } else {
    // If it's just an ID string, find the word object
    const wordObject = form.words.find(w => w.id === wordToRemove);
    if (wordObject) {
      // Word already exists in form.words, no need to add again
      return;
    }
  }
};

// Helper functions for image handling
const resolveImageUrl = path => {
  if (!path) return '';
  if (path.startsWith('http://') || path.startsWith('https://')) {
    return path;
  }
  if (path.startsWith('/storage/')) {
    return path;
  }
  return `/storage/${path}`;
};

// Submit form
const submitForm = () => {
  isSubmitting.value = true;

  // Clean up empty groups
  form.groups = form.groups.filter(
    group => group.name.trim() !== '' && group.words.length > 0
  );

  // Generate unique IDs for groups if not set
  form.groups.forEach((group, index) => {
    group.id = `group_${index + 1}`;
  });

  // Ensure question_text is not empty
  if (!form.question_text || form.question_text.trim() === '') {
    warning('Thiếu thông tin', 'Vui lòng nhập nội dung câu hỏi');
    isSubmitting.value = false;
    return;
  }

  // Check if all groups are empty (no content)
  const allGroupsEmpty = form.groups.every(group => group.words.length === 0);

  // Only validate source data when all groups are empty
  if (allGroupsEmpty && form.words.length === 0) {
    warning(
      'Thiếu dữ liệu',
      'Vui lòng thêm dữ liệu nguồn hoặc kéo nội dung vào các nhóm'
    );
    isSubmitting.value = false;
    return;
  }

  // Ensure at least one group exists
  if (form.groups.length === 0) {
    warning('Thiếu nhóm', 'Vui lòng tạo ít nhất một nhóm');
    isSubmitting.value = false;
    return;
  }

  // Check if any group has content but is missing name
  const groupsWithContent = form.groups.filter(group => group.words.length > 0);
  const groupsWithoutName = groupsWithContent.filter(
    group => !group.name.trim()
  );

  if (groupsWithoutName.length > 0) {
    warning('Thiếu tên nhóm', 'Vui lòng nhập tên cho các nhóm có nội dung');
    isSubmitting.value = false;
    return;
  }

  // Check if any group has name but no content
  const groupsWithName = form.groups.filter(group => group.name.trim() !== '');
  const groupsWithNameButNoContent = groupsWithName.filter(
    group => group.words.length === 0
  );

  if (groupsWithNameButNoContent.length > 0) {
    warning('Thiếu nội dung nhóm', 'Vui lòng kéo nội dung vào các nhóm đã tạo');
    isSubmitting.value = false;
    return;
  }

  if (props.isEdit) {
    form.put(route('admin.questions.update.matched_group', props.question.id), {
      onFinish: () => {
        isSubmitting.value = false;
      },
    });
  } else {
    form.post(route('admin.questions.store.matched_group'), {
      onFinish: () => {
        isSubmitting.value = false;
      },
    });
  }
};

// Initialize form with existing data if editing
onMounted(() => {
  // Ensure we have at least one group for both edit and create
  if (form.groups.length === 0) {
    form.groups = [
      {
        id: 'group_1',
        name: '',
        words: [],
      },
    ];
  }
});
</script>
