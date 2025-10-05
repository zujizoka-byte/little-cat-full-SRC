<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Chỉnh sửa bài thi</h1>
          <p class="text-sm text-gray-600">Cập nhật thông tin bài thi</p>
        </div>
      </div>
    </template>

    <div class="bg-white rounded-lg border border-gray-200 p-6">
      <FormQuiz
        v-model:value="model"
        :subjects="subjects"
        :topics="topics"
        :grade-levels="gradeLevels"
        :difficulties="difficulties"
        :processing="processing"
        submit-label="Cập nhật bài thi"
        @submit="onSubmit"
        @cancel="onCancel"
      />
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import FormQuiz from '@/Components/Admin/Quizs/FormQuiz.vue';

const props = defineProps({
  quiz: { type: Object, required: true },
  subjects: { type: Array, default: () => [] },
  topics: { type: Array, default: () => [] },
  gradeLevels: { type: Object, default: () => ({}) },
  difficulties: { type: Object, default: () => ({}) },
});

const processing = ref(false);
const model = ref({ ...props.quiz });

function onSubmit(payload) {
  processing.value = true;
  router.post(
    route('admin.quizzes.update', props.quiz.id),
    {
      ...payload,
      _method: 'put',
    },
    {
      forceFormData: true,
      onFinish: () => (processing.value = false),
    }
  );
}

function onCancel() {
  router.get(route('admin.quizzes.index'));
}
</script>
