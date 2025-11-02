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
            <QuestionType v-model="questionType" />
          </div>

          <!-- Right side -->
          <div class="flex items-center space-x-3">
            <QuestionSetting
              v-model:points="points"
              v-model:timeLimit="timeLimit"
            />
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
        <RichTextEditor v-model="questionText" placeholder="Nội dung yêu cầu" />

        <!-- Resource Data Question -->
        <ResourceDataQuestion
          v-model="resourceItems"
          @add-item="handleAddItemToResource"
        />

        <!-- Answer builder -->
        <component
          v-if="answerBuilderComponent"
          :is="answerBuilderComponent"
          v-model="answerBuilderData"
          :resource-items="resourceItems"
          @remove-from-resource="handleRemoveFromResource"
          @return-to-resource="handleReturnToResource"
        />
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
import { ref, computed, markRaw } from 'vue';
import QuestionType from './QuestionType.vue';
import QuestionSetting from './QuestionSetting.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import ResourceDataQuestion from './ResourceDataQuestion.vue';
import MatchGroupAnswerBuilder from '../AnswerBuilder/MatchGroupAnswerBuilder.vue';

// Reactive data
const questionType = ref('');
const points = ref(1);
const timeLimit = ref(1.5);
const questionText = ref('');
const orderType = ref('ascending');
const resourceItems = ref([]);
const answerBuilderData = ref([]);

// Answer builder component mapping
const answerBuilderComponents = {
  matched_group: markRaw(MatchGroupAnswerBuilder),
};

// Get the appropriate answer builder component based on question type
const answerBuilderComponent = computed(() => {
  return answerBuilderComponents[questionType.value] || null;
});

const answerOptions = ref([]);

const saveQuestion = () => {
  console.log('Saving question:', {
    questionType: questionType.value,
    points: points.value,
    timeLimit: timeLimit.value,
    questionText: questionText.value,
    answerOptions: answerOptions.value,
    orderType: orderType.value,
    resourceItems: resourceItems.value,
    answerBuilderData: answerBuilderData.value,
  });
};

// Handle removing item from resourceItems when dropped into answer builder
// This ensures item only exists in B, not in A
const handleRemoveFromResource = itemId => {
  const beforeLength = resourceItems.value.length;
  // Filter creates a new array, which triggers reactivity automatically
  resourceItems.value = resourceItems.value.filter(item => item.id !== itemId);
  const afterLength = resourceItems.value.length;
  console.log(
    `handleRemoveFromResource: Removed item ${itemId}, ${beforeLength} -> ${afterLength} items`
  );
};

// Handle returning item to resourceItems when removed from group or dropped back
const handleReturnToResource = item => {
  // Check if item already exists in resourceItems
  const existingItem = resourceItems.value.find(r => r.id === item.id);
  if (!existingItem) {
    resourceItems.value = [...resourceItems.value, item];
  }
};

// Handle adding item to resourceItems when dropped from group
// This also removes the item from the group
const handleAddItemToResource = data => {
  // Item is already added to resourceItems by ResourceDataQuestion component
  // We need to remove it from the group in answerBuilderData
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
