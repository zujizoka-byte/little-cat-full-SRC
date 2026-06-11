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
                class="rounded-lg px-3 py-1.5 text-xs font-medium text-violet-700 hover:bg-violet-50"
                @click="openVideoModal(lesson)"
              >
                Video
              </button>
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
          <div class="grid grid-cols-1 gap-4 max-w-2xl">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Tên bài học
              </label>
              <input
                v-model="editForm.name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
              <p v-if="editErrors.name" class="mt-1 text-sm text-red-600">
                {{ editErrors.name }}
              </p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                SEO Title
              </label>
              <input
                v-model="editForm.seo_tittle"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                SEO Description
              </label>
              <textarea
                v-model="editForm.seo_description"
                rows="2"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
            </div>
            <div class="flex gap-2">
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

    <!-- Video modal -->
    <Teleport to="body">
      <div
        v-if="videoModalLesson"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
      >
        <div class="absolute inset-0 bg-gray-900/50" @click="closeVideoModal" />
        <div
          class="relative z-10 flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-xl bg-white shadow-xl"
          role="dialog"
          aria-modal="true"
          :aria-label="'Video — ' + videoModalLesson.name"
        >
          <div
            class="flex items-center justify-between border-b border-gray-200 px-5 py-4"
          >
            <div class="min-w-0 pr-4">
              <h2 class="text-lg font-semibold text-gray-900 truncate">
                Video — {{ videoModalLesson.name }}
              </h2>
              <p class="text-sm text-gray-500 mt-0.5">
                Xem và chọn video từ thư viện
              </p>
            </div>
            <button
              type="button"
              class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600"
              aria-label="Đóng"
              @click="closeVideoModal"
            >
              <svg
                class="h-5 w-5"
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

          <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4">
            <div
              v-if="selectedVideo?.public_url"
              class="aspect-video overflow-hidden rounded-lg border border-gray-200 bg-black"
            >
              <video
                :key="selectedVideo.id"
                :src="selectedVideo.public_url"
                class="h-full w-full object-contain"
                controls
                preload="metadata"
                playsinline
              />
            </div>
            <div
              v-else
              class="flex aspect-video items-center justify-center rounded-lg border border-dashed border-gray-200 bg-gray-50 text-sm text-gray-400"
            >
              Chọn video bên dưới để xem trước
            </div>

            <div
              v-if="selectedVideo"
              class="rounded-lg bg-gray-50 px-3 py-2 text-sm"
            >
              <span class="font-medium text-gray-700">Đang chọn: </span>
              <span class="text-gray-900">{{ selectedVideo.name }}</span>
              <span class="ml-2 text-xs font-mono text-gray-400">{{
                selectedVideo.id
              }}</span>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Tìm video
              </label>
              <input
                v-model="videoSearch"
                type="text"
                placeholder="Tên, ID hoặc đường dẫn file..."
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                @input="handleVideoSearch"
              />
            </div>

            <div
              v-if="loadingVideos"
              class="py-6 text-center text-sm text-gray-500"
            >
              Đang tải danh sách video...
            </div>

            <div
              v-else-if="!videoOptions.length"
              class="py-6 text-center text-sm text-gray-500"
            >
              Không tìm thấy video.
            </div>

            <ul
              v-else
              class="max-h-56 overflow-y-auto rounded-lg border border-gray-200 divide-y divide-gray-100"
            >
              <li v-for="video in videoOptions" :key="video.id">
                <button
                  type="button"
                  class="flex w-full items-start gap-3 px-3 py-2.5 text-left transition-colors hover:bg-gray-50"
                  :class="
                    selectedVideoId === video.id
                      ? 'bg-blue-50 hover:bg-blue-50'
                      : ''
                  "
                  @click="selectVideo(video)"
                >
                  <span
                    class="mt-0.5 flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-full border"
                    :class="
                      selectedVideoId === video.id
                        ? 'border-blue-600 bg-blue-600'
                        : 'border-gray-300'
                    "
                  >
                    <span
                      v-if="selectedVideoId === video.id"
                      class="h-1.5 w-1.5 rounded-full bg-white"
                    />
                  </span>
                  <span class="min-w-0 flex-1">
                    <span
                      class="block text-sm font-medium text-gray-900 truncate"
                    >
                      {{ video.name }}
                    </span>
                    <span class="block text-xs text-gray-400 truncate mt-0.5">
                      {{ video.file_path || video.id }}
                    </span>
                  </span>
                </button>
              </li>
            </ul>
          </div>

          <div
            class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4"
          >
            <button
              type="button"
              class="px-4 py-2 text-sm text-gray-700 rounded-lg hover:bg-gray-100"
              @click="closeVideoModal"
            >
              Đóng
            </button>
            <button
              type="button"
              class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 disabled:opacity-50"
              :disabled="
                !selectedVideoId || savingVideoId === videoModalLesson.id
              "
              @click="saveLessonVideo"
            >
              {{
                savingVideoId === videoModalLesson.id
                  ? 'Đang lưu...'
                  : 'Lưu video'
              }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { VueDraggable } from 'vue-draggable-plus';
import axios from 'axios';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  course: Object,
  lessons: Array,
});

