<template>
  <div class="flex items-center space-x-3">
    <select
      v-model="localPoints"
      class="bg-gray-100 px-3 py-1 rounded-lg text-sm border-none outline-none"
    >
      <option value="1">✓ 1 point</option>
      <option value="2">✓ 2 points</option>
      <option value="3">✓ 3 points</option>
      <option value="5">✓ 5 points</option>
    </select>
    <select
      v-model="localTimeLimit"
      class="bg-gray-100 px-3 py-1 rounded-lg text-sm border-none outline-none"
    >
      <option value="1.5">🕒 1.5 minutes</option>
      <option value="2">🕒 2 minutes</option>
      <option value="3">🕒 3 minutes</option>
      <option value="5">🕒 5 minutes</option>
    </select>
    <button class="bg-gray-100 px-3 py-1 rounded-lg text-sm hover:bg-gray-200">
      💬 Tag topics
    </button>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  points: {
    type: [String, Number],
    default: 1,
  },
  timeLimit: {
    type: [String, Number],
    default: 1.5,
  },
});

const emit = defineEmits(['update:points', 'update:timeLimit']);

const localPoints = ref(props.points);
const localTimeLimit = ref(props.timeLimit);

watch(localPoints, newValue => {
  emit('update:points', newValue);
});

watch(localTimeLimit, newValue => {
  emit('update:timeLimit', newValue);
});

watch(
  () => props.points,
  newValue => {
    localPoints.value = newValue;
  }
);

watch(
  () => props.timeLimit,
  newValue => {
    localTimeLimit.value = newValue;
  }
);
</script>

<style scoped></style>
