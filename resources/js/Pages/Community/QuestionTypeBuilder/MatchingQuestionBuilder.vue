<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung yêu cầu (ví dụ: Nối từ tiếng Anh với nghĩa tiếng Việt tương ứng...)"
      />
    </div>

    <div class="mb-8">
      <div class="flex items-center justify-between mb-4">
        <label class="block text-lg text-gray-700">Các cặp nối</label>
        <button
          type="button"
          @click="addPair"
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
          <span>Thêm cặp</span>
        </button>
      </div>

      <div class="space-y-4">
        <div
          v-for="(pair, index) in pairs"
          :key="index"
          class="flex items-start space-x-4 bg-gray-50 p-4 rounded-lg relative group"
        >
          <!-- Column A -->
          <div class="flex-1 space-y-2">
            <label class="block text-xs font-medium text-gray-500"
              >Cột A (Nguồn)</label
            >
            <div class="flex space-x-2">
              <!-- Type Selector A -->
              <select
                v-model="pair.a_type"
                class="w-24 text-xs border border-gray-300 rounded focus:ring-blue-500"
              >
                <option value="text">Chữ</option>
                <option value="image">Ảnh</option>
              </select>

              <div class="flex-1 max-w-xs">
                <input
                  v-if="pair.a_type === 'text'"
                  v-model="pair.a_content"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-blue-500"
                  placeholder="Nội dung A..."
                />
                <div v-else class="relative">
                  <button
                    type="button"
                    @click="openMediaModal(index, 'a')"
                    class="w-full px-3 py-2 border border-gray-300 rounded bg-white text-left text-gray-500 flex items-center justify-between"
                  >
                    <span class="truncate">{{
                      pair.a_content ? 'Đã chọn ảnh' : 'Chọn ảnh...'
                    }}</span>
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
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                      />
                    </svg>
                  </button>
                  <img
                    v-if="pair.a_content"
                    :src="pair.a_content"
                    class="mt-2 h-10 w-auto object-contain bg-white border p-1 rounded"
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- Connector Icon -->
          <div class="pt-8 text-gray-400">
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
                d="M14 5l7 7m0 0l-7 7m7-7H3"
              />
            </svg>
          </div>

          <!-- Column B -->
          <div class="flex-1 space-y-2">
            <label class="block text-xs font-medium text-gray-500"
              >Cột B (Đích)</label
            >
            <div class="flex space-x-2">
              <!-- Type Selector B -->
              <select
                v-model="pair.b_type"
                class="w-24 text-xs border border-gray-300 rounded focus:ring-blue-500"
              >
                <option value="text">Chữ</option>
                <option value="image">Ảnh</option>
              </select>

              <div class="flex-1 max-w-xs">
                <input
                  v-if="pair.b_type === 'text'"
                  v-model="pair.b_content"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-blue-500"
                  placeholder="Nội dung B..."
                />
                <div v-else class="relative">
                  <button
                    type="button"
                    @click="openMediaModal(index, 'b')"
                    class="w-full px-3 py-2 border border-gray-300 rounded bg-white text-left text-gray-500 flex items-center justify-between"
                  >
                    <span class="truncate">{{
                      pair.b_content ? 'Đã chọn ảnh' : 'Chọn ảnh...'
                    }}</span>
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
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                      />
                    </svg>
                  </button>
                  <img
                    v-if="pair.b_content"
                    :src="pair.b_content"
                    class="mt-2 h-10 w-auto object-contain bg-white border p-1 rounded"
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- Delete Button -->
          <button
            @click="removePair(index)"
            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow-md opacity-0 group-hover:opacity-100 transition-opacity"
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
const pairs = ref([
  {
    id: Date.now(),
    a_type: 'text',
    a_content: '',
    b_type: 'text',
    b_content: '',
  },
]);
const showMediaModal = ref(false);
const activeMediaIndex = ref(null);
const activeMediaSide = ref(null); // 'a' or 'b'

const addPair = () => {
  pairs.value.push({
    id: Date.now() + Math.random(),
    a_type: 'text',
    a_content: '',
    b_type: 'text',
    b_content: '',
  });
};

const removePair = index => {
  pairs.value.splice(index, 1);
};

const openMediaModal = (index, side) => {
  activeMediaIndex.value = index;
  activeMediaSide.value = side;
  showMediaModal.value = true;
};

const handleMediaSelection = images => {
  if (images && images.length > 0) {
    // MediaFile component trả về mảng images có field `url`
    const url = images[0].url;
    if (activeMediaIndex.value !== null && activeMediaSide.value) {
      if (activeMediaSide.value === 'a') {
        pairs.value[activeMediaIndex.value].a_content = url;
      } else {
        pairs.value[activeMediaIndex.value].b_content = url;
      }
    }
  }
};

onMounted(() => {
  if (props.initialData?.question_text) {
    questionText.value = props.initialData.question_text;
  }
  if (props.initialData?.question_data?.pairs) {
    pairs.value = props.initialData.question_data.pairs;
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data?.pairs)
      pairs.value = newData.question_data.pairs;
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'matching',
        pairs: pairs.value,
      },
      correct_answer: {
        pairs: pairs.value, // The formulated pairs are by definition the correct matches
      },
    };
  },
});
</script>
