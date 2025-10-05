<template>
  <Link
    :href="href"
    :class="[
      'block px-4 py-3 text-sm font-medium rounded-md transition-all duration-200 group cursor-pointer',
      active
        ? 'bg-blue-600 text-white shadow-md hover:bg-blue-700 hover:shadow-lg hover:text-white'
        : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:pl-6 hover:shadow-sm',
    ]"
  >
    <div class="flex items-center justify-between">
      <div class="flex items-center space-x-3">
        <div v-if="icon" class="flex-shrink-0">
          <component
            :is="icon"
            :class="[
              'w-5 h-5',
              active ? 'text-white' : 'text-gray-500 group-hover:text-gray-700',
            ]"
          />
        </div>
        <span class="font-medium">{{ label }}</span>
      </div>
      <div v-if="badge" class="flex-shrink-0">
        <span
          :class="[
            'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
            active ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800',
          ]"
        >
          {{ badge }}
        </span>
      </div>
    </div>
  </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  href: {
    type: String,
    required: true,
  },
  active: {
    type: Boolean,
    default: false,
  },
  label: {
    type: String,
    required: true,
  },
  badge: {
    type: [String, Number],
    default: null,
  },
  icon: {
    type: [String, Object, Function],
    default: null,
  },
});
</script>
