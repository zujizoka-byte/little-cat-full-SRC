<template>
  <form
    @submit.prevent="submitForm"
    class="space-y-6"
    enctype="multipart/form-data"
  >
    <!-- Basic Information -->
    <div class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6">
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông tin cơ bản</h2>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Content Type -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Loại nội dung <span class="text-red-500">*</span>
          </label>
          <select
            v-model="form.content_type"
            @change="onContentTypeChange($event)"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.content_type }"
          >
            <option value="text">Văn bản</option>
            <option value="image">Hình ảnh</option>
          </select>
          <p v-if="errors.content_type" class="mt-1 text-sm text-red-600">
            {{ errors.content_type }}
          </p>
        </div>

        <!-- Question Text (Text) -->
        <div v-if="form.content_type === 'text'" class="lg:col-span-2">
          <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
            <label class="block text-sm font-medium text-gray-700">
              Nội dung câu hỏi <span class="text-red-500">*</span>
            </label>
            <div
              v-if="supportsQuestionAudio && isEdit && questionId"
              class="flex items-center gap-2"
            >
              <span
                v-if="form.question_audio"
                class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 text-xs font-semibold text-green-600"
              >
                Đã có MP3
              </span>
              <button
                type="button"
                :disabled="generatingQuestionAudio || !hasQuestionTextForAudio"
                class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-600 transition-all hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-40"
                title="Nghe thử MP3 hiện có hoặc tạo mới nếu chưa có"
                @click="generateQuestionAudio(false)"
              >
                <ArrowPathIcon
                  v-if="generatingQuestionAudio && !regeneratingQuestionAudio"
                  class="h-4 w-4 animate-spin"
                  aria-hidden="true"
                />
                <SpeakerWaveIcon v-else class="h-4 w-4" aria-hidden="true" />
                <span>{{
                  generatingQuestionAudio && !regeneratingQuestionAudio
                    ? 'Đang tạo...'
                    : 'Nghe thử'
                }}</span>
              </button>
              <button
                v-if="form.question_audio"
                type="button"
                :disabled="generatingQuestionAudio || !hasQuestionTextForAudio"
                class="inline-flex items-center gap-1.5 rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-700 transition-all hover:bg-amber-50 disabled:cursor-not-allowed disabled:opacity-40"
                title="Xóa MP3 cũ và tạo lại từ nội dung câu hỏi"
                @click="generateQuestionAudio(true)"
              >
                <ArrowPathIcon
                  v-if="regeneratingQuestionAudio"
                  class="h-4 w-4 animate-spin"
                  aria-hidden="true"
                />
                <ArrowPathIcon v-else class="h-4 w-4" aria-hidden="true" />
                <span>{{
                  regeneratingQuestionAudio ? 'Đang tạo lại...' : 'Tạo lại'
                }}</span>
              </button>
            </div>
          </div>
          <QuillEditor
            v-model="form.question_text"
            placeholder="Nhập nội dung câu hỏi..."
            height="200px"
            :class="{ 'border-red-500': errors.question_text }"
          />
          <p v-if="errors.question_text" class="mt-1 text-sm text-red-600">
            {{ errors.question_text }}
          </p>
        </div>

        <!-- Question Image (Image) -->
        <div v-else class="lg:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Hình ảnh câu hỏi
            <span
              v-if="!form.question_text || !isImageContent(form.question_text)"
              class="text-red-500"
              >*</span
            >
          </label>
          <div class="space-y-3">
            <div class="flex items-center space-x-3">
              <input
                type="file"
                accept="image/*"
                @change="onQuestionImageChange"
                ref="questionImageInput"
                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                :required="
                  !form.question_text || !isImageContent(form.question_text)
                "
              />
              <button
                type="button"
                @click="clearQuestionImage"
                v-if="form.question_text || questionImagePreview"
                class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm whitespace-nowrap min-w-fit"
              >
                Xóa ảnh
              </button>
            </div>

            <!-- Show image preview if exists -->
            <div v-if="questionImagePreview" class="mt-2">
              <div class="relative inline-block">
                <img
                  :src="questionImagePreview"
                  alt="Question Preview"
                  class="max-w-full h-48 object-contain rounded-lg border border-gray-200"
                />
              </div>
            </div>
            <!-- Show existing image if editing -->
            <div
              v-else-if="
                form.question_text && isImageContent(form.question_text)
              "
              class="mt-2"
            >
              <div class="relative inline-block">
                <img
                  :src="
                    isBase64Image(form.question_text)
                      ? form.question_text
                      : resolveImageUrl(form.question_text)
                  "
                  alt="Question Image"
                  class="max-w-full h-48 object-contain rounded-lg border border-gray-200"
                />
              </div>
            </div>

            <!-- Image requirements -->
            <div class="text-sm text-gray-500">
              <p
                v-if="form.question_text && isImageContent(form.question_text)"
                class="text-blue-600 font-medium"
              >
                ℹ️ Đã có ảnh hiện tại. Để thay đổi, hãy chọn ảnh mới. Để giữ ảnh
                hiện tại, không cần chọn ảnh mới.
              </p>
              <p>• Định dạng hỗ trợ: JPG, PNG, GIF, WebP, SVG</p>
              <p>• Kích thước tối đa: 5MB</p>
              <p>• Tỷ lệ khuyến nghị: 16:9 hoặc 4:3</p>
            </div>
          </div>
        </div>

        <!-- Instruction -->
        <div class="lg:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Hướng dẫn
          </label>
          <QuillEditor
            v-model="form.instruction"
            placeholder="Nhập hướng dẫn cho câu hỏi..."
            height="120px"
          />
        </div>

        <!-- Subject -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Môn học <span class="text-red-500">*</span>
          </label>
          <select
            v-model="form.subject_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.subject_id }"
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
          <p v-if="errors.subject_id" class="mt-1 text-sm text-red-600">
            {{ errors.subject_id }}
          </p>
        </div>

        <!-- Grade Level -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Khối lớp <span class="text-red-500">*</span>
          </label>
          <select
            v-model="form.grade_level"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.grade_level }"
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
          <p v-if="errors.grade_level" class="mt-1 text-sm text-red-600">
            {{ errors.grade_level }}
          </p>
        </div>

        <!-- Points -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Điểm số <span class="text-red-500">*</span>
          </label>
          <input
            v-model.number="form.points"
            type="number"
            min="1"
            max="100"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.points }"
          />
          <p v-if="errors.points" class="mt-1 text-sm text-red-600">
            {{ errors.points }}
          </p>
        </div>

        <!-- Level -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Độ khó <span class="text-red-500">*</span>
          </label>
          <select
            v-model="form.level"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.level }"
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
          <p v-if="errors.level" class="mt-1 text-sm text-red-600">
            {{ errors.level }}
          </p>
        </div>

        <!-- Question Type -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Loại câu hỏi <span class="text-red-500">*</span>
          </label>
          <select
            v-model="form.question_type"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            :class="{ 'border-red-500': errors.question_type }"
          >
            <option value="">Chọn loại câu hỏi</option>
            <option
              v-for="(label, value) in questionTypes"
              :key="value"
              :value="value"
            >
              {{ label }}
            </option>
          </select>
          <p v-if="errors.question_type" class="mt-1 text-sm text-red-600">
            {{ errors.question_type }}
          </p>
        </div>

        <!-- Quiz Selection -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Bài thi
          </label>
          <select
            v-model="form.quiz_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Chọn bài thi (tùy chọn)</option>
            <option v-for="quiz in quizzes" :key="quiz.id" :value="quiz.id">
              {{ quiz.title }}
            </option>
          </select>
        </div>
      </div>
    </div>

    <!-- Question Type Specific Form -->
    <div class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6">
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Cấu hình câu hỏi</h2>

      <!-- Multiple Choice -->
      <div v-if="form.question_type === 'multiple_choice'">
        <MultipleChoiceForm v-model="form" @update:modelValue="onFormUpdate" />
        <p v-if="errors.options" class="mt-2 text-sm text-red-600">
          {{ errors.options }}
        </p>
      </div>

      <!-- True/False -->
      <div v-else-if="form.question_type === 'true_false'">
        <TrueFalseForm v-model="form" />
      </div>

      <!-- Fill Blank -->
      <div v-else-if="form.question_type === 'fill_blank'">
        <FillBlankForm v-model="form" @update:modelValue="onFormUpdate" />
      </div>

      <!-- Matching -->
      <div v-else-if="form.question_type === 'matching'">
        <MatchingForm v-model="form" />
      </div>

      <!-- Select Number -->
      <div v-else-if="form.question_type === 'select_number'">
        <SelectNumberForm v-model="form" />
      </div>

      <!-- Sort Numbers -->
      <div v-else-if="form.question_type === 'sort_numbers'">
        <SortNumbersForm v-model="form" />
      </div>

      <!-- Comparison -->
      <div v-else-if="form.question_type === 'comparison'">
        <ComparisonForm v-model="form" />
      </div>

      <!-- Fill Sequence -->
      <div v-else-if="form.question_type === 'fill_sequence'">
        <FillSequenceForm v-model="form" />
      </div>

      <!-- Drag Drop -->
      <div v-else-if="form.question_type === 'drag_drop'">
        <DragDropForm v-model="form" />
      </div>

      <!-- Image Selection -->
      <div v-else-if="form.question_type === 'image_selection'">
        <ImageSelectionForm v-model="form" />
      </div>

      <!-- Clock Interactive -->
      <div v-else-if="form.question_type === 'clock_interactive'">
        <ClockInteractiveForm v-model="form" />
      </div>

      <!-- Ordering -->
      <div v-else-if="form.question_type === 'ordering'">
        <OrderingForm v-model="form" />
      </div>

      <!-- Calculation -->
      <div v-else-if="form.question_type === 'calculation'">
        <CalculationForm v-model="form" />
      </div>

      <!-- Word Problem -->
      <div v-else-if="form.question_type === 'word_problem'">
        <WordProblemForm v-model="form" />
      </div>

      <!-- Interactive Coloring -->
      <div v-else-if="form.question_type === 'interactive_coloring'">
        <InteractiveColoringForm v-model="form" />
      </div>

      <!-- Default message -->
      <div v-else class="text-center py-8 text-gray-500">
        <p>Vui lòng chọn loại câu hỏi để hiển thị form cấu hình</p>
      </div>
    </div>

    <!-- Submit Buttons -->
    <div class="flex justify-end space-x-3">
      <Link
        :href="route('admin.questions.index')"
        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
      >
        Hủy
      </Link>
      <!-- Preview question -->
      <button
        type="button"
        @click="previewQuestion"
        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2"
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
            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
          ></path>
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
          ></path>
        </svg>
        <span>Xem trước</span>
      </button>
      <button
        type="submit"
        :disabled="isSubmitting"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 transition-colors flex items-center space-x-2"
      >
        <svg
          v-if="isSubmitting"
          class="animate-spin w-4 h-4"
          fill="none"
          viewBox="0 0 24 24"
        >
          <circle
            class="opacity-25"
            cx="12"
            cy="12"
            r="10"
            stroke="currentColor"
            stroke-width="4"
          ></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
        <span>{{ isSubmitting ? submitText : buttonText }}</span>
      </button>
    </div>
  </form>
