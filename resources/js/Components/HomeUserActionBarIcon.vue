<template>
  <svg
    class="shrink-0"
    :class="
      size === 'lg'
        ? 'h-5 w-5 sm:h-6 sm:w-6'
        : 'h-4 w-4 sm:h-[1.125rem] sm:w-[1.125rem]'
    "
    fill="none"
    stroke="currentColor"
    viewBox="0 0 24 24"
    stroke-width="2"
    aria-hidden="true"
  >
    <path
      v-if="name === 'chart'"
      stroke-linecap="round"
      stroke-linejoin="round"
      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
    />
    <template v-else-if="name === 'mic'">
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        d="M12 14a3 3 0 003-3V7a3 3 0 10-6 0v4a3 3 0 003 3z"
      />
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        d="M19 11a7 7 0 01-14 0"
      />
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v3" />
    </template>
    <template v-else-if="name === 'receipt'">
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        d="M9 7h6M9 11h6M9 15h4"
      />
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        d="M8 5h8a2 2 0 012 2v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7a2 2 0 012-2z"
      />
    </template>
    <template v-else-if="name === 'play'">
      <circle
        cx="12"
        cy="12"
        r="9"
        stroke-linecap="round"
        stroke-linejoin="round"
      />
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        d="M10 9.5v5l4.5-2.5-4.5-2.5z"
        fill="currentColor"
        stroke="none"
      />
    </template>
  </svg>
</template>

<script setup>
defineProps({
  name: {
    type: String,
    required: true,
  },
  size: {
    type: String,
    default: 'md',
  },
});
</script>
