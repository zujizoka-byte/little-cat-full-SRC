<template>
  <AdminLayout>
    <!-- Page Header -->
    <template #header>
      <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Chỉnh sửa câu hỏi</h1>
          <p class="text-sm sm:text-base text-gray-600">Cập nhật thông tin câu hỏi</p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.questions.index')"
            class="px-3 py-2 sm:px-4 sm:py-2 bg-gray-600 text-white text-sm sm:text-base rounded-lg hover:bg-gray-700 transition-colors flex items-center space-x-2"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Quay lại</span>
          </Link>
        </div>
      </div>
    </template>

    <!-- Form -->
    <form @submit.prevent="submitForm" class="space-y-6" enctype="multipart/form-data">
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
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              required
            >
              <option value="text">Văn bản</option>
              <option value="image">Hình ảnh</option>
            </select>
          </div>

          <!-- Question Text (Text) -->
          <div v-if="form.content_type === 'text'" class="lg:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Nội dung câu hỏi <span class="text-red-500">*</span>
            </label>
            <textarea
              v-model="form.question_text"
              rows="4"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Nhập nội dung câu hỏi..."
              required
            ></textarea>
          </div>

          <!-- Question Image (Image) -->
          <div v-else class="lg:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Hình ảnh câu hỏi <span class="text-red-500">*</span>
            </label>
            <div class="space-y-3">
              <input
                type="file"
                accept="image/*"
                @change="onQuestionImageChange"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
              >
              <!-- Show image preview if exists -->
              <div v-if="questionImagePreview" class="mt-2">
                <img :src="questionImagePreview" alt="Question Preview" class="max-w-full h-48 object-contain rounded-lg border border-gray-200">
              </div>
              <!-- Show existing image if editing -->
              <div v-else-if="form.question_text && (isImagePath(form.question_text) || isBase64Image(form.question_text))" class="mt-2">
                <img :src="isBase64Image(form.question_text) ? form.question_text : resolveImageUrl(form.question_text)" alt="Question Image" class="max-w-full h-48 object-contain rounded-lg border border-gray-200">
              </div>
            </div>
          </div>

          <!-- Instruction -->
          <div class="lg:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Hướng dẫn
            </label>
            <textarea
              v-model="form.instruction"
              rows="2"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Nhập hướng dẫn cho câu hỏi..."
            ></textarea>
          </div>

          <!-- Subject -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Môn học <span class="text-red-500">*</span>
            </label>
            <select
              v-model="form.subject_id"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              required
            >
              <option value="">Chọn môn học</option>
              <option v-for="subject in subjects" :key="subject.id" :value="subject.id">
                {{ subject.name }}
              </option>
            </select>
          </div>

          <!-- Grade Level -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Khối lớp <span class="text-red-500">*</span>
            </label>
            <select
              v-model="form.grade_level"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              required
            >
              <option value="">Chọn khối lớp</option>
              <option v-for="(label, value) in gradeLevels" :key="value" :value="value">
                {{ label }}
              </option>
            </select>
          </div>

          <!-- Question Type (Read-only) -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Loại câu hỏi
            </label>
            <input
              :value="questionTypes[form.question_type] || form.question_type"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed"
              readonly
            >
            <input
              v-model="form.question_type"
              type="hidden"
            >
          </div>

          <!-- Level -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Độ khó <span class="text-red-500">*</span>
            </label>
            <select
              v-model="form.level"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              required
            >
              <option value="">Chọn độ khó</option>
              <option v-for="(label, value) in levels" :key="value" :value="value">
                {{ label }}
              </option>
            </select>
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
              required
            >
          </div>
        </div>
      </div>

      <!-- Question Type Specific Form -->
      <div class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Cấu hình câu hỏi</h2>

        <!-- Multiple Choice -->
        <div v-if="form.question_type === 'multiple_choice'">
          <MultipleChoiceForm v-model="form" @update:modelValue="onFormUpdate" />
        </div>

        <!-- True/False -->
        <div v-else-if="form.question_type === 'true_false'">
          <TrueFalseForm v-model="form" />
        </div>

        <!-- Fill Blank -->
        <div v-else-if="form.question_type === 'fill_blank'">
          <FillBlankForm v-model="form" />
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
        <button
          type="submit"
          :disabled="isSubmitting"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 transition-colors flex items-center space-x-2"
        >
          <svg v-if="isSubmitting" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span>{{ isSubmitting ? 'Đang cập nhật...' : 'Cập nhật câu hỏi' }}</span>
        </button>
      </div>
    </form>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import AdminLayout from '@/Components/Layouts/AdminLayout.vue'

