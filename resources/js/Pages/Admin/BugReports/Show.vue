<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Chi tiết báo lỗi #{{ report.id }}
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            {{ report.user?.name || 'Người dùng' }} —
            {{ formatDateTime(report.created_at) }}
          </p>
        </div>
        <Link
          :href="route('admin.bug-reports.index')"
          class="px-3 py-2 sm:px-4 sm:py-2 bg-gray-600 text-white text-sm sm:text-base rounded-lg hover:bg-gray-700 transition-colors inline-flex items-center gap-2"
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
              d="M10 19l-7-7m0 0l7-7m-7 7h18"
            />
          </svg>
          Danh sách
        </Link>
      </div>
    </template>

    <div
      v-if="flashSuccess"
      class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 -mx-3 sm:mx-0"
    >
      {{ flashSuccess }}
    </div>

    <div class="space-y-6 -mx-3 sm:mx-0">
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin chung</h3>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
          <div>
            <dt class="text-gray-500">Người báo</dt>
            <dd class="mt-1 font-medium text-gray-900">
              {{ report.user?.name || '—' }}
            </dd>
            <dd class="text-gray-600">{{ report.user?.email || '' }}</dd>
          </div>
          <div>
            <dt class="text-gray-500">Khóa học</dt>
            <dd class="mt-1 font-medium text-gray-900">
              {{ report.course?.name || '—' }}
            </dd>
          </div>
          <div>
            <dt class="text-gray-500">Bài học</dt>
            <dd class="mt-1 font-medium text-gray-900">
              {{ report.lesson?.name || '—' }}
            </dd>
          </div>
          <div>
            <dt class="text-gray-500">Question ID</dt>
            <dd class="mt-1 font-medium text-gray-900">
              {{ report.question_id || '—' }}
            </dd>
          </div>
          <div>
            <dt class="text-gray-500">Thời gian báo</dt>
            <dd class="mt-1 text-gray-900">
              {{ formatDateTime(report.created_at) }}
            </dd>
          </div>
          <div>
            <dt class="text-gray-500">Cập nhật lần cuối</dt>
            <dd class="mt-1 text-gray-900">
              {{ formatDateTime(report.updated_at) }}
            </dd>
          </div>
        </dl>

        <div class="mt-4 flex flex-wrap gap-3">
          <a
            v-if="report.lesson_url"
            :href="report.lesson_url"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700"
          >
            Mở bài học ↗
          </a>
          <a
            v-if="report.screen_url && report.screen_url !== report.lesson_url"
            :href="report.screen_url"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
          >
            URL màn hình lỗi ↗
          </a>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-3">Nội dung báo lỗi</h3>
        <div
          class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-800 whitespace-pre-wrap"
        >
          {{ report.content }}
        </div>
      </div>

      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
          Cập nhật trạng thái
        </h3>
        <form
          @submit.prevent="submitStatus"
          class="flex flex-wrap items-end gap-4"
        >
          <div class="min-w-[14rem]">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Trạng thái
            </label>
            <select
              v-model="form.status"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': form.errors.status }"
            >
              <option
                v-for="opt in statusOptions"
                :key="opt.value"
                :value="opt.value"
              >
                {{ opt.label }}
              </option>
            </select>
            <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">
              {{ form.errors.status }}
            </p>
          </div>
          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Đang lưu...' : 'Lưu trạng thái' }}
          </button>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  report: { type: Object, required: true },
  statusOptions: { type: Array, default: () => [] },
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success || null);

const form = useForm({
  status: props.report.status,
});

const submitStatus = () => {
  form.put(route('admin.bug-reports.update', props.report.id), {
    preserveScroll: true,
  });
};

function formatDateTime(iso) {
  if (!iso) return '—';
  try {
    return new Date(iso).toLocaleString('vi-VN');
  } catch {
    return iso;
  }
}
</script>