</template>

<script setup>
import { ref, reactive, computed, onBeforeUnmount } from 'vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import axios from 'axios';
import { ArrowPathIcon, SpeakerWaveIcon } from '@heroicons/vue/24/solid';

// Import form components
import MultipleChoiceForm from '@/Components/Admin/QuestionForms/MultipleChoiceForm.vue';
import TrueFalseForm from '@/Components/Admin/QuestionForms/TrueFalseForm.vue';
import FillBlankForm from '@/Components/Admin/QuestionForms/FillBlankForm.vue';
import MatchingForm from '@/Components/Admin/QuestionForms/MatchingForm.vue';
import SelectNumberForm from '@/Components/Admin/QuestionForms/SelectNumberForm.vue';
import SortNumbersForm from '@/Components/Admin/QuestionForms/SortNumbersForm.vue';
import ComparisonForm from '@/Components/Admin/QuestionForms/ComparisonForm.vue';
import FillSequenceForm from '@/Components/Admin/QuestionForms/FillSequenceForm.vue';
import DragDropForm from '@/Components/Admin/QuestionForms/DragDropForm.vue';
import ImageSelectionForm from '@/Components/Admin/QuestionForms/ImageSelectionForm.vue';
import ClockInteractiveForm from '@/Components/Admin/QuestionForms/ClockInteractiveForm.vue';
import OrderingForm from '@/Components/Admin/QuestionForms/OrderingForm.vue';
import CalculationForm from '@/Components/Admin/QuestionForms/CalculationForm.vue';
import WordProblemForm from '@/Components/Admin/QuestionForms/WordProblemForm.vue';
import InteractiveColoringForm from '@/Components/Admin/QuestionForms/InteractiveColoringForm.vue';
import QuillEditor from '@/Components/QuillEditor.vue';
import { useAlert } from '@/composables/useAlert.js';