// Import form components
import MultipleChoiceForm from '@/Components/Admin/QuestionForms/MultipleChoiceForm.vue'
import TrueFalseForm from '@/Components/Admin/QuestionForms/TrueFalseForm.vue'
import FillBlankForm from '@/Components/Admin/QuestionForms/FillBlankForm.vue'
import MatchingForm from '@/Components/Admin/QuestionForms/MatchingForm.vue'
import SelectNumberForm from '@/Components/Admin/QuestionForms/SelectNumberForm.vue'
import SortNumbersForm from '@/Components/Admin/QuestionForms/SortNumbersForm.vue'
import ComparisonForm from '@/Components/Admin/QuestionForms/ComparisonForm.vue'
import FillSequenceForm from '@/Components/Admin/QuestionForms/FillSequenceForm.vue'
import DragDropForm from '@/Components/Admin/QuestionForms/DragDropForm.vue'
import ImageSelectionForm from '@/Components/Admin/QuestionForms/ImageSelectionForm.vue'
import ClockInteractiveForm from '@/Components/Admin/QuestionForms/ClockInteractiveForm.vue'
import OrderingForm from '@/Components/Admin/QuestionForms/OrderingForm.vue'
import CalculationForm from '@/Components/Admin/QuestionForms/CalculationForm.vue'
import WordProblemForm from '@/Components/Admin/QuestionForms/WordProblemForm.vue'
import InteractiveColoringForm from '@/Components/Admin/QuestionForms/InteractiveColoringForm.vue'

const props = defineProps({
  question: {
    type: Object,
    required: true
  },
  subjects: {
    type: Array,
    default: () => []
  },
  questionTypes: {
    type: Object,
    default: () => ({})
  },
  gradeLevels: {
    type: Object,
    default: () => ({})
  },
  levels: {
    type: Object,
    default: () => ({})
  }
})

// Helper functions
const isImagePath = (content) => {
  if (!content) return false
  const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg']
  return imageExtensions.some(ext => content.toLowerCase().includes(ext))
}

const isBase64Image = (content) => {
  if (!content) return false
  return content.startsWith('data:image/')
}

const resolveImageUrl = (path) => {
  if (!path) return ''
  if (path.startsWith('http://') || path.startsWith('https://')) {
    return path
  }
  return `/storage/${path}`
}

// Form data
const form = reactive({
  question_text: props.question.question_text || '',
  instruction: props.question.instruction || '',
  subject_id: props.question.subject_id || (props.subjects && props.subjects.length > 0 ? props.subjects[0].id : ''),
  grade_level: props.question.grade_level || 'grade_1',
  question_type: props.question.question_type || '',
  content_type: props.question.content_type || (props.question.question_text && isImagePath(props.question.question_text) ? 'image' : 'text'),
  level: props.question.level || 'easy',
  points: props.question.points || 1,
  question_data: props.question.question_data || {},
  correct_answer: props.question.correct_answer || {},
  options: props.question.options || []
})

const isSubmitting = ref(false)
const questionImagePreview = ref(null)

// Handle form updates from child components
const onFormUpdate = (newFormData) => {
  console.log('Edit.vue received form update:', newFormData)
  // Update form with new data
  Object.assign(form, newFormData)
  console.log('Form after update:', form)
}

// Handle question image upload
const onQuestionImageChange = (event) => {
  const file = event.target.files[0]
  console.log('Question image file selected:', file)
  if (file) {
    // Create preview URL
    const reader = new FileReader()
    reader.onload = (e) => {
      const base64Data = e.target.result
      console.log('Question image base64 created, length:', base64Data.length)
      questionImagePreview.value = base64Data
      form.question_text = base64Data // Store base64 data
      console.log('Form question_text updated with base64')
    }
    reader.readAsDataURL(file)
  }
}


// Submit form
const submitForm = () => {
  isSubmitting.value = true

  // Use regular object - base64 data is handled as string
  const formData = {
    ...form,
    correct_answer: Array.isArray(form.correct_answer) ? form.correct_answer : (form.correct_answer ? [form.correct_answer] : []),
    question_data: Array.isArray(form.question_data) ? form.question_data : (form.question_data ? [form.question_data] : {})
  }

  console.log('Submitting form data:', {
    content_type: formData.content_type,
    question_text_length: formData.question_text?.length,
    question_text_preview: formData.question_text?.substring(0, 50) + '...'
  })

  router.put(route('admin.questions.update', props.question.id), formData, {
    onFinish: () => {
      isSubmitting.value = false
    },
    onError: (errors) => {
      console.error('Validation errors:', errors)
      isSubmitting.value = false
    }
  })
}
</script>
