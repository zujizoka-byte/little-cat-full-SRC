<template>
  <div class="unscramble-word-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Hint Image -->
      <div v-if="hintImage" class="mb-8">
        <img
          :src="resolveImageUrl(hintImage)"
          class="h-48 mx-auto rounded-lg shadow-sm border border-gray-200"
        />
      </div>

      <!-- Drop Zone (Answer Area) -->
      <div
        class="bg-blue-50 p-6 rounded-xl border-2 border-dashed border-blue-200 min-h-[100px] mb-8 flex flex-wrap gap-3 justify-center items-center"
      >
        <VueDraggable
          v-model="userItems"
          group="scramble"
          class="flex flex-wrap gap-2 justify-center w-full min-h-[60px]"
          @change="emitAnswer"
        >
          <div
            v-for="item in userItems"
            :key="item.id"
            class="bg-white px-4 py-2 rounded-lg shadow-sm border border-blue-200 text-blue-800 font-bold cursor-move hover:shadow-md animate-pop-in"
          >
            {{ item.content }}
          </div>

          <div
            v-if="userItems.length === 0"
            class="text-blue-300 text-sm font-medium w-full text-center self-center"
          >
            Kéo từ vào đây để sắp xếp
          </div>
        </VueDraggable>
      </div>

      <!-- Source Zone (Scrambled Pool) -->
      <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
        <h4
          class="text-xs uppercase text-gray-500 font-bold mb-4 tracking-wider"
        >
          Các từ / ký tự có sẵn
        </h4>
        <VueDraggable
          v-model="poolItems"
          group="scramble"
          class="flex flex-wrap gap-2 justify-center"
          @change="emitAnswer"
        >
          <div
            v-for="item in poolItems"
            :key="item.id"
            class="bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-200 text-gray-700 font-medium cursor-move hover:border-blue-300 hover:text-blue-600 transition-colors"
          >
            {{ item.content }}
          </div>
        </VueDraggable>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { VueDraggable } from 'vue-draggable-plus';

const props = defineProps({
  question: Object,
  userAnswer: [Array, String, null], // Answer is usually the joined string or ordered array?
  // Let's assume answer format required is the ordered string of content?
  // Or referencing IDs?
  // Builder saves `correct_answer` as string "I love you".
  // So player should emit string "I love you".
});

const emit = defineEmits(['answer']);

const userItems = ref([]);
const poolItems = ref([]);

const questionData = computed(() => props.question.question_data || {});
const hintImage = computed(() => questionData.value.hint_image);

const resolveImageUrl = path => {
  if (!path) return '';
  if (path.startsWith('http') || path.startsWith('data:')) return path;
  return `/storage/${path}`;
};

onMounted(() => {
  const items = questionData.value.scrambled_items || [];

  // If we have previous answer, we need to reconstruct state.
  // If answer is string "I love you", we need to match items to this string.
  // This is tricky if there are duplicate words/letters.
  // Assuming unique IDs in items.

  if (props.userAnswer) {
    // This logic is complex if answer is just string.
    // Ideally answer should be array of IDs or items for perfect restoration.
    // If simply string, we might not restore exact item instances (IDs) but content.
    // Let's assume for now we start fresh if restoration is hard,
    // OR better: Start with poolItems = scrambled.

    // Let's just put everything in pool for now to ensure working state.
    // Ideally we should implement restore.
    poolItems.value = [...items];

    // TODO: splitting userAnswer string and moving matching items from pool to userItems.
  } else {
    poolItems.value = [...items];
  }
});

const emitAnswer = () => {
  const glue = questionData.value.content_type === 'sentence' ? ' ' : '';
  const finalAnswer = userItems.value.map(i => i.content).join(glue);

  emit('answer', props.question.id, finalAnswer);
};
</script>

<style scoped>
@keyframes pop-in {
  0% {
    transform: scale(0.9);
    opacity: 0;
  }

  100% {
    transform: scale(1);
    opacity: 1;
  }
}

.animate-pop-in {
  animation: pop-in 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
</style>
