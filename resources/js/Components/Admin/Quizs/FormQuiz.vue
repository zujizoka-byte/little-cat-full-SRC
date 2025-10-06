<template>
  <form
    @submit.prevent="handleSubmit"
    class="space-y-4"
    enctype="multipart/form-data"
  >
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1"
          >Tiêu đề</label
        >
        <input
          v-model="form.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
          required
        />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1"
          >Chủ đề</label
        >
        <select
          v-model="form.topic_id"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
        >
          <option :value="null">Chọn chủ đề (tùy chọn)</option>
          <option v-for="topic in topics" :key="topic.id" :value="topic.id">
            {{ topic.name }}
          </option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1"
          >Môn học</label
        >
        <select
          v-model="form.subject_id"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
        >
          <option :value="null">—</option>
          <option
            v-for="subject in subjects"
            :key="subject.id"
            :value="subject.id"
          >
            {{ subject.name }}
          </option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1"
          >Khối lớp</label
        >
        <select
          v-model="form.grade_level"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
        >
          <option :value="null">—</option>
          <option
            v-for="(label, value) in gradeLevels"
            :key="value"
            :value="value"
          >
            {{ label }}
          </option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1"
          >Độ khó</label
        >
        <select
          v-model.number="form.difficulty"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
        >
          <option :value="null">—</option>
          <option
            v-for="(label, value) in difficulties"
            :key="value"
            :value="Number(value)"
          >
            {{ label }}
          </option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1"
          >Thời gian (phút)</label
        >
        <input
          v-model.number="form.time_limit"
          type="number"
          min="1"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
        />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1"
          >Số câu hỏi</label
        >
        <input
          v-model.number="form.total_questions"
          type="number"
          min="0"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
        />
      </div>

      <div class="flex items-center space-x-2 mt-2">
        <input
          id="is_active"
          v-model="form.is_active"
          type="checkbox"
          class="h-4 w-4 text-blue-600 border-gray-300 rounded"
        />
        <label for="is_active" class="text-sm text-gray-700"
          >Đang hoạt động</label
        >
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
      <textarea
        v-model="form.description"
        rows="4"
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
      />
    </div>

    <!-- SEO Settings -->
    <div class="bg-gray-50 rounded-lg p-4">
      <h3 class="text-lg font-medium text-gray-900 mb-4">Cài đặt SEO</h3>

      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            SEO Title
          </label>
          <input
            v-model="form.seo_title"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="Nhập tiêu đề SEO"
          />
          <p class="mt-1 text-sm text-gray-500">
            Tiêu đề SEO giúp tối ưu hóa kết quả tìm kiếm. Độ dài khuyến nghị:
            50-60 ký tự.
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            SEO Description
          </label>
          <textarea
            v-model="form.seo_description"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="Nhập mô tả SEO"
          />
          <p class="mt-1 text-sm text-gray-500">
            Mô tả SEO hiển thị trong kết quả tìm kiếm. Độ dài khuyến nghị:
            150-160 ký tự.
          </p>
        </div>
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1"
        >Ảnh đại diện</label
      >
      <input type="file" accept="image/*" @change="onFileChange" />
      <div v-if="previewUrl || initialImageUrl" class="mt-2 space-y-2">
        <img
          :src="previewUrl || initialImageUrl"
          alt="preview"
          class="w-32 h-32 object-cover"
        />
      </div>
    </div>

    <div class="flex justify-end space-x-2 pt-2">
      <button
        type="button"
        class="px-4 py-2 rounded-lg border"
        @click="$emit('cancel')"
      >
        Hủy
      </button>
      <button
        type="submit"
        class="px-4 py-2 rounded-lg bg-blue-600 text-white"
        :disabled="processing"
      >
        {{ submitLabel }}
      </button>
    </div>
  </form>
</template>

<script setup>
import { reactive, watch, computed, ref, onBeforeUnmount } from 'vue';

const props = defineProps({
  value: { type: Object, default: () => ({}) },
  subjects: { type: Array, default: () => [] },
  topics: { type: Array, default: () => [] },
  gradeLevels: { type: Object, default: () => ({}) },
  difficulties: { type: Object, default: () => ({}) },
  processing: { type: Boolean, default: false },
  submitLabel: { type: String, default: 'Lưu' },
});

const emit = defineEmits(['submit', 'cancel', 'update:value']);

const form = reactive({
  title: '',
  description: '',
  feature_image: null,
  seo_title: '',
  seo_description: '',
  topic_id: null,
  subject_id: null,
  grade_level: null,
  difficulty: null,
  time_limit: null,
  total_questions: 0,
  is_active: true,
});

const previewUrl = ref(null);
const initialImageUrl = ref(null);
const initialized = ref(false);

watch(
  () => props.value,
  val => {
    if (!val) return;
    // Initialize from props only once to avoid wiping user input/preview before save
    if (!initialized.value) {
      Object.assign(form, {
        title: val.title ?? '',
        description: val.description ?? '',
        feature_image: null,
        seo_title: val.seo_title ?? '',
        seo_description: val.seo_description ?? '',
        topic_id: val.topic_id ?? null,
        subject_id: val.subject_id ?? null,
        grade_level: val.grade_level ?? null,
        difficulty: val.difficulty ?? null,
        time_limit: val.time_limit ?? null,
        total_questions: val.total_questions ?? 0,
        is_active: val.is_active ?? true,
      });
      // Derive initial image url from existing data if present
      if (val.feature_image) {
        initialImageUrl.value = val.feature_image;
      } else {
        initialImageUrl.value = null;
      }
      initialized.value = true;
    }
  },
  { immediate: true }
);

watch(form, () => emit('update:value', { ...form }), { deep: true });

function handleSubmit() {
  const payload = { ...form };
  // If no new file selected, don't send feature_image so backend keeps old
  if (!(payload.feature_image instanceof File)) {
    delete payload.feature_image;
  }
  emit('submit', payload);
}

function onFileChange(e) {
  const file = e.target.files?.[0];
  form.feature_image = file || null;
  if (file) {
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
    previewUrl.value = URL.createObjectURL(file);
  } else {
    previewUrl.value = null;
  }
}

onBeforeUnmount(() => {
  if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
});
</script>
