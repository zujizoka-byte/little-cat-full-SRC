<template>
  <div class="matched-group-question">
    <div class="mb-8">
      <!-- Display image if content_type is image -->
      <div v-if="question.content_type === 'image'" class="mb-8">
        <img
          :src="resolveQuestionImageUrl(question.question_text)"
          :alt="'Question image'"
          class="max-w-full h-auto max-h-64 mx-auto"
        />
      </div>
      <!-- Display text if content_type is not image -->
      <div
        v-else
        class="text-2xl text-default-color mb-4 p-3 rounded-lg"
        v-bind:class="{ 'bg-gray-50': !question.instruction }"
        v-html="question.question_text"
      ></div>

      <!-- Display instruction for both content types -->
      <div
        v-if="question.instruction"
        class="mt-4 mb-4 text-2xl text-gray-700 bg-blue-50 p-3 rounded-lg border-l-4 border-blue-400"
        v-html="question.instruction"
      ></div>
    </div>

    <!-- Words to drag -->
    <div
      class="mb-8"
      @dragover="handleDragOver"
      @dragleave="handleDragLeave"
      @drop="handleDropToAvailable"
      :class="{
        'bg-green-50 border-2 border-dashed border-green-400 rounded-lg p-4':
          isDragOver === 'available',
      }"
    >
      <div class="flex flex-wrap gap-3 justify-center">
        <div
          v-for="word in getAvailableWords()"
          :key="word"
          :draggable="true"
          @dragstart="handleDragStart($event, word)"
          @dragend="handleDragEnd"
          class="px-3 py-1 bg-blue-100 text-blue-800 rounded-lg cursor-move hover:bg-blue-200 transition-colors duration-200 select-none border-2 border-dashed border-blue-300 text-2xl"
        >
          {{ word }}
        </div>
      </div>
    </div>

    <!-- Groups to drop words -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <fieldset
        v-for="group in groups"
        :key="group.id"
        :data-group-id="group.id"
        @dragover="handleDragOver"
        @dragleave="handleDragLeave"
        @drop="handleDrop($event, group)"
        class="min-h-40 p-4 border-2 border-solid border-gray-300 rounded-lg bg-gray-50 hover:bg-gray-100 transition-colors duration-200"
        :class="{
          'border-primary-bg-color bg-blue-50': isDragOver === group.id,
        }"
      >
        <legend class="text-2xl font-medium text-gray-700 px-2">
          {{ group.name }}
        </legend>

        <!-- Words in this group -->
        <div class="flex flex-wrap gap-2 pt-2 items-start">
          <div
            v-for="word in getWordsInGroup(group.id)"
            :key="`${group.id}-${word}`"
            :draggable="true"
            @dragstart="handleWordDragStart($event, word, group.id)"
            @dragend="handleDragEnd"
            @click="removeWordFromGroup(word)"
            class="px-3 py-1 bg-blue-100 text-blue-800 rounded-lg cursor-move hover:bg-blue-200 transition-colors duration-200 select-none relative group flex-shrink-0 border-2 border-dashed border-blue-300 text-2xl"
          >
            {{ word }}
            <span
              class="ml-1 text-red-500 opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer"
              >×</span
            >
          </div>
        </div>
      </fieldset>
    </div>

    <!-- Reset Button -->
    <div class="mt-6 text-center">
      <button
        @click="resetAnswers"
        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors duration-200"
      >
        Làm lại
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Object, Array, String, Number],
});

const emit = defineEmits(['answer']);

// Reactive data
const wordToGroup = ref({});
const isDragOver = ref(null);

// Computed properties
const questionData = computed(() => props.question.question_data || {});
const availableWords = computed(() => questionData.value.words || []);
const groups = computed(() => questionData.value.groups || []);

// Check if a word is placed in any group
const isWordPlaced = word => {
  return wordToGroup.value[word] !== undefined;
};

// Get available words (not placed in any group)
const getAvailableWords = () => {
  return availableWords.value.filter(word => !isWordPlaced(word));
};

// Get words in a specific group
const getWordsInGroup = groupId => {
  return Object.keys(wordToGroup.value).filter(
    word => wordToGroup.value[word] === groupId
  );
};

// Drag and drop handlers
const handleDragStart = (event, word) => {
  event.dataTransfer.effectAllowed = 'move';
  event.dataTransfer.setData('text/plain', word);
  event.dataTransfer.setData(
    'application/json',
    JSON.stringify({
      word: word,
      source: 'available',
    })
  );
};

