<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <!-- Left side -->
          <div class="flex items-center space-x-4">
            <button
              @click="$router.back()"
              class="p-2 hover:bg-gray-100 rounded-lg"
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
                  d="M15 19l-7-7 7-7"
                />
              </svg>
            </button>
            <QuestionType v-model="questionForm.question_type" />
          </div>

          <!-- Right side -->
          <div class="flex items-center space-x-3">
            <QuestionSetting v-model:points="questionForm.points" />
            <button
              @click="saveQuestion"
              class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium"
            >
              💾 Save question
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="rounded-2xl">
        <RichTextEditor
          v-model="questionForm.question_text"
          placeholder="Nội dung yêu cầu"
        />

        <!-- Resource Data Question -->
        <ResourceDataQuestion
          v-if="answerBuilderComponent"
          v-model="resourceItems"
          @add-item="handleAddItemToResource"
        />

        <!-- Question Type Builder -->
        <component
          v-if="answerBuilderComponent"
          :is="answerBuilderComponent"
          v-model="answerBuilderData"
          :resource-items="resourceItems"
          @remove-from-resource="handleRemoveFromResource"
          @return-to-resource="handleReturnToResource"
        />

        <pre>
          {{ questionForm }}
        </pre>
      </div>
    </div>

    <!-- Help Button -->
    <div class="fixed bottom-6 right-6">
      <button
        class="bg-blue-600 text-white w-12 h-12 rounded-full shadow-lg hover:bg-blue-700 flex items-center justify-center"
      >
        <svg
          class="w-6 h-6"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, markRaw, watch, onMounted } from 'vue';
import QuestionType from './QuestionType.vue';
import QuestionSetting from './QuestionSetting.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import ResourceDataQuestion from './ResourceDataQuestion.vue';
import MatchGroupAnswerBuilder from '../QuestionTypeBuilder/MatchGroupAnswerBuilder.vue';
import { useQuestionSerializer } from '@/composables/useQuestionSerializer.js';

const props = defineProps({
  question: {
    type: Object,
    default: () => ({
      question_type: '',
      question_text: '',
      instruction: '',
      content_type: '',
      level: 'easy',
      grade_level: 'grade_1',
      points: null,
      question_data: {},
      correct_answer: {},
      removed_option_ids: [],
    }),
  },
});

const questionForm = ref(props.question);

// Reactive data
const timeLimit = ref(1.5);
const resourceItems = ref(props.question.resource_items || []);
const answerBuilderData = ref([]);

// Answer builder component mapping
const answerBuilderComponents = {
  matched_group: markRaw(MatchGroupAnswerBuilder),
};

// Get the appropriate answer builder component based on question type
const answerBuilderComponent = computed(() => {
  return answerBuilderComponents[questionForm.value.question_type] || null;
});

// Initialize question serializer
const questionSerializer = useQuestionSerializer(
  computed(() => questionForm.value.question_type)
);

// Initialize data when editing (when question prop has existing data)
const initializeFromQuestionData = () => {
  const questionData = questionForm.value.question_data;
  const correctAnswer = questionForm.value.correct_answer;

  // Sử dụng serializer để initialize data
  const deserialized = questionSerializer.initializeFromQuestionData(
    questionData,
    correctAnswer || {}
  );

  if (deserialized) {
    // Initialize resourceItems and answerBuilderData from deserialized data
    resourceItems.value = deserialized.resourceItems || [];
    answerBuilderData.value = deserialized.answerBuilderData || [];
  }
};

// Initialize on mount if editing
onMounted(() => {
  initializeFromQuestionData();
});

