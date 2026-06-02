/** Lộ trình toán theo tuổi/lớp → dạng bài → levelKeys (LEVEL_CONFIG). */

export const CURRICULUM_STORAGE_KEY = 'MathLittleCat9Level_curriculumId';
export const SKILL_STORAGE_KEY = 'MathLittleCat9Level_skillId';
export const AGE_BAND_STORAGE_KEY = 'MathLittleCat_ageBandId';

/** Nút chọn ở LOBBY → tiêu đề màn LEVEL_SELECT (tabs/level giữ nguyên). */
export const AGE_BANDS = [
  {
    id: 'mn',
    buttonLabel: 'Mầm non',
    headerTitle: 'Mầm non',
    icon: '🐣',
    gradientFrom: 'from-pink-400',
    gradientTo: 'to-rose-500',
    shadowRgb: '190,24,93',
  },
  {
    id: 'pre-primary',
    buttonLabel: 'Tiền tiểu học',
    headerTitle: 'Tiền tiểu học',
    icon: '🎒',
    gradientFrom: 'from-violet-400',
    gradientTo: 'to-purple-500',
    shadowRgb: '109,40,217',
  },
  {
    id: 'grade-1',
    buttonLabel: 'Lớp 1',
    headerTitle: 'Lớp 1',
    icon: '📘',
    gradientFrom: 'from-sky-400',
    gradientTo: 'to-blue-500',
    shadowRgb: '29,78,216',
  },
  {
    id: 'grade-2',
    buttonLabel: 'Lớp 2',
    headerTitle: 'Lớp 2',
    icon: '📗',
    gradientFrom: 'from-emerald-400',
    gradientTo: 'to-green-500',
    shadowRgb: '21,128,61',
  },
  {
    id: 'grade-3',
    buttonLabel: 'Lớp 3',
    headerTitle: 'Lớp 3',
    icon: '📙',
    gradientFrom: 'from-orange-400',
    gradientTo: 'to-amber-500',
    shadowRgb: '194,65,12',
  },
];

/** @param {string} bandId */
export function getAgeBandById(bandId) {
  return AGE_BANDS.find(b => b.id === bandId) ?? null;
}

export const CURRICULUM = [
  {
    id: 'mn-34',
    title: 'Mầm non 3-4 tuổi',
    subtitle: 'Làm quen số & so sánh',
    ageRange: '3–4',
    icon: '🐣',
    theme: 'pink',
  },
  {
    id: 'mn-45',
    title: 'Mầm non 4-5 tuổi',
    subtitle: 'Tách gộp & cộng trừ cơ bản',
    ageRange: '4–5',
    icon: '🐥',
    theme: 'amber',
  },
  {
    id: 'mg-56',
    title: 'Mẫu giáo 5-6 tuổi',
    subtitle: 'So sánh số & tách gộp mở rộng',
    ageRange: '5–6',
    icon: '🎒',
    theme: 'violet',
  },
  {
    id: 'grade-1',
    title: 'Lớp 1',
    subtitle: 'Cộng trừ trong phạm vi 100',
    ageRange: '6–7',
    icon: '📘',
    theme: 'sky',
  },
  {
    id: 'grade-2',
    title: 'Lớp 2',
    subtitle: 'Nhân chia & toán nhiều bước',
    ageRange: '7–8',
    icon: '📗',
    theme: 'emerald',
  },
  {
    id: 'grade-3',
    title: 'Lớp 3',
    subtitle: 'Nhân chia nâng cao & toán thực tế',
    ageRange: '8–9',
    icon: '📙',
    theme: 'orange',
  },
];

export const SKILL_GROUPS_BY_CURRICULUM = {
  'mn-34': [
    {
      id: 'count',
      title: 'Đếm số',
      desc: 'Nhận biết và đếm đồ vật',
      levelKeys: ['q1', 'q3', 'q4'],
    },
    {
      id: 'compare-more-less',
      title: 'So sánh nhiều hơn – ít hơn',
      desc: 'So sánh hai nhóm đồ vật',
      levelKeys: ['q5'],
    },
    {
      id: 'decompose-5',
      title: 'Tách gộp phạm vi 5',
      desc: 'Cộng trừ và tách gộp trong phạm vi 5',
      levelKeys: ['q6', 'q7', '10', '14'],
    },
  ],
  'mn-45': [
    {
      id: 'decompose-10',
      title: 'Tách gộp phạm vi 10',
      desc: 'Tách gộp và cộng trừ trong phạm vi 10',
      levelKeys: ['q8', 'q9', '11', '15'],
    },
    {
      id: 'add-sub-simple',
      title: 'Cộng trừ đơn giản',
      desc: 'Phép cộng trừ có và không có gợi ý',
      levelKeys: ['1', '2', '3', '4'],
    },
    {
      id: 'patterns',
      title: 'Mẫu hình (patterns)',
      desc: 'Tìm số còn thiếu trong dãy',
      levelKeys: ['q2'],
    },
  ],
  'mg-56': [
    {
      id: 'decompose-20',
      title: 'Tách gộp phạm vi 20',
      desc: 'Tách gộp và cộng trừ trong phạm vi 20',
      levelKeys: ['5', '6', '12', '16'],
    },
    {
      id: 'word-1-step',
      title: 'Toán có lời văn 1 bước',
      desc: 'Giải bài toán một bước tính',
      levelKeys: [],
      comingSoon: true,
    },
    {
      id: 'compare-numbers',
      title: 'So sánh số',
      desc: 'So sánh biểu thức và số',
      levelKeys: ['q10', 'q11', 'q12'],
    },
  ],
  'grade-1': [
    {
      id: 'add-sub-100',
      title: 'Cộng trừ trong phạm vi 100',
      desc: 'Luyện cộng trừ có nhớ và không nhớ',
      levelKeys: ['7', '8', '9'],
    },
    {
      id: 'word-problems',
      title: 'Toán có lời văn',
      desc: 'Bài toán có lời văn lớp 1',
      levelKeys: [],
      comingSoon: true,
    },
  ],
  'grade-2': [
    {
      id: 'multiply-divide',
      title: 'Nhân chia',
      desc: 'Bảng nhân chia cơ bản',
      levelKeys: [],
      comingSoon: true,
    },
    {
      id: 'multi-step',
      title: 'Toán nhiều bước',
      desc: 'Bài toán giải bằng nhiều phép tính',
      levelKeys: [],
      comingSoon: true,
    },
  ],
  'grade-3': [
    {
      id: 'multiply-advanced',
      title: 'Nhân chia nâng cao',
      desc: 'Nhân chia số lớn và chia có dư',
      levelKeys: [],
      comingSoon: true,
    },
    {
      id: 'real-world-multi',
      title: 'Toán thực tế nhiều bước',
      desc: 'Bài toán thực tế nhiều bước tính',
      levelKeys: [],
      comingSoon: true,
    },
  ],
};

