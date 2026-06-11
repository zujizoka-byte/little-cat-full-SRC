export function shuffleAndPick(items, limit) {
  const pool = [...items];

  for (let i = pool.length - 1; i > 0; i -= 1) {
    const j = Math.floor(Math.random() * (i + 1));
    [pool[i], pool[j]] = [pool[j], pool[i]];
  }

  if (!limit || limit >= pool.length) {
    return pool;
  }

  return pool.slice(0, limit);
}
