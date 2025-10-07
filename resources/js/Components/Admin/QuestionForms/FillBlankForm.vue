<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Đáp án điền chỗ trống</h3>

    <!-- Preview câu hỏi với chỗ trống -->
    <div class="p-4 bg-gray-50 rounded-lg">
      <h4 class="text-sm font-medium text-gray-700 mb-2">Xem trước câu hỏi:</h4>
      <div class="text-gray-800" v-html="previewText"></div>
    </div>

    <div class="space-y-3">
      <div
        v-for="(answer, index) in localAnswers"
        :key="index"
        class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg"
      >
        <span class="text-sm font-medium text-gray-600 w-20"
          >Đáp án số {{ index + 1 }}:</span
        >

        <input
          v-model="answer.value"
          type="text"
          :placeholder="`Đáp án cho chỗ trống ${index + 1}`"
          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <button
          type="button"
          @click="removeAnswer(index)"
          class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
          :disabled="
            localAnswers.length <= 1 || localAnswers.length <= blankCount
          "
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
      @click="addAnswer"
      :disabled="localAnswers.length >= blankCount"
      class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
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
      <span>Thêm đáp án</span>
    </button>

    <div class="mt-4 p-3 bg-blue-50 rounded-lg">
      <p class="text-sm text-blue-800">
        <strong>Lưu ý:</strong> Trong nội dung câu hỏi, hãy sử dụng dấu
        <code class="bg-blue-100 px-1 rounded">___</code> để đánh dấu chỗ trống
        cần điền. Số lượng đáp án sẽ tự động khớp với số chỗ trống trong câu
        hỏi.
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, computed } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['update:modelValue']);

const localAnswers = ref([{ value: '', id: null }]);

// Track removed option IDs
const removedOptionIds = ref([]);

// Đếm số chỗ trống trong câu hỏi
const blankCount = computed(() => {
  if (!props.modelValue.question_text) return 0;
  const matches = props.modelValue.question_text.match(/___/g);
  return matches ? matches.length : 0;
});

// Initialize with existing options hoặc tạo mới theo số chỗ trống
if (props.modelValue.options && props.modelValue.options.length > 0) {
  localAnswers.value = props.modelValue.options.map(option => ({
    value: option.content || '',
    id: option.id || null,
  }));
} else {
  // Khởi tạo với số lượng chỗ trống
  const count = blankCount.value || 1;
  localAnswers.value = new Array(count)
    .fill(null)
    .map(() => ({ value: '', id: null }));
}

// Initialize removed_option_ids from props
if (props.modelValue.removed_option_ids) {
  removedOptionIds.value = [...props.modelValue.removed_option_ids];
}

// Tạo preview text với chỗ trống được đánh số
const previewText = computed(() => {
  if (!props.modelValue.question_text) return 'Chưa có nội dung câu hỏi';

  let text = props.modelValue.question_text;
  let blankCount = 0;

  // Thay thế ___ bằng input field được đánh số
  text = text.replace(/___/g, () => {
    blankCount++;
    return `<span class="inline-block mx-1 px-2 py-1 bg-blue-100 border border-blue-300 rounded text-blue-800 font-medium">[${blankCount}]</span>`;
  });

  return text;
});

// Watch for changes in question_text để tự động cập nhật số lượng options
watch(
  () => props.modelValue.question_text,
  newText => {
    const newBlankCount = newText ? (newText.match(/___/g) || []).length : 0;
    const currentCount = localAnswers.value.length;

    if (newBlankCount !== currentCount) {
      if (newBlankCount > currentCount) {
        // Thêm options mới
        for (let i = currentCount; i < newBlankCount; i++) {
          localAnswers.value.push({ value: '', id: null });
        }
      } else if (newBlankCount < currentCount) {
        // Xóa options thừa - cần lưu ID của options bị xóa
        const optionsToRemove = localAnswers.value.slice(newBlankCount);
        optionsToRemove.forEach(option => {
          if (option.id) {
            removedOptionIds.value.push(option.id);
          }
        });
        localAnswers.value = localAnswers.value.slice(0, newBlankCount);
      }
    }
  }
);

// Watch for changes and emit
watch(
  [localAnswers, removedOptionIds],
  ([newAnswers, removedIds]) => {
    // Tạo options từ localAnswers
    const options = newAnswers
      .map((answer, index) => ({
        id: answer.id,
        content: answer.value,
        order_index: index,
        is_correct: true,
        option_type: 'text',
      }))
      .filter(option => option.content.trim() !== '');

    console.log('FillBlankForm emitting:', {
      options: options,
      removed_option_ids: removedIds,
    });

    emit('update:modelValue', {
      ...props.modelValue,
      options: options,
      removed_option_ids: removedIds,
    });
  },
  { deep: true }
);

const addAnswer = () => {
  if (localAnswers.value.length < blankCount.value) {
    localAnswers.value.push({ value: '', id: null });
  }
};

const removeAnswer = index => {
  if (
    localAnswers.value.length > 1 &&
    localAnswers.value.length > blankCount.value
  ) {
    const answerToRemove = localAnswers.value[index];
    // If the answer has an ID (existing option), add it to removed list
    if (answerToRemove.id) {
      removedOptionIds.value.push(answerToRemove.id);
    }
    localAnswers.value.splice(index, 1);
  }
};
</script>
