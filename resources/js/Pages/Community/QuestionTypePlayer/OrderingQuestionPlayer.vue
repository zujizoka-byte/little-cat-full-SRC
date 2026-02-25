<template>
  <div class="ordering-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <p class="text-gray-500 mb-4 italic">
        Kéo thả các thẻ để sắp xếp theo đúng thứ tự
      </p>

      <div class="max-w-2xl mx-auto">
        <VueDraggable
          v-model="list"
          :animation="150"
          ghostClass="ghost"
          class="flex flex-col space-y-3"
          @end="updateAnswer"
        >
          <div
            v-for="item in list"
            :key="item.id"
            class="bg-white p-4 rounded-lg shadow border border-gray-200 cursor-move hover:border-blue-400 hover:shadow-md transition-all flex items-center"
          >
            <div class="mr-4 text-gray-400">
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
                  d="M4 6h16M4 12h16M4 18h16"
                />
              </svg>
            </div>
            <div class="text-lg font-medium">{{ item.content }}</div>
          </div>
        </VueDraggable>
      </div>

      <!-- Current Order Display (Optional debug or confirmation) -->
      <!--
      <div class="mt-8 p-4 bg-gray-50 rounded text-sm text-left">
        <strong>Current Order:</strong> {{ list.map(i => i.content).join(' -> ') }}
      </div>
      -->
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { VueDraggable } from 'vue-draggable-plus';

const props = defineProps({
  question: Object,
  userAnswer: [Array, null],
});

const emit = defineEmits(['answer']);

const list = ref([]);

const originalItems = computed(() => {
  return props.question.question_data?.items || [];
});

onMounted(() => {
  // If we have a user answer (restoring state), verify it matches current items content
  if (props.userAnswer && props.userAnswer.length > 0) {
    // Reconstruct list based on userAnswer content
    // We need to find the full item objects corresponding to the content strings
    // This assumes content is unique or we just map by index if structure implies it.
    // But wait, items have IDs. `userAnswer` for ordering usually stores the IDs or values?
    // The Builder stores `correct_answer.ordered_items` as values (strings).
    // So `userAnswer` should also be values (strings).

    // Strategy: Find items matching the answer strings.
    // If unique content:
    const reordered = [];
    const pool = [...originalItems.value];

    props.userAnswer.forEach(content => {
      const idx = pool.findIndex(i => i.content === content);
      if (idx !== -1) {
        reordered.push(pool[idx]);
        pool.splice(idx, 1); // remove to handle duplicates if any
      }
    });
    // Add any remaining items (if question changed)
    list.value = [...reordered, ...pool];
  } else {
    // Shuffle for initial display
    list.value = shuffle([...originalItems.value]);
  }
});

const shuffle = array => {
  let currentIndex = array.length,
    randomIndex;
  // While there remain elements to shuffle.
  while (currentIndex > 0) {
    // Pick a remaining element.
    randomIndex = Math.floor(Math.random() * currentIndex);
    currentIndex--;
    // And swap it with the current element.
    [array[currentIndex], array[randomIndex]] = [
      array[randomIndex],
      array[currentIndex],
    ];
  }
  return array;
};

const updateAnswer = () => {
  // Answer is array of content strings in order
  const answer = list.value.map(item => item.content);
  emit('answer', props.question.id, answer);
};

// Watch for external changes
watch(
  () => props.userAnswer,
  newVal => {
    if (
      newVal &&
      JSON.stringify(newVal) !== JSON.stringify(list.value.map(i => i.content))
    ) {
      // Logic to update list order if answer changes externally (unlikely in simple flow but good practice)
    }
  }
);
</script>

<style scoped>
.ghost {
  opacity: 0.5;
  background: #edf2f7;
}
</style>
