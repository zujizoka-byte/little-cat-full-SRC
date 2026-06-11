<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4"
      >
        <div class="flex items-start gap-4 min-w-0">
          <div
            class="h-14 w-14 flex-shrink-0 overflow-hidden rounded-xl border border-gray-200 bg-gray-50"
          >
            <img
              v-if="course.image_url"
              :src="course.image_url"
              :alt="course.name"
              class="h-full w-full object-cover"
            />
          </div>
          <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 truncate">
              Bài học — {{ course.name }}
            </h1>
            <p class="text-sm text-gray-600">
              Kéo thả để sắp xếp · {{ localLessons.length }} bài học
            </p>
          </div>
        </div>
        <div class="flex flex-wrap gap-2">
          <button
            type="button"
            class="px-3 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700"
            @click="importModalOpen = true"
          >
            Import lesson
          </button>
          <Link
            :href="route('admin.stories.edit', course.id)"
            class="px-3 py-2 border border-gray-300 text-gray-700 text-sm rounded-lg hover:bg-gray-50"
          >
            Sửa story
          </Link>
          <Link
            :href="route('admin.stories.index')"
            class="px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700"
          >
            Danh sách Stories
          </Link>
        </div>
      </div>
    </template>

    <div
      v-if="statusMessage"
      class="mb-4 rounded-lg border px-4 py-3 text-sm"
      :class="
        statusType === 'error'
          ? 'border-red-200 bg-red-50 text-red-800'
          : 'border-green-200 bg-green-50 text-green-800'
      "
    >
      {{ statusMessage }}
    </div>

    <div
      v-if="reordering"
      class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm text-blue-800"
    >
      Đang lưu thứ tự bài học...
    </div>

    <div
      v-if="!localLessons.length"
      class="rounded-lg border border-dashed border-gray-300 bg-white p-12 text-center"
    >
      <p class="text-gray-500 text-sm">Story này chưa có bài học nào.</p>
    </div>

    <VueDraggable
      v-else
      v-model="localLessons"
      handle=".lesson-drag-handle"
      :animation="180"
      ghost-class="opacity-40"
      class="space-y-2"
      @end="persistLessonOrder"
    >
      <div
        v-for="(lesson, index) in localLessons"
        :key="lesson.id"
        class="rounded-xl border border-gray-200 bg-white overflow-hidden"
      >
        <div class="flex items-stretch">
          <button
            type="button"
            class="lesson-drag-handle flex w-10 flex-shrink-0 cursor-grab items-center justify-center border-r border-gray-100 bg-gray-50 text-gray-400 hover:bg-gray-100 hover:text-gray-600 active:cursor-grabbing"
            aria-label="Kéo để sắp xếp"
            @click.prevent
          >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
              <circle cx="9" cy="6" r="1.25" />
              <circle cx="15" cy="6" r="1.25" />
              <circle cx="9" cy="12" r="1.25" />
              <circle cx="15" cy="12" r="1.25" />
              <circle cx="9" cy="18" r="1.25" />
              <circle cx="15" cy="18" r="1.25" />
            </svg>
          </button>

          <div class="flex flex-1 items-center gap-3 px-4 py-3 min-w-0">
            <span
              class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-800"
            >
              {{ index + 1 }}
            </span>

            <h3 class="min-w-0 flex-1 font-medium text-gray-900 truncate">
              {{ lesson.name }}
            </h3>

            <div class="flex flex-shrink-0 items-center gap-1">
              <button
                type="button"
                class="rounded-lg px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50"
                @click="startEdit(lesson)"
              >
                {{ editingId === lesson.id ? 'Đang sửa' : 'Edit' }}
              </button>
              <button
                type="button"
                class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50"
                :disabled="deletingId === lesson.id"
                @click="deleteLesson(lesson)"
              >
                Delete
              </button>
            </div>
          </div>
        </div>

        <div
          v-if="editingId === lesson.id"
          class="border-t border-gray-100 bg-gray-50 px-4 py-4 sm:pl-14"
        >
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-5xl">
            <div class="lg:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Tên bài học
              </label>
              <input
                v-model="editForm.name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white"
              />
              <p v-if="editErrors.name" class="mt-1 text-sm text-red-600">
                {{ editErrors.name }}
              </p>
              <p v-if="editErrors.video_id" class="mt-1 text-sm text-red-600">
                {{ editErrors.video_id }}
              </p>
            </div>

            <AdminVideoPicker
              :key="'orig-' + lesson.id"
              v-model="editForm.video_id"
              :initial-model-value="editSnapshot.video_id"
              :initial-video="editSnapshot.video"
              label="Video gốc"
              mode="original"
              clearable
            />

            <AdminVideoPicker
              :key="'acting-' + lesson.id"
              v-model="editForm.voice_acting_file"
              :initial-model-value="editSnapshot.voice_acting_file"
              :initial-video="editSnapshot.video"
              label="Voice acting"
              mode="acting"
              clearable
            />

            <div class="lg:col-span-2 flex gap-2">
              <button
                type="button"
                class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 disabled:opacity-50"
                :disabled="savingId === lesson.id"
                @click="saveLesson(lesson)"
              >
                {{ savingId === lesson.id ? 'Đang lưu...' : 'Lưu' }}
              </button>
              <button
                type="button"
                class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm rounded-lg hover:bg-gray-50"
                @click="cancelEdit"
              >
                Hủy
              </button>
            </div>
          </div>
        </div>
      </div>
    </VueDraggable>

    <StoryLessonImportModal
      :open="importModalOpen"
      :course-id="course.id"
      @close="importModalOpen = false"
      @imported="handleImportComplete"
    />
  </AdminLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { VueDraggable } from 'vue-draggable-plus';
