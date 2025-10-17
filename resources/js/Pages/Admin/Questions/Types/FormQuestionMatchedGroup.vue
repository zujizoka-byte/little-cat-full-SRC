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

      <!-- Content Type -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Loại nội dung <span class="text-red-500">*</span>
        </label>
        <div class="flex space-x-4">
          <label class="flex items-center">
            <input
              v-model="form.content_type"
              type="radio"
              value="text"
              class="mr-2"
            />
            Văn bản
          </label>
          <label class="flex items-center">
            <input
              v-model="form.content_type"
              type="radio"
              value="image"
              class="mr-2"
            />
            Hình ảnh
          </label>
        </div>
        <div v-if="errors.content_type" class="text-red-500 text-sm mt-1">
          {{ errors.content_type }}
        </div>
      </div>

      <!-- Question Text -->
      <div>
        <label
          for="question_text"
          class="block text-sm font-medium text-gray-700 mb-2"
        >
          Nội dung câu hỏi <span class="text-red-500">*</span>
        </label>
        <textarea
          id="question_text"
          v-model="form.question_text"
          rows="3"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          placeholder="Nhập nội dung câu hỏi..."
          required
        ></textarea>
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

      <!-- Words Section -->
      <div class="border-t pt-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">
            Danh sách từ <span class="text-red-500">*</span>
          </h3>
          <button
            type="button"
            @click="addWord"
            class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
          >
            Thêm từ
          </button>
        </div>

        <!-- Bulk Input Option -->
        <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Nhập nhiều từ cùng lúc (phân cách bằng dấu "/")
          </label>
          <div class="flex space-x-2">
            <input
              v-model="bulkWordsInput"
              type="text"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              placeholder="Ví dụ: lên/ nến/ ngon/ ngăn/ kem/ sân/ mận/ tên/ bận/ dặn/ nhận/ nhện/ giọt/ chin/ mặn/ lặn"
              @keyup.enter="processBulkWords"
            />
            <button
              type="button"
              @click="processBulkWords"
              class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors"
            >
              Thêm tất cả
            </button>
          </div>
          <p class="text-xs text-gray-500 mt-1">
            Nhập các từ phân cách bằng dấu "/", hệ thống sẽ tự động tách và thêm
            vào danh sách
          </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <div
            v-for="(word, index) in form.words"
            :key="index"
            class="flex items-center space-x-2"
          >
            <input
              v-model="form.words[index]"
              type="text"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              placeholder="Nhập từ..."
              required
            />
            <button
              type="button"
              @click="removeWord(index)"
              class="p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors flex items-center justify-center"
              title="Xóa từ"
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
        </div>

        <div v-if="errors.words" class="text-red-500 text-sm mt-1">
          {{ errors.words }}
        </div>
      </div>

      <!-- Groups Section -->
      <div class="border-t pt-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">
            Nhóm từ <span class="text-red-500">*</span>
          </h3>
          <button
            type="button"
            @click="addGroup"
            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors"
          >
            Thêm nhóm
          </button>
        </div>

        <div class="space-y-4">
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
                  Từ trong nhóm <span class="text-red-500">*</span>
                </label>
                <div class="flex flex-wrap gap-2">
                  <div
                    v-for="(word, wordIndex) in group.words"
                    :key="wordIndex"
                    class="flex items-center space-x-1"
                  >
                    <select
                      v-model="group.words[wordIndex]"
                      class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 min-w-40"
                      required
                    >
                      <option value="">Chọn từ</option>
                      <option
                        v-for="availableWord in form.words"
                        :key="availableWord"
                        :value="availableWord"
                      >
                        {{ availableWord }}
                      </option>
                    </select>
                    <button
                      type="button"
                      @click="removeWordFromGroup(groupIndex, wordIndex)"
                      class="p-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors flex items-center justify-center"
                      title="Xóa từ khỏi nhóm"
                    >
                      <svg
                        class="w-2.5 h-2.5"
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
                  <button
                    type="button"
                    @click="addWordToGroup(groupIndex)"
                    class="px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
                  >
                    + Thêm từ
                  </button>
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
import { ref, reactive, computed, onMounted } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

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
const bulkWordsInput = ref('');

// Initialize form data
const form = useForm({
  subject_id: props.question?.subject_id || '',
  quiz_id: props.question?.quiz_id || '',
  question_text: props.question?.question_text || '',
  instruction: props.question?.instruction || '',
  content_type: props.question?.content_type || 'text',
  words: props.question?.question_data?.words || [''],
  groups: props.question?.question_data?.groups || [
    {
      id: 'group_1',
      name: '',
      words: [''],
    },
  ],
  points: props.question?.points || 1,
  order_index: props.question?.order_index || 1,
  level: props.question?.level || 'easy',
  grade_level: props.question?.grade_level || 'grade_1',
});

// Process bulk words input
const processBulkWords = () => {
  if (!bulkWordsInput.value.trim()) {
    return;
  }

  // Split by "/" and clean up each word
  const newWords = bulkWordsInput.value
    .split('/')
    .map(word => word.trim())
    .filter(word => word !== '');

  if (newWords.length > 0) {
    // Remove empty words from current list
    const existingWords = form.words.filter(word => word.trim() !== '');

    // Add new words, avoiding duplicates
    newWords.forEach(word => {
      if (!existingWords.includes(word)) {
        existingWords.push(word);
      }
    });

    // Update form words
    form.words = existingWords;

    // Clear bulk input
    bulkWordsInput.value = '';
  }
};

// Add word to words array
const addWord = () => {
  form.words.push('');
};

// Remove word from words array
const removeWord = index => {
  if (form.words.length > 1) {
    form.words.splice(index, 1);
  }
};

// Add new group
const addGroup = () => {
  const groupId = `group_${Date.now()}`;
  form.groups.push({
    id: groupId,
    name: '',
    words: [''],
  });
};

// Remove group
const removeGroup = groupIndex => {
  if (form.groups.length > 1) {
    form.groups.splice(groupIndex, 1);
  }
};

// Add word to specific group
const addWordToGroup = groupIndex => {
  form.groups[groupIndex].words.push('');
};

// Remove word from specific group
const removeWordFromGroup = (groupIndex, wordIndex) => {
  if (form.groups[groupIndex].words.length > 1) {
    form.groups[groupIndex].words.splice(wordIndex, 1);
  }
};

// Submit form
const submitForm = () => {
  isSubmitting.value = true;

  // Clean up empty words and groups
  form.words = form.words.filter(word => word.trim() !== '');
  form.groups = form.groups.filter(group => group.name.trim() !== '');

  // Clean up empty words in groups
  form.groups.forEach(group => {
    group.words = group.words.filter(word => word.trim() !== '');
  });

  // Generate unique IDs for groups if not set
  form.groups.forEach((group, index) => {
    if (!group.id || group.id === '') {
      group.id = `group_${index + 1}`;
    }
  });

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
  if (props.isEdit && props.question) {
    // Ensure we have at least one word and one group
    if (form.words.length === 0) {
      form.words = ['', ''];
    }
    if (form.groups.length === 0) {
      form.groups = [
        {
          id: 'group_1',
          name: '',
          words: [''],
        },
      ];
    }
  }
});
</script>
