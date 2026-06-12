/**
 * Helper utility for scraping active Math game state from DOM and Vue context,
 * and rendering a high-fidelity mockup on a Canvas 2D context.
 * Also includes Web Audio API interception for capturing game sound effects.
 */

// Draw a rounded rectangle on a canvas context
export function drawRoundRect(ctx, x, y, width, height, radius) {
  ctx.beginPath();
  ctx.moveTo(x + radius, y);
  ctx.lineTo(x + width - radius, y);
  ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
  ctx.lineTo(x + width, y + height - radius);
  ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
  ctx.lineTo(x + radius, y + height);
  ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
  ctx.lineTo(x, y + radius);
  ctx.quadraticCurveTo(x, y, x + radius, y);
  ctx.closePath();
}

// Scrapes the current Math game state from both local parameters and the DOM
export function scrapeMathGameDOM(gameState) {
  const context = {
    levelName: gameState.levelName || 'Math Game',
    score: gameState.score || 0,
    questionCount: gameState.questionCount || 0,
    questionsPerSession: gameState.questionsPerSession || 20,
    showHints: gameState.showHints !== false,
    userAnswer: gameState.userAnswer || null,
    feedback: gameState.feedback || null,
    feedbackEmoji: gameState.feedbackEmoji || '',
    type: 'generic', // 'equation' | 'reading' | 'tree' | 'generic'
    equation: null,
    reading: null,
    tree: null,
    emojis: [],
    options: [],
  };

  // 1. If standard equation level problem details are supplied
  if (
    gameState.problem &&
    !gameState.isReadingComprehension &&
    !gameState.isTachGop &&
    !gameState.isQuantity
  ) {
    const p = gameState.problem;
    context.type = 'equation';
    context.equation = {
      num1: p.num1,
      num2: p.num2,
      operator: p.operator,
      result: p.result,
      missingPart: p.missingPart,
    };
    context.options = p.options || [];
    return context;
  }

  // 2. Reading Comprehension
  if (gameState.isReadingComprehension && gameState.readingQuestion) {
    const q = gameState.readingQuestion;
    context.type = 'reading';
    context.reading = {
      questionText: q.question_text || '',
      instruction: q.instruction || '',
    };
    context.options = (q.options || []).map(o =>
      typeof o === 'object' ? o.content : o
    );

    // Scrape user selected option from DOM if empty
    if (!context.userAnswer) {
      const selectedEl = document.querySelector(
        '.border-yellow-400, .bg-yellow-50'
      );
      if (selectedEl) {
        context.userAnswer = selectedEl.innerText.trim();
      }
    }

    // Scrape feedback emoji
    const feedbackEl = document.querySelector('.text-7xl, .text-8xl');
    if (feedbackEl) {
      context.feedbackEmoji = feedbackEl.innerText.trim();
      context.feedback = context.feedbackEmoji ? 'FEEDBACK' : null;
    }
    return context;
  }

  // 3. Tách Gộp (AdditionAndSubtraction)
  const totalBox = document.querySelector(
    '.border-sky-400, .border-yellow-400'
  );
  const part1Box = document.querySelector(
    '.border-orange-400, .border-yellow-400'
  );
  const part2Box = document.querySelector(
    '.border-green-400, .border-yellow-400'
  );

  if (
    totalBox &&
    part1Box &&
    part2Box &&
    (document.querySelector('.fruit-wrap') || document.querySelector('line'))
  ) {
    context.type = 'tree';

    // Deduce which part is missing from DOM borders: the missing box has border-yellow-400 in AdditionAndSubtraction
    let missingBox = 'total';
    if (part1Box.classList.contains('border-yellow-400')) missingBox = 'part1';
    else if (part2Box.classList.contains('border-yellow-400'))
      missingBox = 'part2';

    context.tree = {
      total: totalBox.innerText.trim(),
      part1: part1Box.innerText.trim(),
      part2: part2Box.innerText.trim(),
      missing: missingBox,
    };

    // Scrape options
    const optBtns = document.querySelectorAll(
      '.grid button, .grid-cols-5 button'
    );
    context.options = Array.from(optBtns).map(b => b.innerText.trim());

    // Scrape selected answer
    const selectedEl = document.querySelector('.border-sky-500, .bg-sky-100');
    if (selectedEl) {
      context.userAnswer = selectedEl.innerText.trim();
    }

    // Scrape feedback emoji
    const feedbackEl = document.querySelector(
      '.text-\\[8rem\\], .text-\\[10rem\\]'
    );
    if (feedbackEl) {
      context.feedbackEmoji = feedbackEl.innerText.trim();
      context.feedback = context.feedbackEmoji ? 'FEEDBACK' : null;
    }
    return context;
  }

  // 4. Quantity Counting (MathematicsOfQuantity) - Scrape visual emojis & question
  const emojiSpans = document.querySelectorAll(
    '.tq-pop-in, .fruit-item, .tm-counter-pop'
  );
  if (emojiSpans.length > 0) {
    context.type = 'generic';
    context.emojis = Array.from(emojiSpans)
      .map(s => s.innerText.trim())
      .filter(Boolean);

    const questionEl = document.querySelector(
      '.text-xl.font-bold, .text-slate-800, .reading-instruction, h2, h3'
    );
    if (questionEl) {
      context.questionText = questionEl.innerText.trim();
    }

    // Options
    const optBtns = document.querySelectorAll(
      '.grid-cols-6 button, .grid button'
    );
    context.options = Array.from(optBtns).map(b => b.innerText.trim());

    // Selected
    const selectedEl = document.querySelector(
      '.border-yellow-400, .bg-yellow-50'
    );
    if (selectedEl) {
      context.userAnswer = selectedEl.innerText.trim();
    }

    // Feedback
    const feedbackEl = document.querySelector(
      '.text-7xl, .text-8xl, .text-6xl'
    );
    if (feedbackEl) {
      context.feedbackEmoji = feedbackEl.innerText.trim();
      context.feedback = context.feedbackEmoji ? 'FEEDBACK' : null;
    }
    return context;
  }

  // Generic fallback if DOM is not fully matchable
  const questionEl = document.querySelector(
    '.text-xl.font-bold, .text-slate-800, .reading-instruction, h2, h3'
  );
  if (questionEl) {
    context.questionText = questionEl.innerText.trim();
  }
  const optBtns = document.querySelectorAll('button');
  context.options = Array.from(optBtns)
    .map(b => b.innerText.trim())
    .filter(t => /^\d+$/.test(t))
    .slice(0, 6);

  return context;
}

