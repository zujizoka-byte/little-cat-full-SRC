<template>
  <div class="multiple-choice-question">
      <div class="text-center mb-8">
        <!-- Display image if content_type is image -->
        <div v-if="question.content_type === 'image'" class="mb-8">
          <img
            :src="resolveQuestionImageUrl(question.question_text)"
            :alt="'Question image'"
            class="max-w-full h-auto max-h-96 mx-auto rounded-lg shadow-lg"
          />
        </div>
        <!-- Display text if content_type is not image -->
        <div v-else class="text-2xl text-gray-800 mb-8">{{ question.question_text }}</div>

      <!-- Options Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto">
        <button
          v-for="(option, index) in options"
          :key="index"
          @click="selectOption(option)"
          :class="[
            'p-5 rounded-lg border border-gray-200 border-dashed transition-colors duration-200 text-left',
            selectedOption === option
              ? 'border border-purple-800 text-purple-700'
              : 'border border-gray-200 border-dashed hover:border-purple-700'
          ]"
        >
          <div class="flex items-center ">
            <div class="w-8 h-8 rounded-full border-2 mr-4 flex items-center justify-center flex-shrink-0 mt-1"
                 :class="selectedOption === option ? 'border-purple-500 bg-purple-500 text-white' : 'border-gray-300'">
              {{ String.fromCharCode(65 + index) }}
            </div>
            <div class="text-lg">
              <template v-if="isImageOption(option)">
                <img :src="resolveImageUrl(option)" alt="option image" class="max-h-24 rounded" />
              </template>
              <template v-else>
                {{ option }}
              </template>
            </div>
          </div>
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  question: Object,
  userAnswer: [String, null]
})

const emit = defineEmits(['answer'])

const selectedOption = ref(props.userAnswer || null)

const rawOptions = computed(() => props.question.options || [])
const options = computed(() => {
  if (rawOptions.value.length > 0) {
    return rawOptions.value.map(option => option.content)
  }
  return ['A', 'B', 'C', 'D']
})

const selectOption = (option) => {
  selectedOption.value = option
  emit('answer', props.question.id, option)
}

// Watch for external changes to userAnswer
watch(() => props.userAnswer, (newValue) => {
  selectedOption.value = newValue
})

// Watch for question changes to reset selection
watch(() => props.question, () => {
  selectedOption.value = null
}, { deep: true })

function isImageOption(content) {
  const item = rawOptions.value.find(o => o.content === content)
  return item && item.option_type === 'image'
}

function resolveImageUrl(path) {
  if (!path) return ''
  if (/^https?:\/\//.test(path)) return path
  return `/storage/${path}`
}

function resolveQuestionImageUrl(path) {
  if (!path) return ''
  if (/^https?:\/\//.test(path)) return path
  return `/storage/${path}`
}
</script>

<style scoped>
.hover\:scale-102:hover {
  transform: scale(1.02);
}
</style>
