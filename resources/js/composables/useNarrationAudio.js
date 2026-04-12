import { ref } from 'vue';

export function useNarrationAudio() {
  const isPlaying = ref(false);
  const isLoading = ref(false);
  let currentAudio = null;

  const getCachedUrl = narrationId => {
    if (!narrationId) return null;
    return localStorage.getItem(`narration_${narrationId}`);
  };

  const setCachedUrl = (narrationId, url) => {
    if (!narrationId) return;
    localStorage.setItem(`narration_${narrationId}`, url);
  };

  const stopAudio = () => {
    if (currentAudio) {
      currentAudio.pause();
      currentAudio.currentTime = 0;
      currentAudio = null;
      isPlaying.value = false;
    }
  };

  const playAudio = audioUrl => {
    // Stop any currently playing audio
    stopAudio();

    const audio = new Audio(audioUrl);
    currentAudio = audio;
    isPlaying.value = true;

    audio.onended = () => {
      isPlaying.value = false;
      currentAudio = null;
    };

    audio.onerror = () => {
      isPlaying.value = false;
      currentAudio = null;
    };

    audio.play();
  };

  const playNarration = async narration => {
    if (!narration) return;

    const narrationId = narration.id;

    // Priority 1: If narration_path exists in DB, play directly
    if (narration.narration_path) {
      playAudio(narration.narration_path);
      return;
    }

    // Priority 2: Check if cached from previous Polly call
    const cachedUrl = getCachedUrl(narrationId);
    if (cachedUrl) {
      playAudio(cachedUrl);
      return;
    }

    // Priority 3: Call Polly for new synthesis
    const text = narration.text;
    if (!text) return;

    isLoading.value = true;

    try {
      const token = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

      const response = await fetch('/api/polly/synthesize', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify({
          text,
          mode: 'word_by_word',
          break_ms: 200,
          rate_percent: 80,
        }),
      });

      if (!response.ok) throw new Error(`Polly error: ${response.status}`);

      const data = await response.json();
      const narrationUrl = data.narration_path;

      setCachedUrl(narrationId, narrationUrl);
      playAudio(narrationUrl);

      // Save to DB in background
      fetch(`/api/narrations/${narrationId}`, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify({ narration_path: narrationUrl }),
      }).catch(err => console.error('Failed to save narration path:', err));
    } catch (err) {
      console.error('Polly TTS failed:', err);
      isPlaying.value = false;
    } finally {
      isLoading.value = false;
    }
  };

  return {
    isPlaying,
    isLoading,
    playNarration,
    playAudio,
    stopAudio,
    getCachedUrl,
    setCachedUrl,
  };
}
