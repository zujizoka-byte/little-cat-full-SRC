<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">So sánh</h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Giá trị 1 <span class="text-red-500">*</span>
        </label>
        <input
          v-model.number="value1"
          type="number"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Toán tử <span class="text-red-500">*</span>
        </label>
        <select
          v-model="operator"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
          <option value=">">Lớn hơn (>)</option>
          <option value="<">Nhỏ hơn (<)</option>
          <option value="=">Bằng (=)</option>
          <option value=">=">Lớn hơn hoặc bằng (>=)</option>
          <option value="<=">Nhỏ hơn hoặc bằng (<=)</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Giá trị 2 <span class="text-red-500">*</span>
        </label>
        <input
          v-model.number="value2"
          type="number"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  modelValue: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['update:modelValue'])

const value1 = ref(props.modelValue.correct_answer?.values?.[0] || null)
const operator = ref(props.modelValue.correct_answer?.operator || '>')
const value2 = ref(props.modelValue.correct_answer?.values?.[1] || null)

watch([value1, operator, value2], () => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      operator: operator.value,
      values: [value1.value, value2.value]
    }
  })
})
</script>
