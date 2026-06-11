<template>
  <div class="flex w-full flex-col items-center">
    <div
      v-if="loading"
      class="rounded-3xl border-4 border-yellow-200 bg-white px-8 py-12 text-center shadow-lg"
    >
      <p class="text-lg font-bold text-slate-600">Loading questions…</p>
    </div>

    <div
      v-else-if="questions.length === 0"
      class="rounded-3xl border-4 border-rose-200 bg-white px-6 py-10 text-center shadow-lg"
    >
      <p class="text-base font-bold text-rose-600">{{ loadError }}</p>
    </div>

    <MathReadingComprehension
      v-else
      :key="sessionKey"
      :questions="questions"
      :game-slug="gameSlug"
      :show-hints="showHints"
      @correct="$emit('correct')"
      @wrong="$emit('wrong')"
      @next="$emit('next')"
    />
  </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import MathReadingComprehension from '@/Components/Games/MathReadingComprehension.vue';
import { buildTrialReadingSession } from '@/Components/Games/mathTrialReadingFallback.js';

const props = defineProps({
  levelKey: {
    type: String,
    required: true,
  },
  gameSlug: {
    type: String,
    default: '',
  },
  showHints: {
    type: Boolean,
    default: true,
  },
  questionLimit: {
    type: Number,
    default: 20,
  },
});

defineEmits(['correct', 'wrong', 'next']);

const loading = ref(true);
const loadError = ref('');
const questions = ref([]);
const sessionKey = ref(0);

function normalizeQuestion(question) {
  const options = (Array.isArray(question?.options) ? question.options : [])
    .map((opt, index) => ({
      id: opt?.id ?? index,
      content: String(opt?.content ?? opt ?? '').trim(),
    }))
    .filter(opt => opt.content !== '');

  return {
    id: question.id,
    question_text: question.question_text,
    instruction: question.instruction ?? null,
    question_audio: question.question_audio ?? null,
    correct_answer: question.correct_answer,
    answer_type: question.answer_type ?? 'number',
    options,
  };
}

async function loadQuestions() {
  loading.value = true;
  loadError.value = '';
  questions.value = [];

  const slug = props.gameSlug?.trim();
  if (slug && typeof window !== 'undefined' && window.axios?.get) {
    try {
      const { data } = await window.axios.get(
        `/games/${encodeURIComponent(slug)}/reading-questions`,
        {
          params: {
            level_key: props.levelKey,
            limit: props.questionLimit,
          },
        }
      );
      const rows = Array.isArray(data?.questions) ? data.questions : [];
      if (rows.length > 0) {
        questions.value = rows.map(normalizeQuestion);
        sessionKey.value++;
        loading.value = false;
        return;
      }
    } catch {
      // fall through to offline pool
    }
  }

  const pool = buildTrialReadingSession(props.levelKey, props.questionLimit);
  if (pool.length === 0) {
    loadError.value = 'Chưa có câu hỏi cho dạng bài này.';
  } else {
    questions.value = pool;
    sessionKey.value++;
  }
  loading.value = false;
}

onMounted(loadQuestions);

watch(
  () => [props.levelKey, props.gameSlug, props.questionLimit],
  loadQuestions
);
</script>
