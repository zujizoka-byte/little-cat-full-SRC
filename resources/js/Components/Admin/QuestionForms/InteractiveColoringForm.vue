<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Tô màu tương tác</h3>

    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Màu sắc đúng
        </label>
        <div class="space-y-2">
          <div
            v-for="(color, index) in localColors"
            :key="index"
            class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg"
          >
            <span class="text-sm font-medium text-gray-600 w-8">Màu {{ index + 1 }}:</span>

            <input
              v-model="color.value"
              type="color"
              class="w-12 h-8 border border-gray-300 rounded"
            >

            <input
              v-model="color.name"
              type="text"
              placeholder="Tên màu"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

            <button
              type="button"
              @click="removeColor(index)"
              class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
              :disabled="localColors.length <= 1"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </button>
          </div>
        </div>

        <button
          type="button"
          @click="addColor"
          class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors flex items-center justify-center space-x-2 mt-2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          <span>Thêm màu</span>
        </button>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Vùng tô màu
        </label>
        <div class="space-y-2">
          <div
            v-for="(area, index) in localAreas"
            :key="index"
            class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg"
          >
            <span class="text-sm font-medium text-gray-600 w-8">Vùng {{ index + 1 }}:</span>

            <input
              v-model="area.name"
              type="text"
              placeholder="Tên vùng"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

            <input
              v-model="area.coordinates"
              type="text"
              placeholder="Tọa độ (x,y,w,h)"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

            <button
              type="button"
              @click="removeArea(index)"
              class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
              :disabled="localAreas.length <= 1"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </button>
          </div>
        </div>

        <button
          type="button"
          @click="addArea"
          class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors flex items-center justify-center space-x-2 mt-2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          <span>Thêm vùng</span>
        </button>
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

const localColors = ref([
  { value: '#ff0000', name: 'Đỏ' }
])

const localAreas = ref([
  { name: 'Vùng 1', coordinates: '0,0,100,100' }
])

// Initialize with existing data
if (props.modelValue.correct_answer?.colors && props.modelValue.correct_answer.colors.length > 0) {
  localColors.value = props.modelValue.correct_answer.colors.map(color => ({
    value: color.value || '#ff0000',
    name: color.name || 'Màu'
  }))
}

if (props.modelValue.correct_answer?.areas && props.modelValue.correct_answer.areas.length > 0) {
  localAreas.value = props.modelValue.correct_answer.areas.map(area => ({
    name: area.name || 'Vùng',
    coordinates: area.coordinates || '0,0,100,100'
  }))
}

// Watch for changes and emit
watch([localColors, localAreas], () => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      colors: localColors.value,
      areas: localAreas.value
    }
  })
}, { deep: true })

const addColor = () => {
  localColors.value.push({ value: '#000000', name: 'Màu mới' })
}

const removeColor = (index) => {
  if (localColors.value.length > 1) {
    localColors.value.splice(index, 1)
  }
}

const addArea = () => {
  localAreas.value.push({ name: 'Vùng mới', coordinates: '0,0,100,100' })
}

const removeArea = (index) => {
  if (localAreas.value.length > 1) {
    localAreas.value.splice(index, 1)
  }
}
</script>
