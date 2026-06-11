export const QUIZ_SESSION_LIMITS = {
  image_selection: 6,
  unscramble_word: 6,
  fill_blank: 6,
  multiple_choice: 6,
};

export const QUIZ_TYPE_KEYS = [
  'image_selection',
  'unscramble_word',
  'fill_blank',
  'multiple_choice',
];

export const QUIZ_TYPE_CONFIG = {
  image_selection: {
    icon: 'image_selection',
    title: 'Chọn hình',
    subtitle: 'Nghe và chọn hình đúng nhé!',
    cardClass:
      'border-sky-200 bg-gradient-to-br from-sky-50 to-blue-100 focus-visible:ring-sky-300',
    blobClass: 'bg-sky-400',
    iconBgClass: 'bg-white text-sky-600',
    badgeClass: 'bg-sky-100 text-sky-700',
    progressClass: 'bg-sky-400',
  },
  unscramble_word: {
    icon: 'unscramble_word',
    title: 'Xếp từ',
    subtitle: 'Sắp xếp các từ thành câu hoàn chỉnh!',
    cardClass:
      'border-amber-200 bg-gradient-to-br from-amber-50 to-orange-100 focus-visible:ring-amber-300',
    blobClass: 'bg-amber-400',
    iconBgClass: 'bg-white text-amber-600',
    badgeClass: 'bg-amber-100 text-amber-700',
    progressClass: 'bg-amber-400',
  },
  fill_blank: {
    icon: 'fill_blank',
    title: 'Điền từ',
    subtitle: 'Chọn từ đúng để hoàn thành câu!',
    cardClass:
      'border-emerald-200 bg-gradient-to-br from-emerald-50 to-green-100 focus-visible:ring-emerald-300',
    blobClass: 'bg-emerald-400',
    iconBgClass: 'bg-white text-emerald-600',
    badgeClass: 'bg-emerald-100 text-emerald-700',
    progressClass: 'bg-emerald-400',
  },
  multiple_choice: {
    icon: 'multiple_choice',
    title: 'Nghe và chọn',
    subtitle: 'Nghe và chọn câu trả lời đúng nhé!',
    cardClass:
      'border-purple-200 bg-gradient-to-br from-purple-50 to-violet-100 focus-visible:ring-purple-300',
    blobClass: 'bg-purple-400',
    iconBgClass: 'bg-white text-purple-600',
    badgeClass: 'bg-purple-100 text-purple-700',
    progressClass: 'bg-purple-400',
  },
};
