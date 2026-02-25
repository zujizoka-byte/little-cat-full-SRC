<template>
  <div class="matching-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Matching Pairs + Connection Lines -->
      <div ref="containerRef" class="relative max-w-4xl mx-auto">
        <!-- SVG overlay to draw connection lines -->
        <svg class="pointer-events-none absolute inset-0 w-full h-full">
          <path
            v-for="(line, index) in connectionLines"
            :key="`line-${index}`"
            :d="line.d"
            stroke="#3b82f6"
            stroke-width="2.5"
            stroke-linecap="round"
            fill="none"
            stroke-opacity="0.9"
          />
        </svg>

        <div
          class="grid grid-cols-1 md:grid-cols-2 gap-8 relative items-stretch"
        >
          <!-- Left Column (Source) -->
          <div class="space-y-3 h-full">
            <h4 class="text-lg text-blue-600 mb-4 font-semibold">Cột A</h4>
            <div
              v-for="item in leftItems"
              :key="item.id"
              :ref="el => setLeftRef(el, item.id)"
              @click="selectLeftItem(item.id)"
              :class="[
                'px-3 py-2 rounded-lg border cursor-pointer transition-all duration-200 h-16 flex items-center justify-center bg-white relative z-10 text-sm max-w-xs mx-auto',
                isLeftItemMatched(item.id)
                  ? getLeftItemMatchColor(item.id) +
                    ' opacity-60 cursor-not-allowed'
                  : selectedLeftId === item.id
                    ? 'border-blue-500 bg-blue-50 text-blue-700 scale-105 shadow-md'
                    : 'border-gray-200 hover:border-blue-300 hover:scale-102',
              ]"
            >
              <div v-if="item.type === 'text'" class="break-words">
                {{ item.content }}
              </div>
              <img
                v-else
                :src="item.content"
                class="h-10 w-auto object-contain"
              />
            </div>
          </div>

          <!-- Right Column (Target) -->
          <div class="space-y-3 h-full">
            <h4 class="text-lg text-blue-600 mb-4 font-semibold">Cột B</h4>
            <div
              v-for="item in rightItems"
              :key="item.id"
              :ref="el => setRightRef(el, item.id)"
              @click="selectRightItem(item.id)"
              :class="[
                'px-3 py-2 rounded-lg border cursor-pointer transition-all duration-200 h-16 flex items-center justify-center bg-white relative z-10 text-sm max-w-xs mx-auto',
                isRightItemMatched(item.id)
                  ? getRightItemMatchColor(item.id) +
                    ' opacity-60 cursor-not-allowed'
                  : selectedRightId === item.id
                    ? 'border-blue-500 bg-blue-50 text-blue-700 scale-105 shadow-md'
                    : 'border-gray-200 hover:border-blue-300 hover:scale-102',
              ]"
            >
              <div v-if="item.type === 'text'" class="break-words">
                {{ item.content }}
              </div>
              <img
                v-else
                :src="item.content"
                class="h-10 w-auto object-contain"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, nextTick } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Array, null],
});

const emit = defineEmits(['answer']);

// Selected IDs
const selectedLeftId = ref(null);
const selectedRightId = ref(null);

// Matches: Array of { leftId: ..., rightId: ..., color: ... }
const matches = ref([]);

// Items
const leftItems = ref([]);
const rightItems = ref([]);

// DOM refs for drawing lines
const containerRef = ref(null);
const leftItemRefs = ref({});
const rightItemRefs = ref({});
const connectionLines = ref([]);

const pairs = computed(() => props.question.question_data?.pairs || []);

const shuffle = array => {
  let currentIndex = array.length;
  let randomIndex;
  while (currentIndex > 0) {
    randomIndex = Math.floor(Math.random() * currentIndex);
    currentIndex--;
    [array[currentIndex], array[randomIndex]] = [
      array[randomIndex],
      array[currentIndex],
    ];
  }
  return array;
};

onMounted(() => {
  // Process pairs into left (fixed) and right (shuffled) items
  // Assign temp IDs if not present, but pairs usually have IDs?
  // Wait, pair object has 'id'. But items themselves don't have distinct IDs in the builder structure,
  // just the pair ID.
  // So we can use pair ID for identifying Correctness, but for the UI we need distinct IDs for left/right items
  // to allow distinct selection.

  // Actually, we can just use generated IDs for the items in the Player.

  const lItems = [];
  const rItems = [];

  pairs.value.forEach(pair => {
    // Use PairID + suffix to identify
    lItems.push({
      id: `left_${pair.id}`,
      pairId: pair.id,
      content: pair.a_content,
      type: pair.a_type,
    });
    rItems.push({
      id: `right_${pair.id}`,
      pairId: pair.id, // Keeping track of origin for checking correctness if needed?
      // Actually, correctness checking usually happens on backend or by comparing
      // userAnswer (pairings) with correct_answer.
      content: pair.b_content,
      type: pair.b_type,
    });
  });

  leftItems.value = lItems;
  // Shuffle right items to make it a challenge
  rightItems.value = shuffle([...rItems]);

  // Restore User Answer
  if (props.userAnswer && props.userAnswer.length > 0) {
    matches.value = props.userAnswer;
  }

  // Initial lines
  nextTick(() => {
    updateConnectionLines();
  });

  // Recalculate on resize
  window.addEventListener('resize', handleResize);
});

