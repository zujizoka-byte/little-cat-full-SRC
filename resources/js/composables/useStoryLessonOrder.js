import axios from 'axios';
import { computed, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { useAlert } from '@/composables/useAlert';

function lessonIdListsMatch(nextIds, prevIds) {
  if (nextIds.length !== prevIds.length) {
    return false;
  }
  return nextIds.every((id, i) => String(id) === String(prevIds[i]));
}

/**
 * Đồng bộ `localLessons` với `course.lessons` (Inertia), kéo thả + lưu thứ tự / user.
 *
 * @param {() => object} getCourse — gọi mỗi lần đọc để luôn lấy `props.course` hiện tại
 */
export function useStoryLessonOrder(getCourse) {
  const page = usePage();
  const { error } = useAlert();

  const canReorderLessons = computed(() => Boolean(page.props.auth?.user));

  const localLessons = ref([]);

  /** Đổi khi slug hoặc tập id (theo thứ tự server) đổi — dùng để sync list & trigger scroll. */
  const lessonOrderSyncKey = computed(() => {
    const course = getCourse();
    const slug = course?.slug ?? '';
    const ids = (course?.lessons ?? []).map(l => l.id);
    return `${slug}:${ids.join(',')}`;
  });

  function replaceLocalFromCourse() {
    const course = getCourse();
    const list = course?.lessons;
    localLessons.value = Array.isArray(list) ? [...list] : [];
  }

  watch(lessonOrderSyncKey, replaceLocalFromCourse, { immediate: true });

  async function persistLessonOrder() {
    if (!canReorderLessons.value) {
      return;
    }
    const course = getCourse();
    const nextIds = localLessons.value.map(l => l.id);
    const prevIds = (course?.lessons ?? []).map(l => l.id);

    if (lessonIdListsMatch(nextIds, prevIds)) {
      return;
    }

    try {
      await axios.put(
        route('stories.lesson-order.update', { course: course.slug }),
        { lesson_ids: nextIds }
      );
      // Chỉ `course`: khớp `isCourseOnlySidebarInertiaVisit` trong app.js — không reset video.
      router.reload({ only: ['course'], preserveScroll: true });
    } catch (_err) {
      error('Không thể lưu thứ tự bài', 'Vui lòng thử lại.');
      replaceLocalFromCourse();
    }
  }

  return {
    localLessons,
    canReorderLessons,
    lessonOrderSyncKey,
    persistLessonOrder,
  };
}
