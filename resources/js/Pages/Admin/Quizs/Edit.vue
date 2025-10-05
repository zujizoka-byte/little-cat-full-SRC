<template>
  <Edit v-bind="$props" />
</template>

<script setup>
import Edit from '@/Components/Admin/Quizs/Edit.vue';

defineProps({
  quiz: { type: Object, required: true },
  subjects: { type: Array, default: () => [] },
  topics: { type: Array, default: () => [] },
  gradeLevels: { type: Object, default: () => ({}) },
  difficulties: { type: Object, default: () => ({}) },
});
</script>
