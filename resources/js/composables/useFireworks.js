import { onBeforeUnmount } from 'vue';
import { createFireworks } from '@/utils/fireworks';

export function useFireworks() {
  const fireworks = createFireworks();

  onBeforeUnmount(() => {
    fireworks.stopAuto();
    fireworks.clearParticles();
  });

  return fireworks;
}
