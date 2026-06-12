<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
      <div class="absolute inset-0 bg-gray-900/50" @click="close" />
      <div
        class="relative z-10 flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-xl"
        role="dialog"
        aria-modal="true"
        aria-label="Import bài học từ S3"
      >
        <div
          class="flex items-center justify-between border-b border-gray-200 px-5 py-4"
        >
          <div>
            <h2 class="text-lg font-semibold text-gray-900">
              Import bài học từ S3
            </h2>
            <p class="text-sm text-gray-500 mt-0.5">
              Chọn thư mục Vietnix, xem trước rồi import vào story này
            </p>
          </div>
          <button
            type="button"
            class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600"
            aria-label="Đóng"
            @click="close"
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
            v-if="errorMessage"
            class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          >
            {{ errorMessage }}
          </div>

          <template v-if="step === 'browse'">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Đường dẫn thư mục S3
              </label>
              <div class="flex gap-2">
                <input
                  v-model="prefixInput"
                  type="text"
                  placeholder="Stories/littlefox/..."
                  class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono text-sm"
                  @keyup.enter="loadBrowse"
                />
                <button
                  type="button"
                  class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 disabled:opacity-50"
                  :disabled="loadingBrowse"
                  @click="loadBrowse"
                >
                  Mở
                </button>
              </div>
            </div>

            <div
              v-if="browse"
              class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm"
            >
              <div class="flex flex-wrap items-center gap-1 text-gray-600">
                <button
                  type="button"
                  class="text-blue-600 hover:underline"
                  @click="goToPrefix('')"
                >
                  root
                </button>
                <template
                  v-for="(crumb, idx) in browse.breadcrumbs"
                  :key="crumb.path"
                >
                  <span>/</span>
                  <button
                    type="button"
                    class="text-blue-600 hover:underline"
                    :class="
                      idx === browse.breadcrumbs.length - 1
                        ? 'font-medium text-gray-900'
                        : ''
                    "
                    @click="goToPrefix(crumb.path)"
                  >
                    {{ crumb.label }}
                  </button>
                </template>
              </div>
              <p
                v-if="browse.video_count > 0"
                class="mt-2 text-xs text-gray-500"
              >
                {{ browse.video_count }} video gốc trong thư mục này
              </p>
            </div>

            <div
              v-if="loadingBrowse"
              class="py-8 text-center text-sm text-gray-500"
            >
              Đang tải thư mục...
            </div>

            <div v-else-if="browse" class="space-y-2">
              <button
                v-if="browse.parent_prefix !== null"
                type="button"
                class="flex w-full items-center gap-2 rounded-lg border border-gray-200 px-3 py-2.5 text-left text-sm hover:bg-gray-50"
                @click="goToPrefix(browse.parent_prefix)"
              >
                <span class="text-gray-400">↑</span>
                <span class="font-medium text-gray-700">Thư mục cha</span>
              </button>

              <button
                v-for="folder in browse.folders"
                :key="folder.path"
                type="button"
                class="flex w-full items-center gap-2 rounded-lg border border-gray-200 px-3 py-2.5 text-left text-sm hover:bg-blue-50"
                @click="goToPrefix(folder.path)"
              >
                <span class="text-amber-500">📁</span>
                <span class="font-medium text-gray-900">{{ folder.name }}</span>
              </button>

              <p
                v-if="!browse.folders.length && browse.parent_prefix === null"
                class="py-4 text-center text-sm text-gray-500"
              >
                Không có thư mục con.
              </p>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
              <input
                v-model="includeVoiceActing"
                type="checkbox"
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
              Gắn link video lồng tiếng (<span class="font-mono"
                >*_no_vocals.mp4</span
              >
              cùng thư mục)
            </label>

            <label
              class="flex items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2.5 text-sm text-amber-950"
            >
              <input
                v-model="repairMode"
                type="checkbox"
                class="mt-0.5 rounded border-amber-300 text-amber-600 focus:ring-amber-500"
              />
              <span>
                <span class="font-medium">Sửa dữ liệu đã import trước đó</span>
                <span class="block text-xs text-amber-800/90 mt-0.5">
                  Chọn cùng thư mục S3 lúc import — sẽ cập nhật file_path video
                  và liên kết lesson, không tạo trùng nếu khớp tên file.
                </span>
              </span>
            </label>
          </template>

          <template v-else-if="step === 'preview'">
            <div
              class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900"
            >
              <p>
                Thư mục:
                <span class="font-mono">{{ preview?.prefix }}</span>
              </p>
              <p class="mt-1">
                {{ preview?.total }} bài học ·
                {{ includeVoiceActing ? 'có gắn vocals' : 'không gắn vocals' }}
              </p>
            </div>

            <div
              v-if="loadingPreview"
              class="py-8 text-center text-sm text-gray-500"
            >
              Đang tạo danh sách xem trước...
            </div>

            <div
              v-else-if="preview?.items?.length"
              class="overflow-x-auto rounded-lg border border-gray-200"
            >
              <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-3 py-2 text-left font-medium text-gray-600">
                      #
                    </th>
                    <th class="px-3 py-2 text-left font-medium text-gray-600">
                      Tên
                    </th>
                    <th class="px-3 py-2 text-left font-medium text-gray-600">
                      Video gốc
                    </th>
                    <th
                      v-if="includeVoiceActing"
                      class="px-3 py-2 text-left font-medium text-gray-600"
                    >
                      Vocals
                    </th>
                    <th class="px-3 py-2 text-left font-medium text-gray-600">
                      Trạng thái
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                  <tr v-for="item in preview.items" :key="item.video_file_path">
                    <td class="px-3 py-2 text-gray-500">
                      {{ item.order_number }}
                    </td>
                    <td class="px-3 py-2 font-medium text-gray-900">
                      {{ item.name }}
                    </td>
                    <td
                      class="px-3 py-2 font-mono text-xs text-gray-500 max-w-[12rem] truncate"
                    >
                      {{ basename(item.video_file_path) }}
                    </td>
                    <td v-if="includeVoiceActing" class="px-3 py-2 text-xs">
                      <span
                        v-if="item.voice_acting_file_path"
                        class="text-green-700"
                      >
                        {{ basename(item.voice_acting_file_path) }}
                      </span>
                      <span
                        v-else-if="item.has_voice_on_s3"
                        class="text-amber-600"
                      >
                        Không khớp
                      </span>
                      <span v-else class="text-gray-400">—</span>
                    </td>
                    <td class="px-3 py-2">
                      <span
                        class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium"
                        :class="
                          item.status === 'new'
                            ? 'bg-green-100 text-green-800'
                            : 'bg-gray-100 text-gray-700'
                        "
                      >
                        {{ item.status === 'new' ? 'Mới' : 'Đã có lesson' }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p v-else class="py-8 text-center text-sm text-gray-500">
              Không có video gốc (.mp4) trong thư mục đã chọn.
            </p>
          </template>
        </div>

        <div
          class="flex items-center justify-between gap-2 border-t border-gray-200 px-5 py-4"
        >
          <button
            v-if="step === 'preview'"
            type="button"
            class="px-4 py-2 text-sm text-gray-700 rounded-lg hover:bg-gray-100"
            :disabled="importing"
            @click="step = 'browse'"
          >
            Quay lại
          </button>
          <span v-else />

          <div class="flex gap-2">
            <button
              type="button"
              class="px-4 py-2 text-sm text-gray-700 rounded-lg hover:bg-gray-100"
              :disabled="importing"
              @click="close"
            >
              Hủy
            </button>
            <button
              v-if="step === 'browse'"
              type="button"
              class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 disabled:opacity-50"
              :disabled="loadingBrowse || loadingPreview || !prefixInput.trim()"
              @click="runPreview"
            >
              {{ loadingPreview ? 'Đang xem trước...' : 'Xem trước' }}
            </button>
            <button
              v-else
              type="button"
              class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 disabled:opacity-50"
              :disabled="importing || !preview?.items?.length || loadingPreview"
              @click="runImport"
            >
              {{
                importing
                  ? repairMode
                    ? 'Đang sửa...'
                    : 'Đang import...'
                  : repairMode
                    ? 'Sửa dữ liệu'
                    : 'Import'
              }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, watch } from 'vue';
import { route } from 'ziggy-js';
import axios from 'axios';

const props = defineProps({
  open: Boolean,
  courseId: {
    type: String,
    required: true,
  },
});

const emit = defineEmits(['close', 'imported']);

const step = ref('browse');
const prefixInput = ref('');
const browse = ref(null);
const preview = ref(null);
const includeVoiceActing = ref(false);
const repairMode = ref(false);
const loadingBrowse = ref(false);
const loadingPreview = ref(false);
const importing = ref(false);
const errorMessage = ref('');

const basename = path => {
  if (!path) return '';
  const parts = String(path).split('/');
  return parts[parts.length - 1] || path;
};

const resetState = () => {
  step.value = 'browse';
  browse.value = null;
  preview.value = null;
  errorMessage.value = '';
  loadingBrowse.value = false;
  loadingPreview.value = false;
  importing.value = false;
  repairMode.value = false;
};

const loadBrowse = async (prefix = null) => {
  loadingBrowse.value = true;
  errorMessage.value = '';

  const queryPrefix =
    prefix !== null ? prefix : prefixInput.value.trim() || undefined;

  try {
    const { data } = await axios.get(
      route('admin.stories.lessons.import.browse', {
        course: props.courseId,
      }),
      {
        params: queryPrefix ? { prefix: queryPrefix } : {},
      }
    );

    browse.value = data.browse;
    prefixInput.value = data.browse.prefix || data.default_root_prefix || '';
  } catch (err) {
    errorMessage.value =
      err.response?.data?.message || 'Không thể đọc thư mục S3.';
    browse.value = null;
  } finally {
    loadingBrowse.value = false;
  }
};

const goToPrefix = path => {
  prefixInput.value = path;
  loadBrowse(path);
};

const runPreview = async () => {
  loadingPreview.value = true;
  errorMessage.value = '';

  try {
    const { data } = await axios.post(
      route('admin.stories.lessons.import.preview', {
        course: props.courseId,
      }),
      {
        prefix: prefixInput.value.trim(),
        include_voice_acting: includeVoiceActing.value,
      }
    );

    preview.value = data.preview;
    step.value = 'preview';
  } catch (err) {
    errorMessage.value =
      err.response?.data?.message || 'Không thể xem trước danh sách.';
  } finally {
    loadingPreview.value = false;
  }
};

const runImport = async () => {
  importing.value = true;
  errorMessage.value = '';

  const payload = {
    prefix: prefixInput.value.trim(),
    include_voice_acting: includeVoiceActing.value,
  };

  const url = repairMode.value
    ? route('admin.stories.lessons.import.repair', { course: props.courseId })
    : route('admin.stories.lessons.import.store', { course: props.courseId });

  try {
    const { data } = await axios.post(url, payload);

    emit('imported', data);
    close();
  } catch (err) {
    errorMessage.value =
      err.response?.data?.message ||
      (repairMode.value ? 'Sửa dữ liệu thất bại.' : 'Import thất bại.');
  } finally {
    importing.value = false;
  }
};

const close = () => {
  emit('close');
};

watch(
  () => props.open,
  isOpen => {
    if (isOpen) {
      resetState();
      loadBrowse();
    }
  }
);
</script>
