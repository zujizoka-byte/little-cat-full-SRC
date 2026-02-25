<template>
  <div class="fill-sequence-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <div
        class="flex flex-wrap gap-4 items-center justify-center p-8 bg-blue-50 rounded-xl"
      >
        <div v-for="(item, index) in sequence" :key="index" class="relative">
          <div
            v-if="!item.isHidden"
            class="w-16 h-16 flex items-center justify-center bg-white rounded-lg border-2 border-gray-300 text-2xl font-bold shadow-sm"
          >
            {{ item.value }}
          </div>

          <div v-else class="w-16 h-16 relative">
            <input
              type="text"
              v-model="answers[index]"
              class="w-full h-full text-center text-2xl font-bold rounded-lg border-2 border-blue-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-200 outline-none transition-all placeholder-gray-300"
              placeholder="?"
              @input="updateAnswer"
            />
          </div>

          <!-- Arrow between items (optional, skip for last item) -->
          <div
            v-if="index < sequence.length - 1"
            class="absolute -right-3 top-1/2 transform -translate-y-1/2 translate-x-1/2 z-10 hidden"
          >
            <!-- Could add arrow icon here if desired -->
          </div>
        </div>
      </div>

      <!-- User Answers Summary -->
      <div v-if="hasAnswer" class="mt-6 text-gray-600">
        Kết quả điền:
        <span class="font-medium text-blue-700">{{ formattedUserAnswer }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Object, Array, null],
});

const emit = defineEmits(['answer']);

// Dictionary to store answers by index { index: value }
const answers = ref({});

const sequence = computed(() => {
  return props.question.question_data?.sequence || [];
});

const hasAnswer = computed(() => {
  return Object.keys(answers.value).length > 0;
});

const formattedUserAnswer = computed(() => {
  return Object.values(answers.value).join(', ');
});

onMounted(() => {
  if (props.userAnswer) {
    // Restore answers.
    // Expecting userAnswer to be array of values for HIDDEN slots?
    // Or object { index: value }?
    // Let's stick to what we verify against.
    // Builder `correct_answer.hidden_values` is array of values.
    // So `userAnswer` should probably be array of values for hidden slots.

    // However, restoring UI requires knowing WHICH hidden slot.
    // If we store array of values, we map them to the hidden items in order.
    if (Array.isArray(props.userAnswer)) {
      let hiddenCount = 0;
      sequence.value.forEach((item, idx) => {
        if (item.isHidden && hiddenCount < props.userAnswer.length) {
          answers.value[idx] = props.userAnswer[hiddenCount];
          hiddenCount++;
        }
      });
    }
  }
});

const updateAnswer = () => {
  // Construct the answer array for hidden slots ONLY
  const result = [];
  sequence.value.forEach((item, idx) => {
    if (item.isHidden) {
      result.push(answers.value[idx] || '');
    }
  });

  emit('answer', props.question.id, result);
};
</script>

<style scoped>
/* Optional styling */
</style>
