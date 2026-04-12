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

  return {
    playCorrectSound,
    playWrongSound,
    playAnswerSound,
  };
}
