/** Độ dài meta description gợi ý cho SEO (~120–160 ký tự). */
export const META_DESCRIPTION_MAX = 158;

/**
 * @param {string|null|undefined} text
 * @param {number} [max]
 * @returns {string}
 */
export function truncateMeta(text, max = META_DESCRIPTION_MAX) {
  if (text == null || text === '') {
    return '';
  }
  const t = String(text).trim().replace(/\s+/g, ' ');
  if (t.length <= max) {
    return t;
  }
  return `${t.slice(0, max - 1).trimEnd()}…`;
}

/** Model Laravel đôi khi dùng typo `seo_tittle`. */
export function pickSeoTitle(entity) {
  if (!entity || typeof entity !== 'object') {
    return '';
  }
  return (entity.seo_title || entity.seo_tittle || '').trim();
}

/**
 * @param {{ name?: string, description?: string, seo_description?: string }} [course]
 */
export function courseDocumentTitle(course) {
  if (!course?.name) {
    return 'Khóa học Stories';
  }
  const seo = pickSeoTitle(course);
  return seo || course.name;
}

/**
 * @param {{ name?: string, description?: string, seo_description?: string }} [course]
 */
export function courseMetaDescription(course) {
  if (!course) {
    return '';
  }
  if (course.seo_description) {
    return truncateMeta(course.seo_description);
  }
  if (course.description) {
    return truncateMeta(course.description);
  }
  return truncateMeta(
    `Khóa học ${course.name} — đọc và nghe Stories tiếng Anh.`
  );
}

/**
 * @param {object} [course]
 * @param {object} [lesson]
 */
export function lessonDocumentTitle(course, lesson) {
  const courseName = course?.name || '';
  const lessonName = lesson?.name || '';
  const lessonSeo = pickSeoTitle(lesson);
  if (lessonSeo) {
    return courseName ? `${lessonSeo} | ${courseName}` : lessonSeo;
  }
  if (lessonName && courseName) {
    return `${lessonName} — ${courseName}`;
  }
  return lessonName || courseName || 'Bài học';
}

/**
 * @param {object} [course]
 * @param {object} [lesson]
 */
export function lessonMetaDescription(course, lesson) {
  if (lesson?.seo_description) {
    return truncateMeta(lesson.seo_description);
  }
  const line = [lesson?.name, course?.name].filter(Boolean).join(' — ');
  if (line) {
    return truncateMeta(`${line}. Nghe và luyện Stories tiếng Anh.`);
  }
  return truncateMeta('Nghe và luyện Stories tiếng Anh.');
}

/**
 * @param {{ title?: string, description?: string, seo_title?: string, seo_description?: string }} [quiz]
 */
export function quizDocumentTitle(quiz) {
  if (!quiz?.title) {
    return 'Bài luyện';
  }
  const seo = pickSeoTitle(quiz);
  return seo || quiz.title;
}

/**
 * @param {{ title?: string, description?: string, seo_description?: string }} [quiz]
 */
export function quizMetaDescription(quiz) {
  if (!quiz) {
    return '';
  }
  if (quiz.seo_description) {
    return truncateMeta(quiz.seo_description);
  }
  if (quiz.description) {
    return truncateMeta(quiz.description);
  }
  return truncateMeta(
    `Bài luyện ${quiz.title} — trắc nghiệm, làm bài trực tuyến.`
  );
}
