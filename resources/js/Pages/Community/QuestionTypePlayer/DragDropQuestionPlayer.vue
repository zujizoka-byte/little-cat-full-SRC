<template>
  <div class="drag-drop-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Drop Zones -->
      <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12 max-w-6xl mx-auto"
      >
        <div
          v-for="zone in dropZones"
          :key="zone.id"
          class="bg-gray-100 rounded-xl p-4 border-2 border-dashed border-gray-300 min-h-[200px] flex flex-col"
        >
          <div class="mb-4 text-center">
            <div v-if="zone.image" class="mb-2 flex justify-center">
              <img
                :src="zone.image"
                class="h-24 w-auto object-contain rounded"
              />
            </div>
            <h4 class="font-bold text-gray-700">{{ zone.name }}</h4>
          </div>

          <!-- Drop Area -->
          <VueDraggable
            v-model="zone.items"
            group="items"
            class="flex-1 flex flex-col gap-2 p-2 rounded bg-gray-50/50"
            @change="handleDragChange"
          >
            <div
              v-for="item in zone.items"
              :key="item.id"
              class="bg-white p-3 rounded shadow-sm border border-gray-200 cursor-move text-sm font-medium"
            >
              {{ item.content }}
            </div>
          </VueDraggable>
        </div>
      </div>

      <!-- Source (Draggables) -->
      <div
        class="bg-blue-50 p-6 rounded-xl border border-blue-100 inline-block min-w-[50%]"
      >
        <h4
          class="text-sm uppercase text-blue-500 font-bold mb-4 tracking-wide"
        >
          Kho từ vựng
        </h4>
        <VueDraggable
          v-model="sourceItems"
          group="items"
          class="flex flex-wrap gap-3 justify-center"
          @change="handleDragChange"
        >
          <div
            v-for="item in sourceItems"
            :key="item.id"
            class="bg-white px-4 py-2 rounded-lg shadow-sm border border-blue-200 cursor-move hover:shadow-md text-gray-800 font-medium"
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
  userAnswer: [Object, null],
});

const emit = defineEmits(['answer']);

// Data Model
const sourceItems = ref([]);
const dropZones = ref([]);

const rawItems = computed(() => props.question.question_data?.items || []);

onMounted(() => {
  // 1. Extract Unique Drop Zones
  const zonesMap = new Map();
  rawItems.value.forEach(item => {
    const zoneKey = item.target_content + (item.target_image || '');
    if (!zonesMap.has(zoneKey)) {
      zonesMap.set(zoneKey, {
        id: `zone_${Math.random()}`, // internal ID
        name: item.target_content,
        image: item.target_image,
        items: [],
      });
    }
  });
  dropZones.value = Array.from(zonesMap.values());

  // 2. Prepare Source Items
  const sItems = rawItems.value.map(item => ({
    id: item.id,
    content: item.drag_content,
    targetDetails: { name: item.target_content }, // keep track for validation later if needed, though validation compares Answer vs Correct
  }));

  // Shuffle Source
  sourceItems.value = shuffle(sItems);

  // 3. Restore User Answer if exists
  if (props.userAnswer) {
    // Expected structure of userAnswer: { zoneId/Name: [itemIds/Contents] }
    // Actually, let's look at how we format answer.
    // We will emit array of mappings: [{dragId: ..., zoneName: ...}]
    // If restoring:
    // We need to move items from sourceItems to dropZones based on answer.
    // Current implementation is simpler if we just re-init based on fresh start unless strictly required.
    // Given complexity, let's start fresh or implement restore if time permits.
    // User didn't strictly ask for State Restoration on refresh, but it's good UX.
    // I'll skip complex restore logic for now to ensure basic functionality first.
  }
});

const shuffle = array => {
  let currentIndex = array.length,
    randomIndex;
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

const handleDragChange = () => {
  // Construct Answer
  // We need to tell the parent which item (drag content) is in which zone (target content).
  // Structure: Array of { drag: 'x', target: 'y' }

  const result = [];
  dropZones.value.forEach(zone => {
    zone.items.forEach(item => {
      result.push({
        drag: item.content,
        target: zone.name,
      });
    });
  });

  emit('answer', props.question.id, result);
};
</script>

<style scoped></style>
