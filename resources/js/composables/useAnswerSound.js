import rightAnswerSoundSrc from '@/assets/audio/right_answer_sound_effect-www_tiengdong_com.mp3';
import wrongAnswerSoundSrc from '@/assets/audio/Am_thanh_khi_chon_nham-www_tiengdong_com.mp3';

export function useAnswerSound() {
  const rightAnswerAudio = new Audio(rightAnswerSoundSrc);
  const wrongAnswerAudio = new Audio(wrongAnswerSoundSrc);

  const playAudio = audio => {
    audio.currentTime = 0;
    audio.play().catch(error => {
      console.error('Error playing answer sound:', error);
    });
  };

  const playAudioAsync = audio => {
    return new Promise(resolve => {
      audio.currentTime = 0;

      const cleanup = () => {
        audio.removeEventListener('ended', onEnded);
        audio.removeEventListener('error', onError);
        if (timeoutId) {
          clearTimeout(timeoutId);
          timeoutId = null;
        }
      };

      const onEnded = () => {
        cleanup();
        resolve();
      };

      const onError = () => {
        cleanup();
        resolve();
      };

      // Fallback: never block UI forever if audio never fires ended/error.
      let timeoutId = setTimeout(() => {
        cleanup();
        resolve();
      }, 2000);

      audio.addEventListener('ended', onEnded, { once: true });
      audio.addEventListener('error', onError, { once: true });

      audio.play().catch(error => {
        console.error('Error playing answer sound:', error);
        cleanup();
        resolve();
      });
    });
  };

  const playCorrectSound = () => {
    playAudio(rightAnswerAudio);
  };

  const playWrongSound = () => {
    playAudio(wrongAnswerAudio);
  };

  const playAnswerSound = isCorrect => {
    if (isCorrect) {
      playCorrectSound();
      return;
    }

    playWrongSound();
  };

  const playCorrectSoundAsync = () => playAudioAsync(rightAnswerAudio);
  const playWrongSoundAsync = () => playAudioAsync(wrongAnswerAudio);
  const playAnswerSoundAsync = isCorrect =>
    isCorrect ? playCorrectSoundAsync() : playWrongSoundAsync();

  return {
    playCorrectSound,
    playWrongSound,
    playAnswerSound,
    playCorrectSoundAsync,
    playWrongSoundAsync,
    playAnswerSoundAsync,
  };
}
