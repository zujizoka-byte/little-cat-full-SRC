<template>
  <div class="shrink-0">
    <button
      type="button"
      :class="buttonClass"
      title="Báo cáo lỗi"
      :aria-label="compact ? 'Báo cáo lỗi' : undefined"
      @click="showBugReportModal = true"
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
          d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
        />
      </svg>
      <span v-if="!compact" class="text-sm font-medium">Báo lỗi</span>
    </button>
    <BugReportModal
      :show="showBugReportModal"
      :course-id="courseId"
      :lesson-id="lesson.id"
      :question-id="questionId"
      :screen-url="currentPageUrl"
      :course-name="courseName"
      :lesson-name="lessonName"
      @close="showBugReportModal = false"
      @submitted="onSubmitted"
    />
  </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import BugReportModal from '@/Components/BugReportModal.vue';

const props = defineProps({
  course: {
    type: Object,
    required: true,
  },
  lesson: {
    type: Object,
    required: true,
  },
  /** Nút chỉ icon (ví dụ góc màn hình lồng tiếng mobile) */
  compact: {
    type: Boolean,
    default: false,
  },
  /** dùng với lớp absolute bên ngoài — để tách pointer-events nếu cần */
  questionId: {
    type: [Number, String],
    default: null,
  },
});

const emit = defineEmits(['submitted']);

const showBugReportModal = ref(false);

const onSubmitted = payload => {
  showBugReportModal.value = false;
  emit('submitted', payload);
};

const courseId = computed(
  () => props.lesson?.course_id || props.course?.id || ''
);

const courseName = computed(() => props.course?.name || 'Khóa học hiện tại');
const lessonName = computed(() => props.lesson?.name || 'Bài học hiện tại');

const currentPageUrl = computed(() => {
  if (typeof window !== 'undefined') {
    return window.location.href;
  }
  return '';
});

const buttonClass = computed(() => {
  if (props.compact) {
    return 'inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/95 text-red-500 shadow-md ring-1 ring-gray-200/80 transition hover:bg-red-50 hover:text-red-600';
  }
  return 'shrink-0 inline-flex items-center justify-center gap-1.5 rounded-lg px-3 py-2 text-red-500 transition-colors hover:bg-red-50 hover:text-red-600';
});
</script>
