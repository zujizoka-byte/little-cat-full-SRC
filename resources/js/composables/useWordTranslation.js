import { request } from '@/utils/request.js';
import { route } from 'ziggy-js';

export function useWordTranslation(
  initialTranslations = {},
  translatableType = '',
  translatableId = ''
) {
  const cache = new Map(Object.entries(initialTranslations));

  function cacheKey(word, sentence) {
    return sentence ? `${word.toLowerCase()}|${sentence}` : word.toLowerCase();
  }

  function getCached(word, sentence) {
    const key = cacheKey(word, sentence);
    return cache.has(key) ? cache.get(key) : undefined;
  }

  async function translate(word, sentence) {
    const key = cacheKey(word, sentence);

    if (cache.has(key)) return cache.get(key);

    const payload = {
      word: word.toLowerCase(),
      translatable_type: translatableType,
      translatable_id: translatableId,
    };
    if (sentence) payload.sentence = sentence;

    try {
      const res = await request.post(
        route('api.translate'),
        payload,
        {},
        { showError: false }
      );
      const translation = res.data.translation ?? null;
      cache.set(key, translation);
      return translation;
    } catch {
      return null;
    }
  }

  return { translate, getCached };
}
