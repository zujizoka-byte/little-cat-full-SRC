import { request } from '@/utils/request.js';
import { route } from 'ziggy-js';

export function useWordTranslation() {
  const cache = new Map();

  function getCached(word) {
    return cache.get(word.toLowerCase());
  }

  async function translate(word) {
    const w = word.toLowerCase();

    if (cache.has(w)) return cache.get(w);

    try {
      const res = await request.post(
        route('api.translate'),
        { word: w },
        {},
        { showError: false }
      );
      const entry = {
        translation: res.data.translation ?? null,
        alternatives: res.data.alternatives ?? [],
      };
      cache.set(w, entry);
      return entry;
    } catch {
      return { translation: null, alternatives: [] };
    }
  }

  return { translate, getCached };
}