import axios from 'axios';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import AdminVideoPicker from '@/Components/Admin/Stories/AdminVideoPicker.vue';
import StoryLessonImportModal from '@/Components/Admin/Stories/StoryLessonImportModal.vue';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  course: Object,
  lessons: Array,
});

const { confirm } = useAlert();

const mapLessons = lessons =>
  (lessons || []).map(lesson => ({
    ...lesson,
    video: lesson.video ?? null,
  }));

const localLessons = ref(mapLessons(props.lessons));

watch(
  () => props.lessons,
  lessons => {
    localLessons.value = mapLessons(lessons);
  }
);
const editingId = ref(null);
const savingId = ref(null);
const deletingId = ref(null);
const reordering = ref(false);
const statusMessage = ref('');
const statusType = ref('success');
const editErrors = ref({});

const importModalOpen = ref(false);

const editSnapshot = ref({
  video_id: '',
  voice_acting_file: '',
  video: null,
});

const editForm = ref({
  name: '',
  video_id: '',
  voice_acting_file: '',
});

const handleImportComplete = data => {
  const stats = data.stats || {};
  const parts = [];
  if (stats.videos_path_fixed) {
    parts.push(`${stats.videos_path_fixed} video đã sửa path`);
  }
  if (stats.lessons_created) {
    parts.push(`${stats.lessons_created} lesson mới`);
  }
  if (stats.lessons_updated) {
    parts.push(`${stats.lessons_updated} lesson cập nhật`);
  }
  if (stats.lessons_linked) {
    parts.push(`${stats.lessons_linked} lesson đã liên kết`);
  }
  if (stats.s3_public_set) {
    parts.push(`${stats.s3_public_set} file S3 đã public`);
  }
  if (stats.s3_public_failed) {
    parts.push(`${stats.s3_public_failed} file S3 public thất bại`);
  }
  showStatus(
    parts.length
      ? `${data.message || 'Xong'}: ${parts.join(', ')}.`
      : data.message || 'Hoàn tất.',
    'success'
  );
  router.reload({ only: ['lessons'] });
};

const showStatus = (message, type = 'success') => {
  statusMessage.value = message;
  statusType.value = type;
  setTimeout(() => {
    statusMessage.value = '';
  }, 3500);
};

const startEdit = lesson => {
  if (editingId.value === lesson.id) return;
  editingId.value = lesson.id;
  editErrors.value = {};
  editSnapshot.value = {
    video_id: lesson.video_id || '',
    voice_acting_file: lesson.video?.voice_acting_file || '',
    video: lesson.video ? { ...lesson.video } : null,
  };
  editForm.value = {
    name: lesson.name,
    video_id: editSnapshot.value.video_id,
    voice_acting_file: editSnapshot.value.voice_acting_file,
  };
};

const cancelEdit = () => {
  editingId.value = null;
  editErrors.value = {};
};

const saveLesson = async lesson => {
  savingId.value = lesson.id;
  editErrors.value = {};

  try {
    const { data } = await axios.put(
      route('admin.stories.lessons.update', {
        course: props.course.id,
        lesson: lesson.id,
      }),
      editForm.value
    );

    const idx = localLessons.value.findIndex(l => l.id === lesson.id);
    if (idx !== -1) {
      localLessons.value[idx] = {
        ...localLessons.value[idx],
        ...data.lesson,
        video: data.lesson.video ?? null,
      };
    }

    editingId.value = null;
    showStatus(data.message || 'Đã lưu bài học.');
  } catch (err) {
    if (err.response?.status === 422) {
      editErrors.value = err.response.data.errors || {};
    }
    showStatus(
      err.response?.data?.message || 'Không thể lưu bài học.',
      'error'
    );
  } finally {
    savingId.value = null;
  }
};

const deleteLesson = async lesson => {
  const ok = await confirm(
    'Xác nhận xóa',
    `Xóa bài học "${lesson.name}"?`,
    'Xóa',
    'Hủy'
  );
  if (!ok) return;

  deletingId.value = lesson.id;

  try {
    await axios.delete(
      route('admin.stories.lessons.destroy', {
        course: props.course.id,
        lesson: lesson.id,
      })
    );

    localLessons.value = localLessons.value.filter(l => l.id !== lesson.id);
    if (editingId.value === lesson.id) cancelEdit();
    showStatus('Đã xóa bài học.');
  } catch (err) {
    showStatus(
      err.response?.data?.message || 'Không thể xóa bài học.',
      'error'
    );
  } finally {
    deletingId.value = null;
  }
};

const persistLessonOrder = async () => {
  reordering.value = true;

  try {
    await axios.put(
      route('admin.stories.lessons.reorder', { course: props.course.id }),
      {
        lesson_ids: localLessons.value.map(l => l.id),
      }
    );
    showStatus('Đã lưu thứ tự bài học.');
  } catch (err) {
    showStatus(err.response?.data?.message || 'Không thể lưu thứ tự.', 'error');
  } finally {
    reordering.value = false;
  }
};
</script>