/** @typedef {{ id: string, title: string, desc?: string, levelKeys: string[], comingSoon?: boolean }} SkillGroup */
/** @typedef {{ id: string, title: string, subtitle: string, ageRange: string, icon: string, theme: string, skillGroups: SkillGroup[] }} CurriculumTrack */

/** @returns {CurriculumTrack[]} */
export function getCurriculumWithSkills() {
  return CURRICULUM.map(track => ({
    ...track,
    skillGroups: SKILL_GROUPS_BY_CURRICULUM[track.id] ?? [],
  }));
}

/** @param {string} curriculumId */
export function getCurriculumById(curriculumId) {
  const track = CURRICULUM.find(c => c.id === curriculumId);
  if (!track) {
    return null;
  }
  return {
    ...track,
    skillGroups: SKILL_GROUPS_BY_CURRICULUM[track.id] ?? [],
  };
}

/** @param {SkillGroup} skill */
export function skillPlayableCount(skill) {
  if (skill.comingSoon) {
    return 0;
  }
  return skill.levelKeys.length;
}

/** @param {Record<string, boolean>} completedMap */
export function countCompleted(levelKeys, completedMap) {
  return levelKeys.filter(k => !!completedMap[k]).length;
}

/** @param {CurriculumTrack} curriculum @param {Record<string, boolean>} completedMap */
export function curriculumProgress(curriculum, completedMap) {
  let total = 0;
  let done = 0;
  for (const skill of curriculum.skillGroups) {
    const keys = skill.levelKeys;
    total += keys.length;
    done += countCompleted(keys, completedMap);
  }
  return { done, total };
}

/** @param {SkillGroup} skill @param {Record<string, boolean>} completedMap */
export function skillProgress(skill, completedMap) {
  return {
    done: countCompleted(skill.levelKeys, completedMap),
    total: skill.levelKeys.length,
  };
}

/**
 * @param {string | number} levelKey
 * @returns {{ curriculum: CurriculumTrack, skill: SkillGroup } | null}
 */
export function findLevelContext(levelKey) {
  const key = String(levelKey);
  for (const track of getCurriculumWithSkills()) {
    for (const skill of track.skillGroups) {
      if (skill.levelKeys.includes(key)) {
        return { curriculum: track, skill };
      }
    }
  }
  return null;
}

export const CURRICULUM_THEME = {
  pink: {
    cardBorder: 'border-pink-200 hover:border-pink-300',
    cardBg: 'bg-gradient-to-br from-pink-50 to-rose-50',
    pillActive: 'bg-pink-500 text-white shadow-md',
    accent: 'text-pink-600',
    badge: 'bg-pink-100 text-pink-700',
  },
  amber: {
    cardBorder: 'border-amber-200 hover:border-amber-300',
    cardBg: 'bg-gradient-to-br from-amber-50 to-yellow-50',
    pillActive: 'bg-amber-500 text-white shadow-md',
    accent: 'text-amber-700',
    badge: 'bg-amber-100 text-amber-800',
  },
  violet: {
    cardBorder: 'border-violet-200 hover:border-violet-300',
    cardBg: 'bg-gradient-to-br from-violet-50 to-purple-50',
    pillActive: 'bg-violet-500 text-white shadow-md',
    accent: 'text-violet-700',
    badge: 'bg-violet-100 text-violet-800',
  },
  sky: {
    cardBorder: 'border-sky-200 hover:border-sky-300',
    cardBg: 'bg-gradient-to-br from-sky-50 to-blue-50',
    pillActive: 'bg-sky-500 text-white shadow-md',
    accent: 'text-sky-700',
    badge: 'bg-sky-100 text-sky-800',
  },
  emerald: {
    cardBorder: 'border-emerald-200 hover:border-emerald-300',
    cardBg: 'bg-gradient-to-br from-emerald-50 to-green-50',
    pillActive: 'bg-emerald-500 text-white shadow-md',
    accent: 'text-emerald-700',
    badge: 'bg-emerald-100 text-emerald-800',
  },
  orange: {
    cardBorder: 'border-orange-200 hover:border-orange-300',
    cardBg: 'bg-gradient-to-br from-orange-50 to-amber-50',
    pillActive: 'bg-orange-500 text-white shadow-md',
    accent: 'text-orange-700',
    badge: 'bg-orange-100 text-orange-800',
  },
};
