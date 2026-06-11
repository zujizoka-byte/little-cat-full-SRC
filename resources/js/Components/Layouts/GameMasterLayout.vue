<template>
  <div class="min-h-screen bg-gray-50">
    <div class="mx-auto">
      <slot />
    </div>

    <GameHomeExitButton />
  </div>
</template>

<script setup>
import GameHomeExitButton from '@/Components/Games/GameHomeExitButton.vue';
</script>
