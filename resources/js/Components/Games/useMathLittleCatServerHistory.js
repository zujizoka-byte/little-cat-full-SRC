import { ref } from 'vue';

/**
 * Buffer + POST for `POST /games/:slug/histories`.
 * Chỉ dùng với `MathLittleCat9LevelKinerGrade2.vue` (một lượt đủ số câu → Victory).
 *
 * @param {() => string} getGameSlug Trả về slug từ props `game` khi chơi qua trang `/games/...`
 */

function problemSnapshotForHistory(/** @type {Record<string, unknown>} */ pr) {
  const p = pr ?? {};
  if (p.type === 'reading_comprehension') {
    return {
      type: p.type,
      id: p.id,
      question_text: p.question_text,
      instruction: p.instruction,
      options: Array.isArray(p.options) ? p.options : [],
      correct_answer: p.correct_answer,
    };
  }
  const options = Array.isArray(p.options) ? p.options : [];
  return {
    num1: p.num1,
    num2: p.num2,
    operator: p.operator,
    result: p.result,
    missingPart: p.missingPart,
    targetValue: p.targetValue,
    options,
  };
}

export function useMathLittleCatServerHistory(getGameSlug) {
  /** @type {import('vue').Ref<Array<{ question_index: number, question_snapshot: Record<string, unknown>, user_answer: string, is_correct: boolean }>>} */
  const questionRowsForServerHistory = ref([]);

  function resetRoundLog() {
    questionRowsForServerHistory.value = [];
  }

  /**
   * @param {Record<string, unknown>} problem
   * @param {string} userAnswerRaw
   * @param {'CORRECT'|'WRONG'} feedbackValue
   */
  function recordQuestionAttempt(problem, userAnswerRaw, feedbackValue) {
    const isCorrect = feedbackValue === 'CORRECT';
    questionRowsForServerHistory.value = [
      ...questionRowsForServerHistory.value,
      {
        question_index: questionRowsForServerHistory.value.length + 1,
        question_snapshot: problemSnapshotForHistory(problem),
        user_answer:
          userAnswerRaw === undefined || userAnswerRaw === null
            ? ''
            : String(userAnswerRaw),
        is_correct: isCorrect,
      },
    ];
  }

  /**
   * @param {{ slug: string | undefined | null, level: string | number, questionsPerSession: number, sessionScore: number }} params
   */
  async function persistCompletedRoundIfReady(params) {
    const slugFromCaller =
      params.slug === undefined || params.slug === null
        ? ''
        : String(params.slug).trim();
    const slugFromProps =
      typeof getGameSlug === 'function'
        ? String(getGameSlug() || '').trim()
        : '';
    const qc = Number(params.questionsPerSession);
    const sessionScoreNum = Number(params.sessionScore);
    const levelStr = String(params.level);

    const rowsSnapshot = [...questionRowsForServerHistory.value];

    const shouldSkip =
      !slugFromProps ||
      !slugFromCaller ||
      slugFromCaller !== slugFromProps ||
      !Number.isFinite(qc) ||
      qc < 1;

    if (shouldSkip) {
      resetRoundLog();
      return;
    }

    if (rowsSnapshot.length !== qc) {
      resetRoundLog();
      return;
    }

    const totalCorrect =
      Number.isFinite(sessionScoreNum) && sessionScoreNum >= 0
        ? Math.round(sessionScoreNum)
        : rowsSnapshot.reduce((acc, r) => acc + (r.is_correct ? 1 : 0), 0);

    const totalFailed = qc - totalCorrect;

    const payload = {
      level: levelStr,
      question_count: qc,
      total_correct: totalCorrect,
      total_failed: totalFailed,
      total_points: totalCorrect * 10,
      questions: rowsSnapshot,
    };

    resetRoundLog();

    if (typeof window === 'undefined' || !window.axios?.post) {
      return;
    }

    try {
      await window.axios.post(
        `/games/${encodeURIComponent(slugFromCaller)}/histories`,
        payload
      );
    } catch (err) {
      if (typeof import.meta !== 'undefined' && import.meta.env?.DEV) {
        console.error(
          '[MathLittleCat history] save failed:',
          /** @type {import('axios').AxiosError} */ (err)?.response?.status,
          /** @type {import('axios').AxiosError} */ (err)?.response?.data ?? err
        );
      }
    }
  }

  return {
    questionRowsForServerHistory,
    resetRoundLog,
    recordQuestionAttempt,
    persistCompletedRoundIfReady,
  };
}
