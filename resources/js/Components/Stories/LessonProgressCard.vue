<template>
  <section aria-label="Tiến độ bài học">
    <div class="flex items-center gap-2">
      <label
        class="inline-flex min-w-0 cursor-pointer items-center gap-2 py-2 text-gray-700"
      >
        <input
          v-model="form[props.activityKey]"
          type="checkbox"
          class="h-4 w-4 rounded border-gray-300 text-sky-600 focus:ring-sky-500"
          :disabled="isSaving"
          @change="submitProgress"
        />
        <span class="text-sm font-medium text-gray-800">
          {{ doneLabel }}
        </span>
      </label>

      <span v-if="isSaving" class="text-xs text-gray-500">Saving...</span>
    </div>
  </section>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';
import axios from 'axios';
import { route } from 'ziggy-js';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  course: {
    type: Object,
    required: true,
  },
  lesson: {
    type: Object,
    required: true,
  },
  activityKey: {
    type: String,
    required: true,
  },
  activityLabel: {
    type: String,
    default: 'Tiến độ',
  },
});

const emit = defineEmits(['history-updated']);

const { notice, error } = useAlert();

const createDefaultState = history => ({
  listening: Boolean(history?.listening),
  reading: Boolean(history?.reading),
  quiz: Boolean(history?.quiz),
  voice_acting: Boolean(history?.voice_acting),
  is_done: Boolean(history?.is_done),
  started_at: history?.started_at ?? null,
  done_at: history?.done_at ?? null,
});

const form = reactive(createDefaultState(props.lesson?.story_history));
const saveCounter = ref(0);
const isSaving = computed(() => saveCounter.value > 0);
const doneLabel = computed(() => 'Hoàn thành');

watch(
  () => props.lesson?.story_history,
  history => {
    Object.assign(form, createDefaultState(history));
  },
  { deep: true }
);

const buildPayload = () => ({
  listening: Boolean(form.listening),
  reading: Boolean(form.reading),
  quiz: Boolean(form.quiz),
  voice_acting: Boolean(form.voice_acting),
  is_done: Boolean(form.is_done),
});

const completionMessages = {
  listening: 'Bạn vừa xác nhận hoàn thành phần luyện nghe.',
  reading: 'Bạn vừa xác nhận hoàn thành phần luyện đọc.',
  quiz: 'Bạn vừa xác nhận hoàn thành phần quiz.',
  voice_acting: 'Bạn vừa xác nhận hoàn thành phần luyện voice acting.',
};

const uncheckMessages = {
  listening: 'Bạn vừa xác nhận chưa hoàn thành phần luyện nghe.',
  reading: 'Bạn vừa xác nhận chưa hoàn thành phần luyện đọc.',
  quiz: 'Bạn vừa xác nhận chưa hoàn thành phần quiz.',
  voice_acting: 'Bạn vừa xác nhận chưa hoàn thành phần luyện voice acting.',
};

const submitProgress = async () => {
  saveCounter.value += 1;

  try {
    const response = await axios.put(
      route('stories.history.update', {
        course: props.course.slug,
        lesson: props.lesson.id,
      }),
      buildPayload()
    );

    const nextState = createDefaultState(response.data?.history);
    Object.assign(form, nextState);
    emit('history-updated', nextState);
    notice(
      nextState[props.activityKey]
        ? completionMessages[props.activityKey]
        : uncheckMessages[props.activityKey]
    );
  } catch (_err) {
    Object.assign(form, createDefaultState(props.lesson?.story_history));
    error('Không thể lưu tiến độ', 'Vui lòng thử lại.');
  } finally {
    saveCounter.value -= 1;
  }
};
</script>
