<template>
  <div class="space-y-3">
    <label class="block text-sm font-medium text-gray-700">
      {{ label }}
    </label>

    <div
      v-if="previewUrl"
      class="aspect-video overflow-hidden rounded-lg border border-gray-200 bg-black"
    >
      <video
        :key="previewUrl"
        :src="previewUrl"
        class="h-full w-full object-contain"
        controls
        preload="metadata"
        playsinline
      />
    </div>
    <div
      v-else
      class="flex aspect-video items-center justify-center rounded-lg border border-dashed border-gray-200 bg-white text-sm text-gray-400"
    >
      Chọn video bên dưới để xem trước
    </div>

    <div
      v-if="hasValue"
      class="rounded-lg bg-white border border-gray-200 px-3 py-2 text-xs space-y-1"
    >
      <div v-if="selectedVideo?.name">
        <span class="font-medium text-gray-600">Đang chọn: </span>
        <span class="text-gray-900">{{ selectedVideo.name }}</span>
      </div>
      <div v-if="currentPath" class="font-mono text-gray-500 break-all">
        {{ currentPath }}
      </div>
    </div>

    <input
      v-model="search"
      type="text"
      placeholder="Tên, ID hoặc đường dẫn file..."
      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
      @input="handleSearch"
    />

    <div v-if="loading" class="py-4 text-center text-sm text-gray-500">
      Đang tải...
    </div>

    <ul
      v-else-if="displayOptions.length"
      class="max-h-48 overflow-y-auto rounded-lg border border-gray-200 divide-y divide-gray-100 bg-white"
    >
      <li v-for="video in displayOptions" :key="video.id">
        <button
          type="button"
          class="flex w-full items-start gap-3 px-3 py-2.5 text-left transition-colors hover:bg-gray-50"
          :class="isSelected(video) ? 'bg-blue-50 hover:bg-blue-50' : ''"
          @click="pick(video)"
        >
          <span
            class="mt-0.5 flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-full border"
            :class="
              isSelected(video)
                ? 'border-blue-600 bg-blue-600'
                : 'border-gray-300'
            "
          >
            <span
              v-if="isSelected(video)"
              class="h-1.5 w-1.5 rounded-full bg-white"
            />
          </span>
          <span class="min-w-0 flex-1">
            <span class="block text-sm font-medium text-gray-900 truncate">
              {{ video.name }}
            </span>
            <span class="block text-xs text-gray-400 truncate mt-0.5">
              {{ listSubtitle(video) }}
            </span>
          </span>
        </button>
      </li>
    </ul>

    <p v-else class="py-4 text-center text-sm text-gray-500">
      Không tìm thấy video.
    </p>

    <button
      v-if="clearable && hasChanges"
      type="button"
      class="text-xs text-gray-600 hover:text-blue-700"
      @click="resetToInitial"
    >
      Hoàn tác (giữ giá trị đã lưu)
    </button>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { route } from 'ziggy-js';
import axios from 'axios';

