<template>
  <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <div class="flex flex-col lg:flex-row gap-4">
      <!-- Class Level Filter -->
      <div class="flex-1">
        <label class="block text-sm font-medium text-gray-700 mb-2"
          >Theo lớp học</label
        >
        <select
          v-model="localFilters.classLevel"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg"
        >
          <option value="">Tất cả lớp</option>
          <option value="1">Lớp 1</option>
          <option value="2">Lớp 2</option>
          <option value="3">Lớp 3</option>
          <option value="4">Lớp 4</option>
          <option value="5">Lớp 5</option>
        </select>
      </div>

      <!-- Subject Filter -->
      <div class="flex-1">
        <label class="block text-sm font-medium text-gray-700 mb-2"
          >Môn học</label
        >
        <select
          v-model="localFilters.subject"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg"
        >
          <option value="">Tất cả môn</option>
          <option value="math">Toán học</option>
          <option value="vietnamese">Tiếng Việt</option>
          <option value="english">Tiếng Anh</option>
          <option value="science">Khoa học</option>
        </select>
      </div>

      <!-- Exam Type Filter -->
      <div class="flex-1">
        <label class="block text-sm font-medium text-gray-700 mb-2"
          >Đề thi</label
        >
        <select
          v-model="localFilters.examType"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg"
        >
          <option value="">Tất cả đề thi</option>
          <option value="practice">Luyện tập</option>
          <option value="test">Kiểm tra</option>
          <option value="exam">Thi thử</option>
          <option value="competition">Thi đấu</option>
        </select>
      </div>

      <!-- Keyword Search -->
      <div class="flex-1">
        <label class="block text-sm font-medium text-gray-700 mb-2"
          >Từ khóa</label
        >
        <div class="relative">
          <input
            v-model="localFilters.keyword"
            type="text"
            placeholder="Nhập từ khóa tìm kiếm..."
            class="w-full px-3 py-2 pl-10 border border-gray-300 rounded-lg"
          />
          <svg
            class="absolute left-3 top-2.5 h-5 w-5 text-gray-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            ></path>
          </svg>
        </div>
      </div>

      <!-- Filter Actions -->
      <div class="flex items-end gap-2">
        <button
          @click="clearFilters"
          class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200"
        >
          Xóa
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  filters: {
    type: Object,
    default: () => ({
      classLevel: '',
      subject: '',
      examType: '',
      keyword: '',
    }),
  },
});

const emit = defineEmits(['update:filters', 'apply-filters', 'clear-filters']);

// Local reactive copy of filters
const localFilters = ref({ ...props.filters });

// Watch for changes in local filters and emit updates
watch(
  localFilters,
  newFilters => {
    emit('update:filters', newFilters);
  },
  { deep: true }
);

// Watch for changes in props and update local filters
watch(
  () => props.filters,
  newFilters => {
    localFilters.value = { ...newFilters };
  },
  { deep: true }
);

const clearFilters = () => {
  const emptyFilters = {
    classLevel: '',
    subject: '',
    examType: '',
    keyword: '',
  };
  localFilters.value = emptyFilters;
  emit('clear-filters', emptyFilters);
};
</script>

<style scoped></style>