const { error, notice } = useAlert();

const props = defineProps({
  subjects: {
    type: Array,
    default: () => [],
  },
  quizzes: {
    type: Array,
    default: () => [],
  },
  questionTypes: {
    type: Object,
    default: () => ({}),
  },
  gradeLevels: {
    type: Object,
    default: () => ({}),
  },
  levels: {
    type: Object,
    default: () => ({}),
  },
  initialForm: {
    type: Object,
    default: () => ({}),
  },
  isEdit: {
    type: Boolean,
    default: false,
  },
  questionId: {
    type: [String, Number],
    default: null,
  },
  buttonText: {
    type: String,
    default: 'Tạo câu hỏi',
  },
  submitText: {
    type: String,
    default: 'Đang tạo...',
  },
  errors: {
    type: Object,
    default: () => ({}),
  },
  isSubmitting: {
    type: Boolean,
    default: false,
  },
  supportsQuestionAudio: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['submit']);

// Helper functions
const isImagePath = content => {
  if (!content) return false;
  const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg'];
  return imageExtensions.some(ext => content.toLowerCase().includes(ext));
};

const isBase64Image = content => {
  if (!content) return false;
  return content.startsWith('data:image/');
};

// Check if content is an image (either path or base64)
const isImageContent = content => {
  return isImagePath(content) || isBase64Image(content);
};

const resolveImageUrl = path => {
  if (!path) return '';
  if (path.startsWith('http://') || path.startsWith('https://')) {
    return path;
  }
  return `/storage/${path}`;
};

// Form data
const form = reactive({
  question_text: props.initialForm.question_text || '',
  instruction: props.initialForm.instruction || '',
  subject_id:
    props.initialForm.subject_id ||
    (props.subjects && props.subjects.length > 0 ? props.subjects[0].id : ''),
  grade_level: props.initialForm.grade_level || 'grade_1',
  question_type: props.initialForm.question_type || '',
  content_type:
    props.initialForm.content_type ||
    (props.initialForm.question_text &&
    isImagePath(props.initialForm.question_text)
      ? 'image'
      : 'text'),
  level: props.initialForm.level || 'easy',
  points: props.initialForm.points || 1,
  quiz_id: props.initialForm.quiz_id || '',
  question_data: props.initialForm.question_data || {},
  correct_answer: props.initialForm.correct_answer || {},
  options: props.initialForm.options || [],
  removed_option_ids: [],
  question_audio: props.initialForm.question_audio || '',
});

const generatingQuestionAudio = ref(false);
const regeneratingQuestionAudio = ref(false);
/** @type {HTMLAudioElement|null} */
let previewQuestionAudioEl = null;

const hasQuestionTextForAudio = computed(() => {
  const text = String(form.question_text ?? '')
    .replace(/<[^>]*>/g, ' ')
    .replace(/&nbsp;/gi, ' ')
    .trim();
  return text.length > 0 && text !== '<p><br></p>';
});

function stopPreviewQuestionAudio() {
  if (previewQuestionAudioEl) {
    previewQuestionAudioEl.pause();
    previewQuestionAudioEl.currentTime = 0;
    previewQuestionAudioEl = null;
  }
}

async function generateQuestionAudio(forceRegenerate = false) {
  if (
    !props.questionId ||
    generatingQuestionAudio.value ||
    !hasQuestionTextForAudio.value
  ) {
    return;
  }

  stopPreviewQuestionAudio();

  if (!forceRegenerate && form.question_audio) {
    previewQuestionAudioEl = new Audio(form.question_audio);
    previewQuestionAudioEl.play().catch(() => {
      error('Lỗi phát audio', 'Không thể phát file MP3.', true);
    });
    return;
  }

  generatingQuestionAudio.value = true;
  regeneratingQuestionAudio.value = forceRegenerate;

  try {
    const { data } = await axios.post(
      route('admin.questions.generate-audio', props.questionId),
      {
        question_text: form.question_text,
        force_regenerate: forceRegenerate,
      }
    );

    if (!data?.question_audio) {
      throw new Error('Không nhận được URL audio.');
    }

    form.question_audio = data.question_audio;
    previewQuestionAudioEl = new Audio(data.question_audio);
    await previewQuestionAudioEl.play();
    notice(
      forceRegenerate
        ? 'Đã xóa MP3 cũ và tạo lại file mới.'
        : 'Đã tạo và lưu file MP3 cho câu hỏi.'
    );
  } catch (err) {
    error(
      'Lỗi tạo audio',
      err?.response?.data?.error || err?.message || 'Không thể tạo audio.',
      true
    );
  } finally {
    generatingQuestionAudio.value = false;
    regeneratingQuestionAudio.value = false;
  }
}

onBeforeUnmount(() => {
  stopPreviewQuestionAudio();
});

const questionImagePreview = ref(null);
const questionImageInput = ref(null);

// Handle form updates from child components
const onFormUpdate = newFormData => {
  console.log('Form.vue onFormUpdate received:', newFormData);
  // Update form with new data
  Object.assign(form, newFormData);
};

// Handle content type change
const onContentTypeChange = event => {
  const contentType = event.target.value;
  // Update the form content type
  form.content_type = contentType;
};

// Handle question image upload
const onQuestionImageChange = event => {
  const file = event.target.files[0];

  if (file) {
    // Validate file size (5MB max)
    const maxSize = 5 * 1024 * 1024; // 5MB
    if (file.size > maxSize) {
      alert('Kích thước file quá lớn. Vui lòng chọn file nhỏ hơn 5MB.');
      event.target.value = ''; // Clear the input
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
      event.target.value = ''; // Clear the input
      return;
    }

    // Create preview URL
    const reader = new FileReader();
    reader.onload = e => {
      const base64Data = e.target.result;
      questionImagePreview.value = base64Data;
      form.question_text = base64Data; // Store base64 data
    };
    reader.onerror = () => {
      alert('Lỗi khi đọc file. Vui lòng thử lại.');
      event.target.value = ''; // Clear the input
    };
    reader.readAsDataURL(file);
  }
};

// Clear question image
const clearQuestionImage = () => {
  form.question_text = '';
  questionImagePreview.value = null;
  if (questionImageInput.value) {
    questionImageInput.value.value = '';
  }
};

// Preview question
const previewQuestion = () => {
  if (!form.quiz_id) {
    error('Vui lòng chọn bài thi để xem trước câu hỏi.');
    return;
  }

  const questionId = props.questionId || 'preview';
  // Redirect to quiz show with param_question_id
  const previewUrl =
    route('quizzes.show', form.quiz_id) + `?param_question_id=${questionId}`;
  window.open(previewUrl, '_blank');
};

// Submit form
const submitForm = () => {
  // Validate required fields based on content type
  if (form.content_type === 'image') {
    // For image content type, check if there's either a new image or existing image
    const hasNewImage = questionImagePreview.value;
    const hasExistingImage =
      form.question_text && isImageContent(form.question_text);

    if (!hasNewImage && !hasExistingImage) {
      alert('Vui lòng chọn hình ảnh cho câu hỏi.');
      return;
    }
  }

  if (
    form.content_type === 'text' &&
    (!form.question_text ||
      form.question_text.trim() === '' ||
      form.question_text === '<p><br></p>')
  ) {
    alert('Vui lòng nhập nội dung câu hỏi.');
    return;
  }

  // Use regular object - base64 data is handled as string
  const formData = {
    ...form,
    correct_answer: Array.isArray(form.correct_answer)
      ? form.correct_answer
      : form.correct_answer
        ? [form.correct_answer]
        : [],
    question_data: Array.isArray(form.question_data)
      ? form.question_data
      : form.question_data
        ? [form.question_data]
        : {},
  };

  console.log('Form.vue submitForm - final formData:', formData);
  console.log('Form.vue submitForm - options:', formData.options);
  console.log(
    'Form.vue submitForm - removed_option_ids:',
    formData.removed_option_ids
  );

  // Emit the submit event with form data
  emit('submit', formData);
};
</script>
