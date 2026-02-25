<template>
  <div class="match-group-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Groups (Drop Zones) -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div
          v-for="group in groups"
          :key="group.id"
          class="bg-gray-100 rounded-xl p-4 border border-gray-200 flex flex-col min-h-[250px]"
        >
          <h4
            class="font-bold text-lg text-blue-700 mb-4 bg-white py-2 px-4 rounded-lg shadow-sm text-center"
          >
            {{ group.name }}
          </h4>

          <VueDraggable
            v-model="group.items"
            group="items"
            class="flex-1 flex flex-col gap-2 p-2 rounded bg-gray-50/50 border border-dashed border-gray-300"
            @change="emitAnswer"
          >
            <div
              v-for="item in group.items"
              :key="item.id"
              class="bg-white p-3 rounded shadow-sm border border-gray-200 cursor-move text-sm font-medium hover:border-blue-400 group"
            >
              <div v-if="item.type === 'text'" class="text-center">
                {{ item.content }}
              </div>
              <img
                v-else
                :src="item.url || item.content"
                class="h-16 w-auto mx-auto object-contain"
              />
            </div>
          </VueDraggable>
        </div>
      </div>

      <!-- Source (Unassigned Items) -->
      <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
        <h4
          class="text-sm uppercase text-blue-500 font-bold mb-4 tracking-wide text-center"
        >
          Kho dữ liệu
        </h4>
        <VueDraggable
          v-model="sourceItems"
          group="items"
          class="flex flex-wrap gap-3 justify-center min-h-[80px]"
          @change="emitAnswer"
        >
          <div
            v-for="item in sourceItems"
            :key="item.id"
            class="bg-white px-4 py-2 rounded-lg shadow-sm border border-blue-200 cursor-move hover:shadow-md text-gray-800 font-medium flex items-center justify-center min-w-[80px]"
          >
            <div v-if="item.type === 'text'">{{ item.content }}</div>
            <img
              v-else
              :src="item.url || item.content"
              class="h-12 w-auto object-contain"
            />
          </div>
        </VueDraggable>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { VueDraggable } from 'vue-draggable-plus';

const props = defineProps({
  question: Object,
  userAnswer: [Object, null],
});

const emit = defineEmits(['answer']);

const groups = ref([]);
const sourceItems = ref([]); // Items that haven't been assigned yet

// In Correct Answer data, we usually have structure:
// question_data: { groups: [{id, name, items: [...]}, ...], resourceItems: [...] }
// Wait, builder produces specific structure. Let's rely on question_data.properties in specific format?
// From builder:
// const data = serializer.transform(groups.value, resourceItems.value);
// return { ...data }
// Serializer output usually includes `groups` and `resource`.

onMounted(() => {
  const data = props.question.question_data || {};

  // Initialize groups (empty containers initially for user to fill)
  // BUT careful: `data.groups` from builder contains the CORRECT configuration usually?
  // Or does it?
  // Actually, in MatchGroup, usually we provide Empty Groups and a Pool of items.
  // The `question_data` from builder contains the 'Answer Key' effectively.
  // So we need to Extract Group Names and put ALL items into Source Pool.

  // Extract Names
  const groupDefs = data.groups || [];
  groups.value = groupDefs.map(g => ({
    id: g.id,
    name: g.name,
    items: [], // Start empty
  }));

  // Collect all items into source
  // Items can come from `data.resource` (unused items) AND `data.groups.items` (correctly placed items).
  // In a "Test", we want all items in source (or mixed?).
  // Usually all in source.

  let allItems = [];
  if (data.resource) allItems = [...allItems, ...data.resource];
  groupDefs.forEach(g => {
    if (g.items) allItems = [...allItems, ...g.items];
  });

  // Shuffle
  sourceItems.value = shuffle(allItems);
});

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

const emitAnswer = () => {
  // Answer format: Groups with their items
  const answer = groups.value.map(g => ({
    id: g.id,
    items: g.items.map(i => i.id), // Just Item IDs usually enough
  }));
  emit('answer', props.question.id, answer);
};
</script>

<style scoped></style>