onBeforeUnmount(() => {
  window.removeEventListener('resize', handleResize);
});

// Helpers to register DOM refs
const setLeftRef = (el, id) => {
  if (el) {
    leftItemRefs.value[id] = el;
  } else {
    delete leftItemRefs.value[id];
  }
};

const setRightRef = (el, id) => {
  if (el) {
    rightItemRefs.value[id] = el;
  } else {
    delete rightItemRefs.value[id];
  }
};

const handleResize = () => {
  updateConnectionLines();
};

const updateConnectionLines = () => {
  if (!containerRef.value) return;

  const containerRect = containerRef.value.getBoundingClientRect();
  const lines = [];

  matches.value.forEach(m => {
    const leftEl = leftItemRefs.value[m.leftId];
    const rightEl = rightItemRefs.value[m.rightId];
    if (!leftEl || !rightEl) return;

    const leftRect = leftEl.getBoundingClientRect();
    const rightRect = rightEl.getBoundingClientRect();

    // Bám sát mép border: điểm bắt đầu ở mép phải item bên trái,
    // điểm kết thúc ở mép trái item bên phải, hơi lùi vào 1px để không tràn ra ngoài border
    const x1 = leftRect.right - containerRect.left - 1;
    const y1 = leftRect.top + leftRect.height / 2 - containerRect.top;

    const x2 = rightRect.left - containerRect.left + 1;
    const y2 = rightRect.top + rightRect.height / 2 - containerRect.top;

    // Tính control points để đường cong mềm hơn
    const dx = x2 - x1;
    const controlOffset = dx * 0.35; // độ cong

    const cx1 = x1 + controlOffset;
    const cy1 = y1;
    const cx2 = x2 - controlOffset;
    const cy2 = y2;

    const d = `M ${x1} ${y1} C ${cx1} ${cy1}, ${cx2} ${cy2}, ${x2} ${y2}`;

    lines.push({ d });
  });

  connectionLines.value = lines;
};

// Logic
const isLeftItemMatched = id => matches.value.some(m => m.leftId === id);
const isRightItemMatched = id => matches.value.some(m => m.rightId === id);

const getLeftItemMatchColor = id => {
  const m = matches.value.find(m => m.leftId === id);
  return m ? m.color : '';
};
const getRightItemMatchColor = id => {
  const m = matches.value.find(m => m.rightId === id);
  return m ? m.color : '';
};

const selectLeftItem = id => {
  if (isLeftItemMatched(id)) {
    // Unmatch?
    const idx = matches.value.findIndex(m => m.leftId === id);
    if (idx !== -1) {
      matches.value.splice(idx, 1);
      emitAnswer();
      nextTick(() => {
        updateConnectionLines();
      });
    }
    return;
  }
  selectedLeftId.value = id;
  checkMatch();
};

const selectRightItem = id => {
  if (isRightItemMatched(id)) {
    // Unmatch?
    const idx = matches.value.findIndex(m => m.rightId === id);
    if (idx !== -1) {
      matches.value.splice(idx, 1);
      emitAnswer();
      nextTick(() => {
        updateConnectionLines();
      });
    }
    return;
  }
  selectedRightId.value = id;
  checkMatch();
};

const checkMatch = () => {
  if (selectedLeftId.value && selectedRightId.value) {
    // Create match
    matches.value.push({
      leftId: selectedLeftId.value,
      rightId: selectedRightId.value,
      color: generateRandomColor(matches.value.length),
    });

    // Reset selection
    selectedLeftId.value = null;
    selectedRightId.value = null;

    emitAnswer();

    // Update lines after DOM has reflected match state
    nextTick(() => {
      updateConnectionLines();
    });
  }
};

const emitAnswer = () => {
  emit('answer', props.question.id, matches.value);
};

const generateRandomColor = seed => {
  const colors = [
    'bg-red-100 border-red-500 text-red-700',
    'bg-blue-100 border-blue-500 text-blue-700',
    'bg-green-100 border-green-500 text-green-700',
    'bg-yellow-100 border-yellow-500 text-yellow-700',
    'bg-purple-100 border-purple-500 text-purple-700',
    'bg-pink-100 border-pink-500 text-pink-700',
    'bg-indigo-100 border-indigo-500 text-indigo-700',
    'bg-orange-100 border-orange-500 text-orange-700',
  ];
  return colors[seed % colors.length];
};
</script>

<style scoped>
.hover\:scale-102:hover {
  transform: scale(1.02);
}
</style>
