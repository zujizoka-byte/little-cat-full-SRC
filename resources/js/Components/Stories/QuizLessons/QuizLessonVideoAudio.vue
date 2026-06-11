<template>
  <div class="inline-flex items-center gap-2 shrink-0">
    <video
      ref="videoRef"
      class="sr-only"
      preload="auto"
      playsinline
      :src="resolvedVideoSrc"
    />
    <VideoStepSpeakButton
      v-if="videoSegment"
      :is-playing="isVideoPlaying"
      :is-loading="isVideoLoading"
      :disabled="!resolvedVideoSrc"
      @play="speakFromVideo"
    />
    <SpeakButton
      v-else-if="fallbackNarrations.length > 0"
      :narrations="fallbackNarrations"
    />

    <QuizVideoReloadButton
      v-if="videoSegment && resolvedVideoSrc"
      :disabled="isVideoLoading"
      :button-class="reloadButtonClass"
      @click="reloadVideoAudio"
    />
  </div>
</template>

<script setup>
import { computed, watch, onMounted, onUnmounted } from 'vue';
import { route } from 'ziggy-js';
import { useVideoStepAudio } from '@/composables/useVideoStepAudio';
import { useNarrationAudio } from '@/composables/useNarrationAudio';
import SpeakButton from './SpeakButton.vue';
import VideoStepSpeakButton from './VideoStepSpeakButton.vue';
import QuizVideoReloadButton from './QuizVideoReloadButton.vue';

const props = defineProps({
  question: {
    type: Object,
    required: true,
  },
  videoSrc: {
    type: String,
    default: '',
  },
  videoId: {
    type: [String, Number],
    default: null,
  },
  fallbackNarrations: {
    type: Array,
    default: () => [],
  },
  reloadButtonClass: {
    type: String,
    default: '',
  },
  segment: {
    type: Object,
    default: null,
  },
});

const { stopAudio } = useNarrationAudio();
const {
  videoRef,
  isPlaying: isVideoPlaying,
  isLoading: isVideoLoading,
  playSegment,
  stopPlayback,
  preloadVideo,
  reloadVideo,
} = useVideoStepAudio();

const videoSegment = computed(() => {
  if (props.segment?.startTime && props.segment?.endTime) {
    return {
      startTime: props.segment.startTime,
      endTime: props.segment.endTime,
    };
  }

  const questionData = props.question?.question_data ?? {};

  if (!questionData.start_time || !questionData.end_time) {
    return null;
  }

  return {
    startTime: questionData.start_time,
    endTime: questionData.end_time,
  };
});

const resolvedVideoSrc = computed(() => {
  if (props.videoSrc) {
    return props.videoSrc;
  }

  const questionVideoId =
    props.question?.question_data?.video_id ?? props.videoId;
  if (!questionVideoId) {
    return '';
  }

  return route('media.video', { video: questionVideoId });
});

const speakFromVideo = async () => {
  if (!videoSegment.value) {
    return;
  }

  stopAudio();
  await playSegment(videoSegment.value);
};

const reloadVideoAudio = () => {
  stopAudio();
  reloadVideo(resolvedVideoSrc.value);
};

const stopAllAudio = () => {
  stopPlayback();
  stopAudio();
};

watch(
  resolvedVideoSrc,
  src => {
    if (src) {
      preloadVideo(src);
    }
  },
  { immediate: true }
);

onMounted(() => {
  if (resolvedVideoSrc.value) {
    preloadVideo(resolvedVideoSrc.value);
  }
});

onUnmounted(() => {
  stopAllAudio();
});

defineExpose({
  stopAllAudio,
  speakFromVideo,
  reloadVideoAudio,
});
</script>