const { confirm } = useAlert();

const localLessons = ref(
  (props.lessons || []).map(lesson => ({
    ...lesson,
    video: lesson.video ?? null,
  }))
);
const editingId = ref(null);
const savingId = ref(null);
const deletingId = ref(null);
const reordering = ref(false);
const statusMessage = ref('');
const statusType = ref('success');
const editErrors = ref({});

const videoModalLesson = ref(null);
const videoSearch = ref('');
const videoOptions = ref([]);
const loadingVideos = ref(false);
const selectedVideoId = ref(null);
const selectedVideo = ref(null);
const savingVideoId = ref(null);

let videoSearchTimer = null;

const editForm = ref({
  name: '',
  seo_tittle: '',
  seo_description: '',
});

const showStatus = (message, type = 'success') => {
  statusMessage.value = message;
  statusType.value = type;
  setTimeout(() => {
    statusMessage.value = '';
  }, 3500);
};

const fetchVideos = async (search = '') => {
  loadingVideos.value = true;
  try {
    const { data } = await axios.get(route('admin.stories.videos.search'), {
      params: { search },
    });
    videoOptions.value = data.videos || [];
  } catch {
    videoOptions.value = [];
    showStatus('Không thể tải danh sách video.', 'error');
  } finally {
    loadingVideos.value = false;
  }
};

const resolveSelectedVideo = async videoId => {
  if (!videoId) {
    selectedVideo.value = null;
    return;
  }

  const fromList = videoOptions.value.find(v => v.id === videoId);
  if (fromList) {
    selectedVideo.value = fromList;
    return;
  }

  try {
    const { data } = await axios.get(route('admin.stories.videos.search'), {
      params: { search: videoId },
    });
    const match = (data.videos || []).find(v => v.id === videoId);
    selectedVideo.value = match || null;
  } catch {
    selectedVideo.value = null;
  }
};

const openVideoModal = async lesson => {
  videoModalLesson.value = lesson;
  videoSearch.value = '';
  selectedVideoId.value = lesson.video_id || null;
  selectedVideo.value = lesson.video || null;
  await fetchVideos();
  if (selectedVideoId.value && !selectedVideo.value) {
    await resolveSelectedVideo(selectedVideoId.value);
  }
};

const closeVideoModal = () => {
  videoModalLesson.value = null;
  videoSearch.value = '';
  videoOptions.value = [];
  selectedVideoId.value = null;
  selectedVideo.value = null;
};

const handleVideoSearch = () => {
  clearTimeout(videoSearchTimer);
  videoSearchTimer = setTimeout(() => {
    fetchVideos(videoSearch.value);
  }, 300);
};

const selectVideo = video => {
  selectedVideoId.value = video.id;
  selectedVideo.value = video;
};

const saveLessonVideo = async () => {
  if (!videoModalLesson.value || !selectedVideoId.value) return;

  const lesson = videoModalLesson.value;
  savingVideoId.value = lesson.id;

  try {
    const { data } = await axios.put(
      route('admin.stories.lessons.update-video', {
        course: props.course.id,
        lesson: lesson.id,
      }),
      { video_id: selectedVideoId.value }
    );

    const idx = localLessons.value.findIndex(l => l.id === lesson.id);
    if (idx !== -1) {
      localLessons.value[idx] = {
        ...localLessons.value[idx],
        video_id: data.lesson.video_id,
        video: data.lesson.video,
      };
    }

    showStatus(data.message || 'Đã cập nhật video.');
    closeVideoModal();
  } catch (err) {
    showStatus(err.response?.data?.message || 'Không thể lưu video.', 'error');
  } finally {
    savingVideoId.value = null;
  }
};

const startEdit = lesson => {
  if (editingId.value === lesson.id) return;
  editingId.value = lesson.id;
  editErrors.value = {};
  editForm.value = {
    name: lesson.name,
    seo_tittle: lesson.seo_tittle || '',
    seo_description: lesson.seo_description || '',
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
