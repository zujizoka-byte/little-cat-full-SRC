const STYLE_ID = 'app-fireworks-style';
const CONTAINER_ID = 'app-fireworks';

let autoTimer = null;

function ensureStyles() {
  if (document.getElementById(STYLE_ID)) {
    return;
  }

  const style = document.createElement('style');
  style.id = STYLE_ID;
  style.textContent = `
    #${CONTAINER_ID} {
      position: fixed;
      inset: 0;
      pointer-events: none;
      overflow: hidden;
      z-index: 9999;
    }

    #${CONTAINER_ID} .firework-particle {
      position: absolute;
      width: 6px;
      height: 6px;
      border-radius: 50%;
      animation: app-firework-explode 1s ease-out forwards;
      will-change: transform, opacity;
    }

    @keyframes app-firework-explode {
      0% {
        transform: translate(0, 0) scale(1);
        opacity: 1;
      }
      100% {
        transform: translate(var(--x), var(--y)) scale(0.2);
        opacity: 0;
      }
    }
  `;

  document.head.appendChild(style);
}

function ensureContainer() {
  let container = document.getElementById(CONTAINER_ID);
  if (container) {
    return container;
  }

  container = document.createElement('div');
  container.id = CONTAINER_ID;
  document.body.appendChild(container);

  return container;
}

function randomColor() {
  return `hsl(${Math.random() * 360}, 100%, 60%)`;
}

export function createFireworks() {
  function burstAt(x, y, options = {}) {
    if (typeof window === 'undefined' || typeof document === 'undefined') {
      return;
    }

    ensureStyles();
    const container = ensureContainer();

    const particles = Number(options.particles ?? 30);
    const minDistance = Number(options.minDistance ?? 50);
    const maxDistance = Number(options.maxDistance ?? 240);

    for (let i = 0; i < particles; i += 1) {
      const particle = document.createElement('div');
      particle.className = 'firework-particle';

      const angle = Math.random() * Math.PI * 2;
      const distance =
        Math.random() * (maxDistance - minDistance) + minDistance;
      const offsetX = Math.cos(angle) * distance;
      const offsetY = Math.sin(angle) * distance;

      particle.style.left = `${x}px`;
      particle.style.top = `${y}px`;
      particle.style.setProperty('--x', `${offsetX}px`);
      particle.style.setProperty('--y', `${offsetY}px`);
      particle.style.backgroundColor = randomColor();

      container.appendChild(particle);
      particle.addEventListener('animationend', () => particle.remove(), {
        once: true,
      });
    }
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
      const x = Math.random() * window.innerWidth;
      const y = Math.random() * window.innerHeight * 0.6;
      burstAt(x, y, options);
    }, interval);
  }

  function stopAuto() {
    if (autoTimer) {
      window.clearInterval(autoTimer);
      autoTimer = null;
    }
  }

  function clearParticles() {
    const container = document.getElementById(CONTAINER_ID);
    if (container) {
      container.innerHTML = '';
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
