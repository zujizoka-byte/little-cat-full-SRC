<template>
  <div
    class="rounded-xl border border-violet-100 bg-violet-50/40 p-4 space-y-3"
    @click.stop
  >
    <video
      ref="previewVideoRef"
      class="hidden"
      crossorigin="anonymous"
      playsinline
      preload="auto"
      :src="videoSrc"
    />

    <div class="flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <span
          class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-violet-100 text-violet-700"
        >
          <svg
            class="h-3.5 w-3.5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </span>
        <div class="min-w-0">
          <p class="text-xs font-bold text-violet-800 uppercase tracking-wider">
            Quiz question_data
          </p>
          <p class="text-[11px] text-violet-600/80 truncate">
            Step #{{ stepNumber }}
          </p>
        </div>
      </div>
      <button
        type="button"
        class="text-[11px] font-semibold text-violet-600 hover:text-violet-800"
        @click="$emit('close')"
      >
        Đóng
      </button>
    </div>

    <div
      v-if="isLoading"
      class="flex items-center gap-2 text-sm text-violet-700"
    >
      <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
        <circle
          class="opacity-25"
          cx="12"
          cy="12"
          r="10"
          stroke="currentColor"
          stroke-width="4"
        />
        <path
          class="opacity-75"
          fill="currentColor"
          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
        />
      </svg>
      Đang tải câu hỏi...
    </div>

    <p v-else-if="loadError" class="text-sm text-rose-600">
      {{ loadError }}
    </p>

    <p v-else-if="draftQuestions.length === 0" class="text-sm text-gray-500">
      Không tìm thấy câu hỏi image_selection nào liên kết với step này.
    </p>

    <div v-else class="space-y-3">
      <div
        v-for="question in draftQuestions"
        :key="question.id"
        class="rounded-xl border border-white bg-white p-3 shadow-sm space-y-3"
      >
        <div class="flex items-center justify-between gap-2">
          <div class="min-w-0">
            <span
              class="inline-flex rounded-md bg-violet-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-violet-700"
            >
              {{ typeLabel(question.question_type) }}
            </span>
            <p class="mt-1 text-[11px] text-gray-500 truncate">
              ID {{ question.id }}
              <span v-if="question.question_text">
                · {{ question.question_text }}
              </span>
            </p>
          </div>
          <button
            type="button"
            class="shrink-0 rounded-lg border border-violet-200 px-2.5 py-1 text-[10px] font-bold text-violet-700 hover:bg-violet-50"
            @click="applyStepTimes(question)"
          >
            Dùng time step
          </button>
        </div>

        <div
          v-for="option in questionOptions(question)"
          :key="option.id"
          class="rounded-lg border p-3 space-y-3"
          :class="
            isCorrectOption(question, option)
              ? 'border-emerald-200 bg-emerald-50/50'
              : 'border-rose-200 bg-rose-50/40'
          "
        >
          <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
              <span
                class="inline-flex rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide"
                :class="
                  isCorrectOption(question, option)
                    ? 'bg-emerald-100 text-emerald-700'
                    : 'bg-rose-100 text-rose-700'
                "
              >
                {{
                  isCorrectOption(question, option)
                    ? 'Đáp án đúng'
                    : 'Đáp án sai'
                }}
              </span>
              <p class="mt-1 text-[10px] text-gray-500 truncate">
                {{ option.id }}
                <span
                  v-if="option.id === stepOptionId"
                  class="ml-1 font-semibold text-violet-600"
                >
                  · step hiện tại
                </span>
              </p>
            </div>
            <button
              type="button"
              class="inline-flex items-center gap-1 rounded-lg bg-emerald-500 px-2.5 py-1 text-[10px] font-bold text-white hover:bg-emerald-600 disabled:opacity-50"
              :disabled="previewingKey === previewKey(question.id, option.id)"
              @click="previewOptionFrame(question, option)"
            >
              <svg
                v-if="previewingKey === previewKey(question.id, option.id)"
                class="h-3 w-3 animate-spin"
                fill="none"
                viewBox="0 0 24 24"
              >
                <circle
                  class="opacity-25"
                  cx="12"
                  cy="12"
                  r="10"
                  stroke="currentColor"
                  stroke-width="4"
                />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                />
              </svg>
              <svg
                v-else
                class="h-3 w-3"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                  clip-rule="evenodd"
                />
              </svg>
              Preview frame
            </button>
          </div>

          <label class="block">
            <span class="text-[10px] font-bold text-violet-500 uppercase">
              time_of_frame_quiz
            </span>
            <input
              v-model="option.time_of_frame_quiz"
              type="text"
              placeholder="00:00:00.000"
              class="mt-1 block w-full rounded-lg border-violet-200 bg-violet-50/50 px-3 py-2 text-sm font-mono font-semibold text-slate-700 focus:border-violet-400 focus:ring-0"
            />
          </label>

          <div
            class="overflow-hidden rounded-lg border border-gray-200 bg-black"
          >
            <canvas
              :ref="el => setPreviewCanvasRef(question.id, option.id, el)"
              class="aspect-video w-full object-contain"
            />
            <p
              class="bg-slate-900 px-2 py-1 text-[10px] font-mono text-slate-300"
            >
              Frame @ {{ option.time_of_frame_quiz || '—' }}
            </p>
          </div>
        </div>

        <details class="group">
          <summary
            class="cursor-pointer text-[11px] font-semibold text-gray-500 hover:text-gray-700"
          >
            Xem question_data JSON
          </summary>
          <pre
            class="mt-2 max-h-40 overflow-auto rounded-lg bg-slate-900 p-3 text-[10px] leading-relaxed text-slate-100"
            >{{ formatJson(question.question_data) }}</pre
          >
        </details>

        <div class="flex justify-end">
          <button
            type="button"
            class="inline-flex items-center gap-1.5 rounded-lg bg-violet-600 px-3 py-1.5 text-[11px] font-bold text-white hover:bg-violet-700 disabled:opacity-50"
            :disabled="savingQuestionId === question.id"
            @click="saveQuestion(question)"
          >
            <svg
              v-if="savingQuestionId === question.id"
              class="h-3.5 w-3.5 animate-spin"
              fill="none"
              viewBox="0 0 24 24"
            >
              <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
              />
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
              />
            </svg>
            {{
              savingQuestionId === question.id ? 'Đang lưu...' : 'Lưu câu hỏi'
            }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import axios from 'axios';
import { route } from 'ziggy-js';
import { useAlert } from '@/composables/useAlert';
import { captureVideoFrameAt } from '@/utils/captureVideoFrame.js';

const props = defineProps({
  videoId: { type: String, required: true },
  videoSrc: { type: String, required: true },
  stepId: { type: [Number, String], required: true },
  stepNumber: { type: [Number, String], required: true },
  stepStartTime: { type: String, default: '' },
  open: { type: Boolean, default: false },
});

const emit = defineEmits(['close', 'seek-video']);

const { notice, noticeError } = useAlert();

const isLoading = ref(false);
const loadError = ref('');
const draftQuestions = ref([]);
const savingQuestionId = ref(null);
const previewVideoRef = ref(null);
const previewCanvasRefs = ref({});
const previewingKey = ref(null);

const stepOptionId = computed(() => `step_${props.stepId}`);

const correctOptionIds = question =>
  new Set((question.correct_answer?.correct_ids ?? []).map(id => String(id)));

const isCorrectOption = (question, option) =>
  correctOptionIds(question).has(String(option.id));

const questionOptions = question => {
  const options = question.question_data?.options ?? [];

  return [...options].sort((a, b) => {
    const aCorrect = isCorrectOption(question, a);
    const bCorrect = isCorrectOption(question, b);

    if (aCorrect === bCorrect) {
      return 0;
    }

    return aCorrect ? -1 : 1;
  });
};

const typeLabel = () => 'Image Selection';

const formatJson = value => JSON.stringify(value ?? {}, null, 2);

const previewKey = (questionId, optionId) => `${questionId}:${optionId}`;

const setPreviewCanvasRef = (questionId, optionId, el) => {
  const key = previewKey(questionId, optionId);
  if (el) {
    previewCanvasRefs.value[key] = el;
  }
};

const normalizeQuestion = question => {
  const options = question.question_data?.options ?? [];
  options.forEach(option => {
    if (!Object.prototype.hasOwnProperty.call(option, 'time_of_frame_quiz')) {
      option.time_of_frame_quiz = '';
    }
  });

  return question;
};

const cloneQuestions = questions =>
  JSON.parse(JSON.stringify(questions ?? [])).map(normalizeQuestion);

const loadQuestions = async () => {
  if (!props.open || !props.stepId) {
    return;
  }

  isLoading.value = true;
  loadError.value = '';
  draftQuestions.value = [];

  try {
    const response = await axios.get(
      route('media.video-steps.questions.index', {
        video: props.videoId,
        step: props.stepId,
      })
    );
    draftQuestions.value = cloneQuestions(response.data?.questions ?? []);
  } catch (error) {
    loadError.value =
      error.response?.data?.message ||
      error.message ||
      'Không thể tải câu hỏi.';
  } finally {
    isLoading.value = false;
  }
};

watch(
  () => [props.open, props.stepId],
  () => {
    if (props.open) {
      loadQuestions();
    }
  },
  { immediate: true }
);

const waitForVideoReady = video =>
  new Promise(resolve => {
    if (video.readyState >= 2) {
      resolve();
      return;
    }

    const onReady = () => {
      video.removeEventListener('loadeddata', onReady);
      resolve();
    };

    video.addEventListener('loadeddata', onReady);
  });

const captureFrameAtTime = (timeStr, canvas) => {
  const video = previewVideoRef.value;
  return captureVideoFrameAt(video, canvas, timeStr, {
    seekTimeoutMs: 2500,
    postSeekDelayMs: 60,
  });
};

const previewOptionFrame = async (question, option) => {
  const key = previewKey(question.id, option.id);
  const canvas = previewCanvasRefs.value[key];
  const frameTime = String(option.time_of_frame_quiz ?? '').trim();

  if (!canvas || !frameTime) {
    noticeError('Chưa có thời gian frame để preview.', 4000);
    return;
  }

  previewingKey.value = key;
  emit('seek-video', frameTime);

  try {
    const video = previewVideoRef.value;
    if (!video) {
      return;
    }

    await waitForVideoReady(video);
    const ok = await captureFrameAtTime(frameTime, canvas);

    if (!ok) {
      noticeError('Không thể chụp frame preview.', 4000);
    }
  } finally {
    previewingKey.value = null;
  }
};

const applyStepTimes = question => {
  const options = question.question_data?.options ?? [];
  options.forEach(option => {
    if (option.id === stepOptionId.value) {
      option.time_of_frame_quiz = props.stepStartTime;
    }
  });
};

const buildPayload = question => ({
  options: (question.question_data?.options ?? []).map(option => ({
    id: option.id,
    time_of_frame_quiz: option.time_of_frame_quiz ?? '',
  })),
});

const saveQuestion = async question => {
  savingQuestionId.value = question.id;

  try {
    const response = await axios.put(
      route('media.video-steps.questions.update', {
        video: props.videoId,
        step: props.stepId,
        question: question.id,
      }),
      buildPayload(question)
    );

    if (response.data?.question) {
      const index = draftQuestions.value.findIndex(
        item => item.id === question.id
      );
      if (index !== -1) {
        draftQuestions.value[index] = cloneQuestions([
          response.data.question,
        ])[0];
      }
    }

    notice('Đã lưu question_data.', 2500);
  } catch (error) {
    noticeError(
      error.response?.data?.message ||
        error.message ||
        'Không thể lưu câu hỏi.',
      6000
    );
  } finally {
    savingQuestionId.value = null;
  }
};
</script>
