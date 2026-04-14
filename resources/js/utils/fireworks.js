import confetti from 'canvas-confetti';

let autoTimer = null;

function burst(originX, originY, options = {}) {
  const particles = Number(options.particles ?? options.particleCount ?? 100);
  const spread = Number(options.spread ?? 70);
  const colors = Array.isArray(options.colors)
    ? options.colors
    : ['#FFD700', '#FFA500', '#FF4500'];

  confetti({
    particleCount: particles,
    spread,
    origin: {
      x: originX,
      y: originY,
    },
    colors,
    zIndex: 9999,
  });
}

export function createFireworks() {
  function burstAt(x, y, options = {}) {
    if (typeof window === 'undefined' || typeof document === 'undefined') {
      return;
    }

    const width = Math.max(window.innerWidth, 1);
    const height = Math.max(window.innerHeight, 1);
    const originX = Math.min(Math.max(x / width, 0), 1);
    const originY = Math.min(Math.max(y / height, 0), 1);

    burst(originX, originY, options);
  }

  function burstAtCenter(options = {}) {
    const x = window.innerWidth / 2;
    const y = window.innerHeight / 2;
    burstAt(x, y, options);
  }

  function burstTopCenter(options = {}) {
    const x = window.innerWidth / 2;
    const y = window.innerHeight * 0.38;
    burstAt(x, y, options);
  }

  function startAuto(options = {}) {
    stopAuto();

    const interval = Number(options.interval ?? 800);
    autoTimer = window.setInterval(() => {
      const originX = Math.random();
      const originY = Math.random() * 0.6;
      burst(originX, originY, options);
    }, interval);
  }

  function stopAuto() {
    if (autoTimer) {
      window.clearInterval(autoTimer);
      autoTimer = null;
    }
  }

  function clearParticles() {
    if (typeof confetti.reset === 'function') {
      confetti.reset();
    }
  }

  return {
    burstAt,
    burstAtCenter,
    burstTopCenter,
    startAuto,
    stopAuto,
    clearParticles,
  };
}
