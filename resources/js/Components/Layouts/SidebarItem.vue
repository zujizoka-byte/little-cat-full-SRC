<template>
  <Link
    :href="href"
    :class="[
      'block px-4 py-3 text-sm font-medium rounded-md transition-all duration-200 group cursor-pointer',
      active
        ? 'bg-blue-600 text-white shadow-md hover:bg-blue-700 hover:shadow-lg hover:text-white'
        : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:pl-6 hover:shadow-sm'
    ]"
  >
    <div class="flex items-center justify-between">
      <span class="font-medium">{{ label }}</span>
    </div>
  </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  href: {
    type: String,
    required: true
  },
  active: {
    type: Boolean,
    default: false
  },
  label: {
    type: String,
    required: true
  },
  badge: {
    type: [String, Number],
    default: null
  }
})
</script>
