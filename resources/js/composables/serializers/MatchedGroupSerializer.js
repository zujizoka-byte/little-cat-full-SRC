/**
 * Serializer cho matched_group question type
 * Transform dữ liệu từ AnswerBuilder format sang database format
 */
export function useMatchedGroupSerializer() {
  /**
   * Helper function để normalize word object
   */
  const normalizeWord = item => {
    return {
      id: item.id,
      type: item.type,
      content: item.content,
      // Giữ lại các properties khác nếu có
      ...(item.url && { url: item.url }),
      ...(item.previewUrl && { previewUrl: item.previewUrl }),
      ...(item.media_id && { media_id: item.media_id }),
      ...(item.media_path && { media_path: item.media_path }),
      ...(item.filename && { filename: item.filename }),
      ...(item.original_name && { original_name: item.original_name }),
    };
  };

  /**
   * Transform dữ liệu từ AnswerBuilder và ResourceItems sang question_data và correct_answer
   *
   * @param {Array} answerBuilderData - Dữ liệu từ AnswerBuilder component (array of groups)
   * @param {Array} resourceItems - Dữ liệu từ ResourceDataQuestion component (items chưa phân nhóm)
   * @returns {Object} - { question_data, correct_answer }
   */
  const transform = (answerBuilderData = [], resourceItems = []) => {
    // Khởi tạo structures
    const words = []; // Chỉ chứa resourceItems (items chưa phân nhóm)
    const groups = [];
    const correctAnswer = {};

    // Tạo Set để track các word IDs đã được sử dụng trong groups
    const wordsInGroups = new Set();

    // 1. Xử lý groups từ answerBuilderData trước
    if (Array.isArray(answerBuilderData) && answerBuilderData.length > 0) {
      answerBuilderData.forEach(group => {
        // Skip invalid groups (phải có id, name có thể là empty string)
        if (
          !group ||
          !group.id ||
          group.name === undefined ||
          group.name === null
        ) {
          return;
        }

        const groupWords = [];

        // Xử lý items trong group
        if (Array.isArray(group.items) && group.items.length > 0) {
          group.items.forEach(item => {
            // Normalize và thêm vào groupWords
            groupWords.push(normalizeWord(item));

            // Track word này đã được sử dụng trong group
            wordsInGroups.add(item.id);

            // Tạo correct_answer mapping: wordId -> groupId
            correctAnswer[item.id] = group.id;
          });
        }

        // Thêm group nếu có words (kể cả khi name là empty string)
        if (groupWords.length > 0) {
          groups.push({
            id: group.id,
            name: group.name || '', // Đảm bảo name luôn là string (có thể empty)
            words: groupWords,
          });
        }
      });
    }

    // 2. Lấy words từ resourceItems (chỉ những items chưa được phân nhóm)
    if (Array.isArray(resourceItems) && resourceItems.length > 0) {
      resourceItems.forEach(item => {
        // Chỉ thêm vào words nếu item này chưa có trong groups
        if (!wordsInGroups.has(item.id)) {
          words.push(normalizeWord(item));
        }
      });
    }

    // 3. Tạo question_data
    // data_type không còn có ý nghĩa vì có thể hỗn hợp text và image
    // Để giá trị mặc định 'text' để pass backend validation
    // (Backend vẫn yêu cầu field này nhưng thực tế không còn sử dụng)
    const questionData = {
      data_type: 'text', // Mặc định, vì có thể hỗn hợp text và image
      words: words, // Chỉ chứa items chưa phân nhóm
      groups: groups,
    };

    return {
      question_data: questionData,
      correct_answer: correctAnswer,
    };
  };

  /**
   * Get initial structure for question_data and correct_answer
   * @returns {Object} - { question_data, correct_answer }
   */
  const getInitialStructure = () => {
    return {
      question_data: {
        words: [],
        groups: [],
      },
      correct_answer: {},
    };
  };

  /**
   * Sync resourceItems vào question_data.words
   * Chỉ thêm items chưa được phân nhóm vào words
   *
   * @param {Array} resourceItems - Items từ ResourceDataQuestion component
   * @param {Object} questionData - Current question_data object (will be mutated)
   */
  const syncResourceItemsToQuestionData = (resourceItems, questionData) => {
    if (!questionData || typeof questionData !== 'object') {
      return;
    }

    // Ensure question_data.words exists
    if (!questionData.words) {
      questionData.words = [];
    }

    // Collect all word IDs from groups to exclude them from words
    const wordsInGroups = new Set();

    if (questionData.groups && Array.isArray(questionData.groups)) {
      questionData.groups.forEach(group => {
        if (group.words && Array.isArray(group.words)) {
          group.words.forEach(word => {
            const wordId = typeof word === 'object' ? word.id : word;
            wordsInGroups.add(wordId);
          });
        }
      });
    }

    // Sync resourceItems vào question_data.words, excluding items in groups
    questionData.words = resourceItems
      .filter(item => !wordsInGroups.has(item.id))
      .map(item => normalizeWord(item));
  };

  /**
   * Sync answerBuilderData (groups) vào question_data.groups và correct_answer
   *
   * @param {Array} answerBuilderData - Groups từ MatchGroupAnswerBuilder component
   * @param {Object} questionData - Current question_data object (will be mutated)
   * @param {Object} correctAnswer - Current correct_answer object (will be mutated)
   * @param {Array} resourceItems - Items từ ResourceDataQuestion component (để sync lại words)
   */
  const syncAnswerBuilderDataToQuestionData = (
    answerBuilderData,
    questionData,
    correctAnswer,
    resourceItems
  ) => {
    if (!questionData || typeof questionData !== 'object') {
      return;
    }

    if (!correctAnswer || typeof correctAnswer !== 'object') {
      return;
    }

    // Ensure question_data.groups exists
    if (!questionData.groups) {
      questionData.groups = [];
    }

    // Reset correct_answer
    Object.keys(correctAnswer).forEach(key => delete correctAnswer[key]);

    // Transform groups từ answerBuilderData format sang question_data format
    const groups = [];

    if (Array.isArray(answerBuilderData) && answerBuilderData.length > 0) {
      answerBuilderData.forEach(group => {
        // Skip invalid groups (phải có id, name có thể là empty string)
        if (
          !group ||
          !group.id ||
          group.name === undefined ||
          group.name === null
        ) {
          return;
        }

        const groupWords = [];

        // Transform items trong group
        if (Array.isArray(group.items) && group.items.length > 0) {
          group.items.forEach(item => {
            // Normalize và thêm vào groupWords
            groupWords.push(normalizeWord(item));

            // Tạo correct_answer mapping: wordId -> groupId
            correctAnswer[item.id] = group.id;
          });
        }

        // Thêm group vào groups array nếu có words (kể cả khi name là empty string)
        // Cho phép group không có name nhưng có items
        if (groupWords.length > 0) {
          groups.push({
            id: group.id,
            name: group.name || '', // Đảm bảo name luôn là string (có thể empty)
            words: groupWords,
          });
        }
      });
    }

    // Update question_data.groups
    questionData.groups = groups;

    // Sync lại question_data.words để loại bỏ items đã có trong groups
    if (resourceItems && Array.isArray(resourceItems)) {
      syncResourceItemsToQuestionData(resourceItems, questionData);
    }
  };

  /**
   * Deserialize dữ liệu từ database format (question_data, correct_answer) sang component format
   * Reverse của transform function
   *
   * @param {Object} questionData - question_data từ database
   * @param {Object} correctAnswer - correct_answer từ database (optional)
   * @returns {Object} - { resourceItems, answerBuilderData }
   */
  const deserialize = (questionData = {}, correctAnswer = {}) => {
    const resourceItems = [];
    const answerBuilderData = [];

    if (!questionData || typeof questionData !== 'object') {
      return { resourceItems: [], answerBuilderData: [] };
    }

    // 1. Deserialize words (items chưa phân nhóm) thành resourceItems
    if (questionData.words && Array.isArray(questionData.words)) {
      questionData.words.forEach(word => {
        // Normalize word object
        const normalizedWord = {
          id: word.id,
          type: word.type || 'text',
          content: word.content || '',
          ...(word.url && { url: word.url }),
          ...(word.media_id && { media_id: word.media_id }),
          ...(word.media_path && { media_path: word.media_path }),
          ...(word.filename && { filename: word.filename }),
          ...(word.original_name && { original_name: word.original_name }),
        };

        // If type is image but no url/content, try to construct from media_path
        if (
          normalizedWord.type === 'image' &&
          !normalizedWord.url &&
          !normalizedWord.content &&
          normalizedWord.media_path
        ) {
          normalizedWord.url = normalizedWord.media_path;
          normalizedWord.content = normalizedWord.media_path;
        }

        resourceItems.push(normalizedWord);
      });
    }

    // 2. Deserialize groups thành answerBuilderData format
    if (questionData.groups && Array.isArray(questionData.groups)) {
      questionData.groups.forEach(group => {
        if (!group || !group.id) {
          return;
        }

        // Transform group.words (array of word objects) thành group.items
        const items = [];
        if (group.words && Array.isArray(group.words)) {
          group.words.forEach(word => {
            const normalizedWord = {
              id: word.id,
              type: word.type || 'text',
              content: word.content || '',
              ...(word.url && { url: word.url }),
              ...(word.media_id && { media_id: word.media_id }),
              ...(word.media_path && { media_path: word.media_path }),
              ...(word.filename && { filename: word.filename }),
              ...(word.original_name && { original_name: word.original_name }),
            };

            // If type is image but no url/content, try to construct from media_path
            if (
              normalizedWord.type === 'image' &&
              !normalizedWord.url &&
              !normalizedWord.content &&
              normalizedWord.media_path
            ) {
              normalizedWord.url = normalizedWord.media_path;
              normalizedWord.content = normalizedWord.media_path;
            }

            items.push(normalizedWord);
          });
        }

        // Add group to answerBuilderData (format: { id, name, items })
        answerBuilderData.push({
          id: group.id,
          name: group.name || '',
          items: items,
        });
      });
    }

    return {
      resourceItems,
      answerBuilderData,
    };
  };

  return {
    transform,
    getInitialStructure,
    syncResourceItemsToQuestionData,
    syncAnswerBuilderDataToQuestionData,
    deserialize,
  };
}
