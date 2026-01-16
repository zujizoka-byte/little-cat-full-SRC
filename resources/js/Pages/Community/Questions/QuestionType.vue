<template>
  <div class="flex items-center space-x-2">
    <div class="flex items-center space-x-2 bg-gray-100 px-3 py-1 rounded-lg">
      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
        <path
          d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"
        />
      </svg>
      <v-select
        :model-value="modelValue"
        @update:model-value="$emit('update:modelValue', $event)"
        :options="options"
        :reduce="option => option.value"
        label="label"
        :clearable="true"
        :searchable="true"
        placeholder="Chọn loại câu hỏi"
        class="vs-select-custom"
      />
    </div>
  </div>
</template>

<script setup>
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

defineProps({
  modelValue: {
    type: String,
    required: true,
  },
});

defineEmits(['update:modelValue']);

const options = [
  { value: 'matched_group', label: 'Phân nhóm' },
  { value: 'multiple_choice', label: 'Multiple Choice' },
  { value: 'fill_blank', label: 'Fill Blank' },
  { value: 'drag_drop', label: 'Drag Drop' },
  { value: 'image_selection', label: 'Image Selection' },
  { value: 'clock_interactive', label: 'Clock Interactive' },
  { value: 'ordering', label: 'Ordering' },
  { value: 'matching', label: 'Matching' },
  { value: 'true_false', label: 'True False' },
  { value: 'calculation', label: 'Calculation' },
  { value: 'fill_sequence', label: 'Fill Sequence' },
  { value: 'comparison', label: 'Comparison' },
  { value: 'sort_numbers', label: 'Sort Numbers' },
  { value: 'word_problem', label: 'Word Problem' },
  { value: 'select_number', label: 'Select Number' },
  { value: 'interactive_coloring', label: 'Interactive Coloring' },
  { value: 'unscramble_word', label: 'Sắp xếp chữ cái' },
];
</script>

<style scoped>
.vs-select-custom {
  min-width: 250px;
}

:deep(.vs-select-custom .vs__dropdown-toggle) {
  min-width: 250px;
  border: none !important;
  box-shadow: none !important;
}

:deep(.vs-select-custom .vs__dropdown-toggle:focus) {
  border: none !important;
  box-shadow: none !important;
}

:deep(.vs-select-custom .vs__selected-options) {
  min-width: 0;
  flex: 1;
}

:deep(.vs-select-custom .vs__selected) {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

:deep(.vs-select-custom .vs__actions) {
  flex-shrink: 0;
}

:deep(.vs-select-custom) {
  border: none !important;
}

:deep(.vs-select-custom.vs--open .vs__dropdown-toggle) {
  border: none !important;
  box-shadow: none !important;
}
</style>
