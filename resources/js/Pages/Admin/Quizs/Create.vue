<template>
  <Create v-bind="$props" />
</template>

<script setup>
import Create from '@/Components/Admin/Quizs/Create.vue';

defineProps({
  subjects: { type: Array, default: () => [] },
  topics: { type: Array, default: () => [] },
  gradeLevels: { type: Object, default: () => ({}) },
  difficulties: { type: Object, default: () => ({}) },
});
</script>