const props = defineProps({
  label: { type: String, required: true },
  mode: {
    type: String,
    default: 'original',
    validator: v => ['original', 'acting'].includes(v),
  },
  modelValue: { type: String, default: '' },
  /** Giá trị ban đầu từ DB khi mở form sửa */
  initialModelValue: { type: String, default: '' },
  initialVideo: { type: Object, default: null },
  clearable: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue', 'select']);

const search = ref('');
const options = ref([]);
const loading = ref(false);
const selectedVideo = ref(null);

let searchTimer = null;

const isActingPath = path => {
  if (!path) return false;
  return String(path).toLowerCase().includes('vocals');
};

const actingPathFromVideo = video => {
  if (!video) return '';
  if (video.voice_acting_file) return video.voice_acting_file;
  if (isActingPath(video.file_path)) return video.file_path;
  return '';
};

const actingPlaybackUrlFromVideo = video => {
  if (!video) return '';
  return (
    video.voice_acting_playback_url ||
    video.voice_acting_stream_url ||
    video.voice_acting_public_url ||
    (isActingPath(video.file_path)
      ? video.playback_url || video.stream_url || video.public_url
      : '') ||
    ''
  );
};

const playbackUrl = video => {
  if (!video) return '';
  if (props.mode === 'acting') {
    return actingPlaybackUrlFromVideo(video);
  }
  return video.playback_url || video.stream_url || video.public_url || '';
};

const currentPath = computed(() => {
  if (props.mode === 'acting') {
    return props.modelValue || actingPathFromVideo(selectedVideo.value);
  }
  return selectedVideo.value?.file_path || '';
});

const previewUrl = computed(() => {
  if (selectedVideo.value) {
    return playbackUrl(selectedVideo.value);
  }
  if (
    props.mode === 'acting' &&
    props.modelValue &&
    props.initialVideo &&
    props.modelValue === initialModelValue.value
  ) {
    return actingPlaybackUrlFromVideo(props.initialVideo);
  }
  return '';
});

const initialModelValue = computed(() => {
  if (props.initialModelValue) {
    return props.initialModelValue;
  }
  if (props.mode === 'original') {
    return props.initialVideo?.id ? String(props.initialVideo.id) : '';
  }
  return (
    props.initialVideo?.voice_acting_file ||
    actingPathFromVideo(props.initialVideo) ||
    ''
  );
});

const hasValue = computed(() => Boolean(props.modelValue));

const hasChanges = computed(
  () => String(props.modelValue || '') !== String(initialModelValue.value || '')
);

const displayOptions = computed(() => {
  const list = [...options.value];
  if (props.mode !== 'acting' || !props.initialVideo) {
    return list;
  }
  const path = actingPathFromVideo(props.initialVideo);
  if (path === '') {
    return list;
  }
  const alreadyInList = list.some(v => v.id === props.initialVideo.id);
  if (!alreadyInList) {
    list.unshift(props.initialVideo);
  }
  return list;
});

const listSubtitle = video => {
  if (props.mode === 'acting') {
    return actingPathFromVideo(video) || video.file_path || video.id;
  }
  return video.file_path || video.id;
};

const isSelected = video => {
  if (props.mode === 'original') {
    return props.modelValue === video.id;
  }
  const path = actingPathFromVideo(video);
  return path !== '' && props.modelValue === path;
};

const fetchVideos = async (q = '') => {
  loading.value = true;
  try {
    const { data } = await axios.get(route('admin.stories.videos.search'), {
      params: { search: q },
    });
    let list = data.videos || [];
    if (props.mode === 'acting') {
      list = list.filter(v => actingPathFromVideo(v) !== '');
    }
    options.value = list;
  } catch {
    options.value = [];
  } finally {
    loading.value = false;
  }
};

const pick = video => {
  selectedVideo.value = video;
  if (props.mode === 'original') {
    emit('update:modelValue', video.id);
  } else {
    emit('update:modelValue', actingPathFromVideo(video));
  }
  emit('select', video);
};

const resetToInitial = () => {
  const initial = initialModelValue.value;

  if (props.mode === 'original') {
    selectedVideo.value = props.initialVideo;
    emit('update:modelValue', initial);
    emit('select', props.initialVideo);
    return;
  }

  if (!initial) {
    selectedVideo.value = null;
    emit('update:modelValue', '');
    emit('select', null);
    return;
  }

  selectedVideo.value = props.initialVideo;
  emit('update:modelValue', initial);
  emit('select', props.initialVideo);
};

const handleSearch = () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => fetchVideos(search.value), 300);
};

const syncFromModel = async () => {
  if (props.mode === 'original') {
    if (!props.modelValue) {
      selectedVideo.value = null;
      return;
    }
    if (selectedVideo.value?.id === props.modelValue) return;

    const fromList = options.value.find(v => v.id === props.modelValue);
    if (fromList) {
      selectedVideo.value = fromList;
      return;
    }
    if (props.initialVideo?.id === props.modelValue) {
      selectedVideo.value = props.initialVideo;
      return;
    }
    try {
      const { data } = await axios.get(route('admin.stories.videos.search'), {
        params: { search: props.modelValue },
      });
      selectedVideo.value =
        (data.videos || []).find(v => v.id === props.modelValue) || null;
    } catch {
      selectedVideo.value = null;
    }
    return;
  }

  if (!props.modelValue) {
    selectedVideo.value = null;
    return;
  }

  if (props.initialVideo && props.modelValue === initialModelValue.value) {
    selectedVideo.value = props.initialVideo;
    return;
  }

  const fromList = options.value.find(
    v => actingPathFromVideo(v) === props.modelValue
  );
  if (fromList) {
    selectedVideo.value = fromList;
    return;
  }

  try {
    const { data } = await axios.get(route('admin.stories.videos.search'), {
      params: { search: props.modelValue },
    });
    selectedVideo.value =
      (data.videos || []).find(
        v => actingPathFromVideo(v) === props.modelValue
      ) || null;
  } catch {
    selectedVideo.value = null;
  }
};

watch(
  () => props.modelValue,
  () => syncFromModel()
);

watch(
  () => props.initialVideo,
  () => syncFromModel()
);

onMounted(async () => {
  await fetchVideos();
  await syncFromModel();
});
</script>
