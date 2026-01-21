<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung yêu cầu (ví dụ: Kéo các từ vào đúng vị trí...)"
      />
    </div>

    <div class="mb-8">
      <div class="flex items-center justify-between mb-4">
        <label class="block text-lg text-gray-700">Cấu hình kéo thả</label>
        <button
          type="button"
          @click="addItem"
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
          <span>Thêm Item</span>
        </button>
      </div>

      <!-- Drag Items List -->
      <div class="space-y-4">
        <div
          v-for="(item, index) in items"
          :key="index"
          class="bg-gray-50 border p-4 rounded-lg flex flex-col space-y-3 relative group"
        >
          <div class="flex items-center space-x-4">
            <!-- Item content -->
            <div class="flex-1">
              <label class="text-xs font-semibold text-gray-500 uppercase"
                >Vật thể (Kéo)</label
              >
              <input
                type="text"
                v-model="item.drag_content"
                class="w-full mt-1 px-3 py-2 border border-blue-300 rounded focus:ring-blue-500"
                placeholder="Nội dung kéo..."
              />
            </div>

            <!-- Connection Icon -->
            <div class="text-gray-400 pt-5">
              <svg
                class="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M17 8l4 4m0 0l-4 4m4-4H3"
                />
              </svg>
            </div>

            <!-- Target content -->
            <div class="flex-1">
              <label class="text-xs font-semibold text-gray-500 uppercase"
                >Khu vực đích (Thả)</label
              >
              <div class="flex space-x-2 mt-1">
                <input
                  type="text"
                  v-model="item.target_content"
                  class="w-full px-3 py-2 border border-green-300 rounded focus:ring-green-500"
                  placeholder="Tên/Mô tả khu vực đích..."
                />
                <!-- Optional Image for target -->
                <button
                  @click="openMediaModal(index)"
                  class="px-3 py-2 border rounded bg-white hover:bg-gray-50"
                  title="Chọn ảnh cho đích"
                >
                  <svg
                    class="w-5 h-5 text-gray-500"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                  </svg>
                </button>
              </div>
              <div v-if="item.target_image" class="mt-2 relative inline-block">
                <img
                  :src="item.target_image"
                  class="h-16 w-auto rounded border"
                />
                <button
                  @click="item.target_image = null"
                  class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full p-0.5"
                >
                  <svg
                    class="w-3 h-3"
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
              </div>
            </div>
          </div>

          <!-- Delete Button -->
          <button
            @click="removeItem(index)"
            class="absolute top-2 right-2 text-red-400 hover:text-red-600 p-1"
          >
            <svg
              class="w-5 h-5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
              />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <MediaFile
      v-model:show="showMediaModal"
      media-type="image"
      @select="handleMediaSelection"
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
const items = ref([
  { id: Date.now(), drag_content: '', target_content: '', target_image: null },
]);
const showMediaModal = ref(false);
const activeIndex = ref(null);

const addItem = () => {
  items.value.push({
    id: Date.now() + Math.random(),
    drag_content: '',
    target_content: '',
    target_image: null,
  });
};

const removeItem = index => {
  items.value.splice(index, 1);
};

const openMediaModal = index => {
  activeIndex.value = index;
  showMediaModal.value = true;
};

const handleMediaSelection = images => {
  if (images && images.length > 0 && activeIndex.value !== null) {
    items.value[activeIndex.value].target_image = images[0].original_url;
  }
};

onMounted(() => {
  if (props.initialData?.question_text)
    questionText.value = props.initialData.question_text;
  if (props.initialData?.question_data?.items)
    items.value = props.initialData.question_data.items;
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data?.items)
      items.value = newData.question_data.items;
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'drag_drop',
        items: items.value,
      },
      correct_answer: {
        matches: items.value.map(item => ({
          drag: item.drag_content,
          target: item.target_content,
        })),
      },
    };
  },
});
</script>
