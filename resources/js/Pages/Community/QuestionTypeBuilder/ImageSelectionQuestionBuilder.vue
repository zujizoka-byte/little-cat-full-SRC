<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung yêu cầu (ví dụ: Chọn những bức ảnh có con mèo...)"
      />
    </div>

    <div class="mb-8">
      <div class="flex items-center justify-between mb-4">
        <label class="block text-lg text-gray-700">Danh sách hình ảnh</label>
        <button
          type="button"
          @click="showMediaModal = true"
          class="px-4 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors flex items-center space-x-2"
        >
          <svg
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 6v6m0 0v6m0-6h6m-6 0H6"
            />
          </svg>
          <span>Thêm ảnh</span>
        </button>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div
          v-for="(image, index) in images"
          :key="index"
          class="relative group border-2 rounded-lg cursor-pointer overflow-hidden transition-all"
          :class="
            isCorrect(image.id)
              ? 'border-green-500 ring-2 ring-green-200'
              : 'border-gray-200 hover:border-blue-300'
          "
          @click="toggleCorrect(image.id)"
        >
          <div
            class="aspect-w-16 aspect-h-9 bg-gray-100 flex items-center justify-center"
          >
            <img :src="image.url" class="object-cover w-full h-full" />
          </div>

          <!-- Label Checkbox -->
          <div class="p-2 text-center bg-white border-t">
            <span
              class="text-sm font-medium"
              :class="isCorrect(image.id) ? 'text-green-600' : 'text-gray-600'"
            >
              {{ isCorrect(image.id) ? 'Đáp án đúng' : 'Đáp án sai' }}
            </span>
          </div>

          <!-- Delete Button -->
          <button
            @click.stop="removeImage(index)"
            class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 shadow-md opacity-0 group-hover:opacity-100 transition-opacity z-10"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>

          <!-- Checkmark Overlay -->
          <div
            v-if="isCorrect(image.id)"
            class="absolute top-2 left-2 bg-green-500 text-white rounded-full p-1 shadow-md z-10"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <MediaFile
      v-model:show="showMediaModal"
      media-type="image"
      @select="handleAddImages"
    />
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import MediaFile from '@/Components/MediaFile.vue';

const props = defineProps({
  initialData: {
    type: Object,
    default: () => ({
      question_data: {},
      correct_answer: {},
    }),
  },
});

const questionText = ref('');
const images = ref([]);
const correctIds = ref([]);
const showMediaModal = ref(false);

const handleAddImages = selectedImages => {
  if (selectedImages && selectedImages.length > 0) {
    selectedImages.forEach(img => {
      images.value.push({
        id: Date.now() + Math.random(),
        url: img.original_url,
        caption: '',
      });
    });
  }
};

const removeImage = index => {
  const id = images.value[index].id;
  images.value.splice(index, 1);
  correctIds.value = correctIds.value.filter(cId => cId !== id);
};

const isCorrect = id => correctIds.value.includes(id);

const toggleCorrect = id => {
  if (isCorrect(id)) {
    correctIds.value = correctIds.value.filter(cId => cId !== id);
  } else {
    correctIds.value.push(id);
  }
};

onMounted(() => {
  if (props.initialData?.question_text)
    questionText.value = props.initialData.question_text;
  if (props.initialData?.question_data?.images)
    images.value = props.initialData.question_data.images;
  if (props.initialData?.correct_answer?.correct_ids)
    correctIds.value = props.initialData.correct_answer.correct_ids;
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data?.images)
      images.value = newData.question_data.images;
    if (newData?.correct_answer?.correct_ids)
      correctIds.value = newData.correct_answer.correct_ids;
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'image_selection',
        images: images.value,
      },
      correct_answer: {
        correct_ids: correctIds.value,
      },
    };
  },
});
</script>
