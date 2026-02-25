<template>
  <div class="multiple-choice-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Options Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto">
        <button
          v-for="option in options"
          :key="option.id"
          @click="toggleOption(option.id)"
          :class="[
            'p-4 rounded-xl border-2 text-left transition-all duration-200 relative overflow-hidden group',
            isSelected(option.id)
              ? 'bg-blue-50 border-blue-500 shadow-md'
              : 'bg-white border-gray-200 hover:border-blue-300 hover:bg-gray-50',
          ]"
        >
          <!-- Selection Indicator -->
          <div
            class="absolute top-4 right-4 w-6 h-6 rounded-full border-2 flex items-center justify-center transition-colors"
            :class="
              isSelected(option.id)
                ? 'bg-blue-500 border-blue-500'
                : 'border-gray-300'
            "
          >
            <svg
              v-if="isSelected(option.id)"
              class="w-4 h-4 text-white"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              />
            </svg>
          </div>

          <!-- Content -->
          <div class="pr-8">
            <!-- Image -->
            <div
              v-if="option.type === 'image' || isImage(option.content)"
              class="mb-3"
            >
              <img
                :src="resolveImageUrl(option.content)"
                class="max-h-48 rounded object-contain"
              />
            </div>

            <!-- Audio -->
            <div
              v-else-if="option.type === 'audio'"
              class="flex items-center gap-2"
            >
              <audio
                :src="resolveImageUrl(option.content)"
                controls
                class="max-w-full h-10"
              ></audio>
            </div>

            <!-- Text -->
            <div v-else class="text-lg text-gray-800 font-medium">
              {{ option.content }}
            </div>
          </div>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Array, String, Number, null],
});

const emit = defineEmits(['answer']);

const selectedIds = ref([]);

const options = computed(() => {
  return props.question.options || [];
});

const isMultiple = computed(() => {
  // Determine if multiple selection is allowed.
  // Usually defined in question_data, or inferred from correct_answer count?
  // Let's check question_data structure from builder.
  // The builder has `selectionMode`.
  return props.question.question_data?.selectionMode === 'multiple';
});

const isSelected = id => selectedIds.value.includes(id);

const toggleOption = id => {
  if (isMultiple.value) {
    const idx = selectedIds.value.indexOf(id);
    if (idx > -1) {
      selectedIds.value.splice(idx, 1);
    } else {
      selectedIds.value.push(id);
    }
  } else {
    selectedIds.value = [id];
  }
  emitAnswer();
};

const emitAnswer = () => {
  // If single, emit value directly? Or always array?
  // Standardize on Array for multiple choice usually, or match expected Answer format.
  // If single mode, usually expected single ID.
  if (isMultiple.value) {
    emit('answer', props.question.id, selectedIds.value);
  } else {
    emit('answer', props.question.id, selectedIds.value[0]);
  }
};

const isImage = content => {
  return (
    content &&
    (content.match(/\.(jpeg|jpg|gif|png|webp)$/) != null ||
      content.startsWith('data:image'))
  );
};

const resolveImageUrl = path => {
  if (!path) return '';
  if (path.startsWith('http') || path.startsWith('data:')) return path;
  return `/storage/${path}`;
};

onMounted(() => {
  if (props.userAnswer) {
    if (Array.isArray(props.userAnswer)) {
      selectedIds.value = props.userAnswer;
    } else {
      selectedIds.value = [props.userAnswer];
    }
  }
});

watch(
  () => props.userAnswer,
  newVal => {
    if (newVal) {
      if (Array.isArray(newVal)) {
        selectedIds.value = newVal;
      } else {
        selectedIds.value = [newVal];
      }
    } else {
      selectedIds.value = [];
    }
  }
);
</script>

<style scoped></style>
