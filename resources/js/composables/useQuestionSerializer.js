import { computed } from 'vue';
import { useMatchedGroupSerializer } from './serializers/MatchedGroupSerializer.js';

/**
 * Main composable để serialize question data theo question type
 * Sử dụng Strategy Pattern để handle different question types
 */
export function useQuestionSerializer(questionType) {
  // Map các serializers cho từng question type
  const serializers = {
    matched_group: useMatchedGroupSerializer(),
    // TODO: Thêm các serializers khác khi cần
    // multiple_choice: useMultipleChoiceSerializer(),
    // fill_blank: useFillBlankSerializer(),
  };

  /**
   * Serialize dữ liệu từ AnswerBuilder và ResourceItems sang format database
   *
   * @param {Array} answerBuilderData - Dữ liệu từ AnswerBuilder component
   * @param {Array} resourceItems - Dữ liệu từ ResourceDataQuestion component
   * @returns {Object|null} - { question_data, correct_answer } hoặc null nếu không có serializer
   */
  const serialize = (answerBuilderData, resourceItems) => {
    const serializer = serializers[questionType.value];

    if (!serializer) {
      console.warn(
        `No serializer found for question type: ${questionType.value}`
      );
      return null;
    }

    return serializer.transform(answerBuilderData, resourceItems);
  };

  /**
   * Check xem có serializer cho question type hiện tại không
   */
  const hasSerializer = computed(() => {
    return questionType.value && serializers[questionType.value] !== undefined;
  });

  /**
   * Get initial structure for current question type
   * @returns {Object|null} - { question_data, correct_answer } hoặc null nếu không có serializer
   */
  const getInitialStructure = () => {
    const serializer = serializers[questionType.value];

    if (!serializer) {
      return null;
    }

    return serializer.getInitialStructure
      ? serializer.getInitialStructure()
      : {
          question_data: {},
          correct_answer: {},
        };
  };

  /**
   * Sync resourceItems vào question_data (nếu serializer hỗ trợ)
   * @param {Array} resourceItems - Items từ ResourceDataQuestion component
   * @param {Object} questionData - Current question_data object
   */
  const syncResourceItems = (resourceItems, questionData) => {
    const serializer = serializers[questionType.value];

    if (!serializer || !serializer.syncResourceItemsToQuestionData) {
      return;
    }

    serializer.syncResourceItemsToQuestionData(resourceItems, questionData);
  };

  /**
   * Sync answerBuilderData vào question_data và correct_answer (nếu serializer hỗ trợ)
   * @param {Array} answerBuilderData - Data từ AnswerBuilder component
   * @param {Object} questionData - Current question_data object
   * @param {Object} correctAnswer - Current correct_answer object
   * @param {Array} resourceItems - Items từ ResourceDataQuestion component (để sync lại words)
   */
  const syncAnswerBuilderData = (
    answerBuilderData,
    questionData,
    correctAnswer,
    resourceItems = []
  ) => {
    const serializer = serializers[questionType.value];

    if (!serializer || !serializer.syncAnswerBuilderDataToQuestionData) {
      return;
    }

    serializer.syncAnswerBuilderDataToQuestionData(
      answerBuilderData,
      questionData,
      correctAnswer,
      resourceItems
    );
  };

  return {
    serialize,
    hasSerializer,
    getInitialStructure,
    syncResourceItems,
    syncAnswerBuilderData,
  };
}