// Wrap text helper for multiline rendering on canvas
function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
  const words = text.split(/\s+/);
  let line = '';
  let currentY = y;

  for (let n = 0; n < words.length; n++) {
    const testLine = line + words[n] + ' ';
    const metrics = ctx.measureText(testLine);
    const testWidth = metrics.width;
    if (testWidth > maxWidth && n > 0) {
      ctx.fillText(line, x, currentY);
      line = words[n] + ' ';
      currentY += lineHeight;
    } else {
      line = testLine;
    }
  }
  ctx.fillText(line, x, currentY);
  return currentY;
}

// Primary drawing function for Math gameplay frame
export function drawMathCanvasFrame(
  ctx,
  canvas,
  cameraVideo,
  cameraEnabled,
  gameState
) {
  const w = canvas.width;
  const h = canvas.height;
  const isPortrait = w < h;

  // 1. Get scraped game context
  const g = scrapeMathGameDOM(gameState);

  // 2. Fill background gradient
  const bgGrad = ctx.createLinearGradient(0, 0, w, h);
  bgGrad.addColorStop(0, '#FFE4EC');
  bgGrad.addColorStop(0.5, '#E0F2FF');
  bgGrad.addColorStop(1, '#E8FDF2');
  ctx.fillStyle = bgGrad;
  ctx.fillRect(0, 0, w, h);

  // Draw background details (Clouds, Balloons, Stars)
  ctx.font = '40px sans-serif';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';

  if (isPortrait) {
    ctx.fillText('☁️', 80, 150);
    ctx.fillText('✨', w - 80, 180);
    ctx.fillText('🎈', w - 100, 1100);
    ctx.fillText('⭐', 90, 1080);
  } else {
    ctx.fillText('☁️', 120, 120);
    ctx.fillText('✨', w - 120, 130);
    ctx.fillText('🎈', 100, 600);
    ctx.fillText('⭐', w - 100, 580);
  }

  // 3. Draw Header Bar (Progress, Level Title, Score)
  const headerX = isPortrait ? 30 : 240;
  const headerY = isPortrait ? 30 : 20;
  const headerW = w - headerX - (isPortrait ? 30 : 80);
  const headerH = isPortrait ? 80 : 60;

  // Header background capsule
  ctx.save();
  ctx.shadowColor = 'rgba(0, 0, 0, 0.04)';
  ctx.shadowBlur = 8;
  ctx.shadowOffsetY = 3;
  ctx.fillStyle = 'rgba(255, 255, 255, 0.9)';
  drawRoundRect(ctx, headerX, headerY, headerW, headerH, headerH / 2);
  ctx.fill();
  ctx.restore();

  // Level Title Text
  ctx.fillStyle = '#1E293B';
  ctx.font = `bold ${isPortrait ? '20px' : '18px'} "Baloo 2", sans-serif`;
  ctx.textAlign = 'left';
  ctx.textBaseline = 'middle';
  const displayLevelName = g.levelName;
  ctx.fillText(displayLevelName, headerX + 25, headerY + headerH / 2);

  // Progress Bar
  const progPct =
    g.questionsPerSession > 0
      ? Math.min(1, (g.questionCount + 1) / g.questionsPerSession)
      : 0;
  const progBarW = isPortrait ? 120 : 200;
  const progBarH = 14;
  const progBarX = headerX + headerW - progBarW - (isPortrait ? 120 : 150);
  const progBarY = headerY + (headerH - progBarH) / 2;

  ctx.fillStyle = '#E2E8F0';
  drawRoundRect(ctx, progBarX, progBarY, progBarW, progBarH, progBarH / 2);
  ctx.fill();

  if (progPct > 0) {
    const progGrad = ctx.createLinearGradient(
      progBarX,
      0,
      progBarX + progBarW,
      0
    );
    progGrad.addColorStop(0, '#FF4D9E');
    progGrad.addColorStop(1, '#FF8830');
    ctx.fillStyle = progGrad;
    drawRoundRect(
      ctx,
      progBarX,
      progBarY,
      progBarW * progPct,
      progBarH,
      progBarH / 2
    );
    ctx.fill();
  }

  // Progress count text
  ctx.fillStyle = '#64748B';
  ctx.font = 'bold 14px Arial';
  ctx.textAlign = 'left';
  ctx.fillText(
    `${g.questionCount + 1}/${g.questionsPerSession}`,
    progBarX + progBarW + 12,
    headerY + headerH / 2
  );

  // Score/Points text
  ctx.fillStyle = '#EC4899';
  ctx.font = 'bold 16px "Baloo 2", sans-serif';
  ctx.textAlign = 'right';
  ctx.fillText(
    `${g.score * 10} Điểm`,
    headerX + headerW - 25,
    headerY + headerH / 2
  );

  // 4. Draw central main white card
  const cardX = isPortrait ? 30 : 240;
  const cardY = isPortrait ? 130 : 100;
  const cardW = w - cardX - (isPortrait ? 30 : 80);
  const cardH = isPortrait ? 880 : 490;

  ctx.save();
  ctx.shadowColor = 'rgba(0, 0, 0, 0.05)';
  ctx.shadowBlur = 16;
  ctx.shadowOffsetY = 6;
  ctx.fillStyle = '#FFFFFF';
  drawRoundRect(ctx, cardX, cardY, cardW, cardH, 32);
  ctx.fill();

  // Add yellow border to card matching Little Cat math style
  ctx.strokeStyle = '#FEF08A';
  ctx.lineWidth = 10;
  ctx.stroke();
  ctx.restore();

  // 5. Draw Card Contents based on type
  if (g.type === 'equation') {
    const eq = g.equation;
    const num1Str =
      eq.missingPart === 0 ? g.userAnswer || '?' : String(eq.num1);
    const opStr = eq.operator;
    const num2Str =
      eq.missingPart === 1 ? g.userAnswer || '?' : String(eq.num2);
    const eqSign = '=';
    const resultStr =
      eq.missingPart === 2 ? g.userAnswer || '?' : String(eq.result);

    const items = [
      {
        val: num1Str,
        isMissing: eq.missingPart === 0,
        color: '#2563EB',
        bg: '#EFF6FF',
      },
      { val: opStr, isOperator: true, color: '#EC4899' },
      {
        val: num2Str,
        isMissing: eq.missingPart === 1,
        color: '#16A34A',
        bg: '#F0FDF4',
      },
      { val: eqSign, isOperator: true, color: '#3B82F6' },
      {
        val: resultStr,
        isMissing: eq.missingPart === 2,
        color: '#1D4ED8',
        bg: '#EFF6FF',
      },
    ];

    // Calculate alignment
    const boxSize = isPortrait ? 90 : 110;
    const opWidth = isPortrait ? 40 : 50;
    const gap = isPortrait ? 10 : 20;

    let totalW = 0;
    items.forEach(item => {
      totalW += item.isOperator ? opWidth : boxSize;
    });
    totalW += (items.length - 1) * gap;

    let startX = cardX + (cardW - totalW) / 2;
    const centerY = cardY + (isPortrait ? 240 : 180);

    items.forEach(item => {
      if (item.isOperator) {
        ctx.fillStyle = item.color;
        ctx.font = `black ${isPortrait ? '48px' : '64px'} "Baloo 2", sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(item.val, startX + opWidth / 2, centerY);
        startX += opWidth + gap;
      } else {
        ctx.save();
        if (item.isMissing) {
          ctx.fillStyle = '#FEF9C3';
          drawRoundRect(
            ctx,
            startX,
            centerY - boxSize / 2,
            boxSize,
            boxSize,
            20
          );
          ctx.fill();

          ctx.strokeStyle = '#FACC15';
          ctx.lineWidth = 4;
          ctx.setLineDash([6, 6]);
          ctx.stroke();
          ctx.fillStyle = '#CA8A04';
        } else {
          ctx.fillStyle = item.bg;
          drawRoundRect(
            ctx,
            startX,
            centerY - boxSize / 2,
            boxSize,
            boxSize,
            20
          );
          ctx.fill();

          ctx.strokeStyle = '#E2E8F0';
          ctx.lineWidth = 3;
          ctx.stroke();
          ctx.fillStyle = item.color;
        }

        ctx.font = `black ${isPortrait ? '42px' : '54px'} "Baloo 2", sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(item.val, startX + boxSize / 2, centerY);
        ctx.restore();

        // Draw visual circles as hints under the standard equation numbers (only for smaller numbers <= 10)
        if (g.showHints && !item.isMissing) {
          const count = parseInt(item.val, 10);
          if (Number.isFinite(count) && count > 0 && count <= 10) {
            ctx.save();
            ctx.fillStyle = item.color + '40'; // Semi-transparent
            const dotR = 6;
            const dotY = centerY + boxSize / 2 + 25;

            // Layout dots in a row centered under the box
            const dotGap = 10;
            const dotsW = count * (dotR * 2) + (count - 1) * dotGap;
            let dotStartX = startX + (boxSize - dotsW) / 2 + dotR;

            for (let i = 0; i < count; i++) {
              ctx.beginPath();
              ctx.arc(dotStartX, dotY, dotR, 0, Math.PI * 2);
              ctx.fill();
              dotStartX += dotR * 2 + dotGap;
            }
            ctx.restore();
          }
        }

        startX += boxSize + gap;
      }
    });
  } else if (g.type === 'reading') {
    // Reading comprehension question text
    ctx.fillStyle = '#1E293B';
    ctx.font = `bold ${isPortrait ? '22px' : '26px'} "Baloo 2", sans-serif`;
    ctx.textAlign = 'left';
    ctx.textBaseline = 'top';

    const textX = cardX + 40;
    const textW = cardW - 80;
    const startY = cardY + 50;

    const endY = wrapText(
      ctx,
      g.reading.questionText,
      textX,
      startY,
      textW,
      isPortrait ? 34 : 38
    );

    if (g.showHints && g.reading.instruction) {
      ctx.fillStyle = '#64748B';
      ctx.font = `italic ${isPortrait ? '18px' : '20px'} sans-serif`;
      ctx.fillText(g.reading.instruction, textX, endY + 30);
    }
  } else if (g.type === 'tree') {
    // Decompose/Compose Tree (Tách Gộp)
    const tree = g.tree;
    const treeX = cardX + cardW / 2;
    const treeY = cardY + (isPortrait ? 220 : 160);

    const rTop = isPortrait ? 44 : 54;
    const rBottom = isPortrait ? 40 : 48;
    const yTop = treeY - 80;
    const yBottom = treeY + 80;
    const xLeft = treeX - 110;
    const xRight = treeX + 110;

    // Draw lines
    ctx.strokeStyle = '#CBD5E1';
    ctx.lineWidth = 4;
    ctx.beginPath();
    ctx.moveTo(treeX, yTop + 20);
    ctx.lineTo(xLeft, yBottom - 20);
    ctx.moveTo(treeX, yTop + 20);
    ctx.lineTo(xRight, yBottom - 20);
    ctx.stroke();

    // Top box (Total)
    ctx.save();
    if (tree.missing === 'total') {
      ctx.fillStyle = '#FEF9C3';
      ctx.strokeStyle = '#FACC15';
      ctx.lineWidth = 4;
      ctx.setLineDash([6, 6]);
    } else {
      ctx.fillStyle = '#EFF6FF';
      ctx.strokeStyle = '#38BDF8';
      ctx.lineWidth = 3;
    }
    ctx.beginPath();
    ctx.arc(treeX, yTop, rTop, 0, Math.PI * 2);
    ctx.fill();
    ctx.stroke();
    ctx.restore();

    ctx.fillStyle = tree.missing === 'total' ? '#CA8A04' : '#0369A1';
    ctx.font = `black ${isPortrait ? '32px' : '40px'} "Baloo 2", sans-serif`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(
      tree.missing === 'total' ? g.userAnswer || '?' : tree.total,
      treeX,
      yTop
    );

    // Left box (Part 1)
    ctx.save();
    if (tree.missing === 'part1') {
      ctx.fillStyle = '#FEF9C3';
      ctx.strokeStyle = '#FACC15';
      ctx.lineWidth = 4;
      ctx.setLineDash([6, 6]);
    } else {
      ctx.fillStyle = '#FFF7ED';
      ctx.strokeStyle = '#FB923C';
      ctx.lineWidth = 3;
    }
    ctx.beginPath();
    ctx.arc(xLeft, yBottom, rBottom, 0, Math.PI * 2);
    ctx.fill();
    ctx.stroke();
    ctx.restore();

    ctx.fillStyle = tree.missing === 'part1' ? '#CA8A04' : '#C2410C';
    ctx.font = `black ${isPortrait ? '28px' : '36px'} "Baloo 2", sans-serif`;
    ctx.fillText(
      tree.missing === 'part1' ? g.userAnswer || '?' : tree.part1,
      xLeft,
      yBottom
    );

    // Right box (Part 2)
    ctx.save();
    if (tree.missing === 'part2') {
      ctx.fillStyle = '#FEF9C3';
      ctx.strokeStyle = '#FACC15';
      ctx.lineWidth = 4;
      ctx.setLineDash([6, 6]);
    } else {
      ctx.fillStyle = '#F0FDF4';
      ctx.strokeStyle = '#4ADE80';
      ctx.lineWidth = 3;
    }
    ctx.beginPath();
    ctx.arc(xRight, yBottom, rBottom, 0, Math.PI * 2);
    ctx.fill();
    ctx.stroke();
    ctx.restore();

    ctx.fillStyle = tree.missing === 'part2' ? '#CA8A04' : '#15803D';
    ctx.font = `black ${isPortrait ? '28px' : '36px'} "Baloo 2", sans-serif`;
    ctx.fillText(
      tree.missing === 'part2' ? g.userAnswer || '?' : tree.part2,
      xRight,
      yBottom
    );
  } else {
    // Generic Quantity count layout
    if (g.questionText) {
      ctx.fillStyle = '#1E293B';
      ctx.font = `bold ${isPortrait ? '22px' : '26px'} "Baloo 2", sans-serif`;
      ctx.textAlign = 'center';
      ctx.textBaseline = 'top';
      wrapText(
        ctx,
        g.questionText,
        cardX + cardW / 2,
        cardY + 40,
        cardW - 80,
        36
      );
    }

    // Draw Emoji Grid
    if (g.emojis.length > 0) {
      ctx.font = `${isPortrait ? '48px' : '64px'} sans-serif`;
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';

      const cols = Math.min(5, Math.ceil(Math.sqrt(g.emojis.length)));
      const itemW = isPortrait ? 60 : 80;
      const itemH = isPortrait ? 60 : 80;
      const rowCount = Math.ceil(g.emojis.length / cols);
      const startGridY = cardY + (isPortrait ? 220 : 160);

      g.emojis.forEach((emoji, idx) => {
        const r = Math.floor(idx / cols);
        const c = idx % cols;
        const currentCols =
          r === rowCount - 1 ? g.emojis.length % cols || cols : cols;

        const xPos =
          cardX + (cardW - (currentCols - 1) * itemW) / 2 + c * itemW;
        const yPos = startGridY + r * itemH;
        ctx.fillText(emoji, xPos, yPos);
      });
    }
  }

  // 6. Draw Answer Choices Buttons
  if (g.options.length > 0) {
    const opts = g.options;

    // Choose layout depending on options format
    const isTextOptions = opts.some(o => o.length > 3);
    const btnH = isPortrait ? 52 : 60;

    if (isTextOptions) {
      // Stack options vertically or 2x2 grid
      const btnW = isPortrait ? cardW - 80 : 340;
      const cols = isPortrait ? 1 : 2;
      const rows = Math.ceil(opts.length / cols);

      const gapX = 30;
      const gapY = 15;
      const gridTotalW = cols * btnW + (cols - 1) * gapX;
      const startGridY = cardY + cardH - (rows * btnH + (rows - 1) * gapY) - 35;

      opts.forEach((opt, idx) => {
        const r = Math.floor(idx / cols);
        const c = idx % cols;
        const currentCols = r === rows - 1 ? opts.length % cols || cols : cols;

        const btnX = cardX + (cardW - gridTotalW) / 2 + c * (btnW + gapX);
        const btnY = startGridY + r * (btnH + gapY);

        ctx.save();
        const isSel = String(opt) === String(g.userAnswer);

        ctx.fillStyle = isSel ? '#FEF9C3' : '#FFFFFF';
        ctx.strokeStyle = isSel ? '#EAB308' : '#DBEAFE';
        ctx.lineWidth = isSel ? 5 : 4;

        drawRoundRect(ctx, btnX, btnY, btnW, btnH, 16);
        ctx.fill();
        ctx.stroke();
        ctx.restore();

        ctx.fillStyle = '#1E3A8A';
        ctx.font = 'bold 16px sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(opt, btnX + btnW / 2, btnY + btnH / 2);
      });
    } else {
      // Standard numeric options - horizontal row or 2 rows
      const btnW = isPortrait ? 76 : 100;
      const cols = isPortrait ? 3 : 6;
      const rows = Math.ceil(opts.length / cols);

      const gapX = isPortrait ? 15 : 18;
      const gapY = 15;
      const gridTotalW = cols * btnW + (cols - 1) * gapX;
      const startGridY = cardY + cardH - (rows * btnH + (rows - 1) * gapY) - 35;

      opts.forEach((opt, idx) => {
        const r = Math.floor(idx / cols);
        const c = idx % cols;

        const btnX = cardX + (cardW - gridTotalW) / 2 + c * (btnW + gapX);
        const btnY = startGridY + r * (btnH + gapY);

        ctx.save();
        const isSel = String(opt) === String(g.userAnswer);

        ctx.fillStyle = isSel ? '#FEF9C3' : '#FFFFFF';
        ctx.strokeStyle = isSel ? '#EAB308' : '#DBEAFE';
        ctx.lineWidth = isSel ? 5 : 4;

        drawRoundRect(ctx, btnX, btnY, btnW, btnH, 20);
        ctx.fill();
        ctx.stroke();
        ctx.restore();

        ctx.fillStyle = '#1E3A8A';
        ctx.font = `bold ${isPortrait ? '20px' : '24px'} "Baloo 2", sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(opt, btnX + btnW / 2, btnY + btnH / 2);
      });
    }
  }

  // 7. Draw Feedback overlay (emojis) if correct or wrong
  if (g.feedbackEmoji) {
    ctx.save();
    ctx.font = '140px sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    // Transparent dark backdrop under the emoji
    ctx.fillStyle = 'rgba(15, 23, 42, 0.1)';
    ctx.fillRect(cardX, cardY, cardW, cardH);

    ctx.shadowColor = 'rgba(0, 0, 0, 0.2)';
    ctx.shadowBlur = 24;
    ctx.shadowOffsetY = 8;
    ctx.fillText(g.feedbackEmoji, cardX + cardW / 2, cardY + cardH / 2 - 20);
    ctx.restore();
  }

  // 8. Circular Webcam Stream overlay
  const diameter = isPortrait ? 130 : 160;
  const radius = diameter / 2;
  const camX = isPortrait ? w - diameter - 24 : 40;
  const camY = isPortrait ? 120 : 100;

  ctx.save();
  ctx.beginPath();
  ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
  ctx.closePath();
  ctx.clip();

  if (cameraEnabled && cameraVideo && cameraVideo.readyState >= 2) {
    ctx.translate(camX + diameter, camY);
    ctx.scale(-1, 1);
    ctx.drawImage(cameraVideo, 0, 0, diameter, diameter);
  } else {
    // If webcam is off, draw a generic color background and initials
    ctx.fillStyle = '#3B82F6';
    ctx.fillRect(camX, camY, diameter, diameter);
    ctx.fillStyle = '#FFFFFF';
    ctx.font = 'bold 36px sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('😸', camX + radius, camY + radius);
  }
  ctx.restore();

  // Draw white border for webcam
  ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
  ctx.lineWidth = 4;
  ctx.beginPath();
  ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
  ctx.stroke();
}

// Global AudioContext hook for capturing system audio
let globalAudioCtx = null;
let globalAudioDestination = null;

// Intercept window.Audio to route all game sound effects to a global Web Audio node
if (typeof window !== 'undefined' && !window._audioIntercepted) {
  window._audioIntercepted = true;
  const OriginalAudio = window.Audio;

  window.Audio = function (src) {
    const audio = new OriginalAudio(src);
    audio.crossOrigin = 'anonymous'; // prevent CORS taint issues

    audio.addEventListener('play', () => {
      // Lazy-load AudioContext on user interaction
      if (
        !globalAudioCtx &&
        (window.globalAudioCtx || window.globalAudioDestination)
      ) {
        globalAudioCtx = window.globalAudioCtx;
        globalAudioDestination = window.globalAudioDestination;
      }

      if (globalAudioCtx && globalAudioDestination) {
        try {
          if (!audio._sourceNode) {
            audio._sourceNode = globalAudioCtx.createMediaElementSource(audio);
            audio._sourceNode.connect(globalAudioDestination);
            audio._sourceNode.connect(globalAudioCtx.destination);
          }
        } catch (e) {
          console.warn('AudioContext interception failed:', e);
        }
      }
    });

    return audio;
  };
}

// Initializes global AudioContext if it hasn't been done already
export function initGlobalAudioContext() {
  if (typeof window === 'undefined') return;
  if (!globalAudioCtx) {
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (AudioContextClass) {
      try {
        globalAudioCtx = new AudioContextClass();
        globalAudioDestination = globalAudioCtx.createMediaStreamDestination();
        window.globalAudioCtx = globalAudioCtx;
        window.globalAudioDestination = globalAudioDestination;
      } catch (e) {
        console.warn('Failed to initialize global AudioContext:', e);
      }
    }
  }
}
