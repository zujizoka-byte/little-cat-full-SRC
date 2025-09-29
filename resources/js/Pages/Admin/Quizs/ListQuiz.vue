<template>
  <ListQuiz v-bind="$props" />
  </template>

<script setup>
import ListQuiz from '@/Components/Admin/Quizs/ListQuiz.vue'

defineProps({
  quizzes: { type: Object, required: true },
  subjects: { type: Array, default: () => [] },
  gradeLevels: { type: Object, default: () => ({}) },
  difficulties: { type: Object, default: () => ({}) },
  filters: { type: Object, default: () => ({}) }
})
</script>


