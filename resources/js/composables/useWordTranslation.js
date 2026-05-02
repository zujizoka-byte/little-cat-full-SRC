import { request } from '@/utils/request.js';
import { route } from 'ziggy-js';

export function useWordTranslation(initialTranslations = {}) {
  const cache = new Map(Object.entries(initialTranslations));

  function getCached(word) {
    const key = word.toLowerCase();
    return cache.has(key) ? cache.get(key) : undefined;
  }

  async function translate(word) {
    const key = word.toLowerCase();

    if (cache.has(key)) return cache.get(key);

    try {
      const res = await request.post(
        route('api.translate'),
        { word: key },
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