// Also watch for changes in question prop (when navigating to edit page)
watch(
  () => [
    props.question?.question_type,
    props.question?.question_data,
    props.question?.correct_answer,
  ],
  ([questionType, questionData, correctAnswer]) => {
    // Update questionForm if props changed
    if (questionType && questionType !== questionForm.value.question_type) {
      questionForm.value.question_type = questionType;
    }
    if (questionData && questionData !== questionForm.value.question_data) {
      questionForm.value.question_data = questionData;
    }
    if (correctAnswer && correctAnswer !== questionForm.value.correct_answer) {
      questionForm.value.correct_answer = correctAnswer;
    }

    // Re-initialize if we have all required data
    if (questionType && questionData) {
      // Use setTimeout to ensure questionSerializer is ready
      setTimeout(() => {
        initializeFromQuestionData();
      }, 0);
    }
  },
  { immediate: false, deep: true }
);

// Watch question_type changes và init structure
watch(
  () => questionForm.value.question_type,
  (newType, oldType) => {
    // Chỉ init khi chọn question type mới (không phải lúc mount với empty)
    if (newType && newType !== oldType) {
      const initialStructure = questionSerializer.getInitialStructure();
      if (initialStructure) {
        questionForm.value.question_data = initialStructure.question_data;
        questionForm.value.correct_answer = initialStructure.correct_answer;

        // Reset resourceItems và answerBuilderData khi đổi question type
        resourceItems.value = [];
        answerBuilderData.value = [];
      }
    }
  }
);

// Watch resourceItems để sync vào question_data.words
// Logic sync được handle bởi serializer của từng question type
watch(
  resourceItems,
  newItems => {
    if (
      questionForm.value.question_type &&
      questionForm.value.question_data &&
      typeof questionForm.value.question_data === 'object' &&
      questionSerializer.hasSerializer.value
    ) {
      // Gọi serializer để sync resourceItems
      questionSerializer.syncResourceItems(
        newItems,
        questionForm.value.question_data
      );
    }
  },
  { deep: true }
);

// Logic sync được handle bởi serializer của từng question type
watch(
  answerBuilderData,
  newGroups => {
    // Chỉ sync khi đã có question type và structure đã được init
    if (
      questionForm.value.question_type &&
      questionForm.value.question_data &&
      typeof questionForm.value.question_data === 'object' &&
      questionForm.value.correct_answer &&
      typeof questionForm.value.correct_answer === 'object' &&
      questionSerializer.hasSerializer.value
    ) {
      // Gọi serializer để sync answerBuilderData (groups)
      questionSerializer.syncAnswerBuilderData(
        newGroups,
        questionForm.value.question_data,
        questionForm.value.correct_answer,
        resourceItems.value
      );
    }
  },
  { deep: true }
);

const saveQuestion = () => {
  // TODO: Gửi data lên server để lưu
  console.log('Question Form Data:', questionForm.value);
  // Ví dụ: axios.post('/api/questions', questionForm.value)
};

// Handle removing item from resourceItems when dropped into answer builder
// This ensures item only exists in B, not in A
const handleRemoveFromResource = itemId => {
  // Filter creates a new array, which triggers reactivity automatically
  resourceItems.value = resourceItems.value.filter(item => item.id !== itemId);
};

// Handle returning item to resourceItems when removed from group or dropped back
const handleReturnToResource = item => {
  // Check if item already exists in resourceItems
  const existingItem = resourceItems.value.find(r => r.id === item.id);

  if (!existingItem) {
    resourceItems.value = [...resourceItems.value, item];
  }
};

const handleAddItemToResource = data => {
  if (answerBuilderData.value && Array.isArray(answerBuilderData.value)) {
    // If groupIndex and itemIndex are provided, remove directly
    if (
      data.groupIndex !== null &&
      data.itemIndex !== null &&
      answerBuilderData.value[data.groupIndex]
    ) {
      answerBuilderData.value[data.groupIndex].items.splice(data.itemIndex, 1);
      // Update to trigger reactivity
      answerBuilderData.value = [...answerBuilderData.value];
    } else {
      // Fallback: remove by item id from all groups
      answerBuilderData.value = answerBuilderData.value.map(group => ({
        ...group,
        items: group.items.filter(groupItem => groupItem.id !== data.item.id),
      }));
    }
  }
};
</script>

<style scoped></style>