const handleWordDragStart = (event, word, currentGroupId) => {
  event.dataTransfer.effectAllowed = 'move';
  event.dataTransfer.setData('text/plain', word);
  event.dataTransfer.setData(
    'application/json',
    JSON.stringify({
      word: word,
      source: 'group',
      currentGroupId: currentGroupId,
    })
  );
};

const handleDragEnd = () => {
  isDragOver.value = null;
};

const handleDragOver = event => {
  event.preventDefault();
  event.dataTransfer.dropEffect = 'move';

  // Check if it's the available area
  if (
    event.currentTarget.classList.contains('mb-8') &&
    !event.currentTarget.querySelector('fieldset')
  ) {
    isDragOver.value = 'available';
  } else {
    // Find the fieldset element
    const fieldset = event.currentTarget;
    const groupId = fieldset.getAttribute('data-group-id');
    if (groupId) {
      isDragOver.value = parseInt(groupId);
    }
  }
};

const handleDragLeave = event => {
  // Only clear if we're leaving the fieldset entirely (not just moving between child elements)
  if (!event.currentTarget.contains(event.relatedTarget)) {
    isDragOver.value = null;
  }
};

const handleDrop = (event, targetGroup) => {
  event.preventDefault();
  const word = event.dataTransfer.getData('text/plain');
  const dragData = event.dataTransfer.getData('application/json');

  let sourceInfo = null;
  try {
    sourceInfo = JSON.parse(dragData);
  } catch (e) {
    // Fallback for old data format
    sourceInfo = { word: word, source: 'available' };
  }

  if (word) {
    // Create new object to ensure reactivity
    const newWordToGroup = { ...wordToGroup.value };

    if (
      sourceInfo.source === 'group' &&
      sourceInfo.currentGroupId === targetGroup.id
    ) {
      // Dropping on the same group, do nothing
      isDragOver.value = null;
      return;
    }

    if (sourceInfo.source === 'group') {
      // Moving from one group to another
      newWordToGroup[word] = targetGroup.id;
    } else if (
      sourceInfo.source === 'available' &&
      availableWords.value.includes(word) &&
      !isWordPlaced(word)
    ) {
      // Adding new word from available words
      newWordToGroup[word] = targetGroup.id;
    }

    // Update reactive data
    wordToGroup.value = newWordToGroup;

    // Emit answer
    emitAnswer();
  }

  isDragOver.value = null;
};

const handleDropToAvailable = event => {
  event.preventDefault();
  const word = event.dataTransfer.getData('text/plain');
  const dragData = event.dataTransfer.getData('application/json');

  let sourceInfo = null;
  try {
    sourceInfo = JSON.parse(dragData);
  } catch (e) {
    // Fallback for old data format
    sourceInfo = { word: word, source: 'available' };
  }

  if (word && sourceInfo.source === 'group') {
    // Remove word from group (move back to available)
    const newWordToGroup = { ...wordToGroup.value };
    delete newWordToGroup[word];
    wordToGroup.value = newWordToGroup;
    emitAnswer();
  }

  isDragOver.value = null;
};

// Remove word from group
const removeWordFromGroup = word => {
  delete wordToGroup.value[word];
  emitAnswer();
};

// Reset all answers
const resetAnswers = () => {
  wordToGroup.value = {};
  emitAnswer();
};

// Emit answer to parent
const emitAnswer = () => {
  emit('answer', props.question.id, { ...wordToGroup.value });
};

// Load existing answer
const loadExistingAnswer = () => {
  if (props.userAnswer && typeof props.userAnswer === 'object') {
    wordToGroup.value = { ...props.userAnswer };
  } else {
    // Reset to empty object when no answer exists
    wordToGroup.value = {};
  }
};

// Watch for userAnswer changes
watch(
  () => props.userAnswer,
  () => {
    loadExistingAnswer();
  },
  { immediate: true }
);

// Initialize on mount
onMounted(() => {
  loadExistingAnswer();
});

// Helper function for image URLs
const resolveQuestionImageUrl = imagePath => {
  if (!imagePath) return '';
  if (imagePath.startsWith('http')) return imagePath;
  return `/storage/${imagePath}`;
};
</script>

<style scoped>
.matched-group-question {
  @apply w-full;
}
</style>
