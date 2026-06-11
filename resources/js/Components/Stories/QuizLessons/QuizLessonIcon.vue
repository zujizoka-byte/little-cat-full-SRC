<template>
  <svg
    class="shrink-0"
    :class="sizeClass"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="2"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
  >
    <!-- image_selection -->
    <template v-if="name === 'image_selection'">
      <rect x="3" y="5" width="18" height="14" rx="2" />
      <circle cx="8.5" cy="10.5" r="1.5" fill="currentColor" stroke="none" />
      <path d="M21 16l-5.5-5.5a1.5 1.5 0 00-2.1 0L7 17" />
    </template>

    <!-- unscramble_word -->
    <template v-else-if="name === 'unscramble_word'">
      <rect x="3" y="6" width="6" height="6" rx="1.5" />
      <rect x="15" y="6" width="6" height="6" rx="1.5" />
      <rect x="9" y="14" width="6" height="6" rx="1.5" />
      <path d="M9 9h2M13 9h2M11 12v2" />
    </template>

    <!-- fill_blank -->
    <template v-else-if="name === 'fill_blank'">
      <path d="M12 20h9" />
      <path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4L16.5 3.5z" />
    </template>

    <!-- multiple_choice -->
    <template v-else-if="name === 'multiple_choice'">
      <circle cx="12" cy="12" r="9" />
      <path d="M8.5 12.5l2.5 2.5 5-5" stroke-width="2.5" />
    </template>

    <!-- game -->
    <template v-else-if="name === 'game'">
      <rect x="2" y="7" width="20" height="12" rx="3" />
      <path d="M8 11v4M6 13h4" />
      <circle cx="16" cy="12" r="1" fill="currentColor" stroke="none" />
      <circle cx="18.5" cy="14.5" r="1" fill="currentColor" stroke="none" />
    </template>

    <!-- star -->
    <template v-else-if="name === 'star'">
      <path
        d="M12 2.5l2.6 5.8 6.3.6-4.7 4.1 1.4 6.2L12 16.8 6.4 19.2l1.4-6.2L3.1 9l6.3-.6L12 2.5z"
        fill="currentColor"
        stroke="none"
      />
    </template>

    <!-- success -->
    <template v-else-if="name === 'success'">
      <circle cx="12" cy="12" r="9" />
      <path d="M8.5 12.5l2.5 2.5 5-5" stroke-width="2.5" />
    </template>

    <!-- wrong -->
    <template v-else-if="name === 'wrong'">
      <circle cx="12" cy="12" r="9" />
      <path d="M9.5 9.5l5 5M14.5 9.5l-5 5" stroke-width="2.5" />
    </template>

    <!-- hint (tap/pointer) -->
    <template v-else-if="name === 'hint'">
      <path d="M9 11V6a3 3 0 016 0v5" />
      <path d="M8 11h8v2a4 4 0 01-8 0v-2z" />
      <path d="M12 17v2" />
    </template>

    <!-- tip (lightbulb) -->
    <template v-else-if="name === 'tip'">
      <path d="M9 18h6" />
      <path d="M10 22h4" />
      <path d="M12 2a7 7 0 00-4 12.7V17h8v-2.3A7 7 0 0012 2z" />
    </template>
  </svg>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  name: {
    type: String,
    required: true,
  },
  size: {
    type: String,
    default: 'md',
  },
});

const sizeClass = computed(() => {
  const sizes = {
    xs: 'h-3.5 w-3.5',
    sm: 'h-4 w-4',
    md: 'h-6 w-6',
    lg: 'h-8 w-8',
    xl: 'h-10 w-10',
    '2xl': 'h-12 w-12',
  };

  return sizes[props.size] ?? sizes.md;
});
</script>
