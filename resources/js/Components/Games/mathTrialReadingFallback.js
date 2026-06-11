/**
 * Offline pool for Math Trial Zone reading modes (guests / API unavailable).
 * Shape matches MathReadingComprehension normalized questions.
 */

function q(id, text, correct, opts, answerType = 'number', instruction = null) {
  return {
    id,
    question_text: text,
    instruction,
    question_audio: null,
    correct_answer: correct,
    answer_type: answerType,
    options: opts.map((content, index) => ({
      id: index,
      content: String(content),
    })),
  };
}

const RD1 = [
  q(
    'rd1-001',
    'Tom has 2 apples. Mom gives him 3 more apples. How many apples does Tom have now?',
    '5',
    ['5', '4', '3', '2']
  ),
  q(
    'rd1-002',
    'Mai has 4 cookies. She eats 1 cookie. How many cookies does Mai have left?',
    '3',
    ['2', '5', '3', '4']
  ),
  q(
    'rd1-003',
    'Lan sees 3 birds in the tree. 2 more birds fly to the tree. How many birds are there now?',
    '5',
    ['3', '4', '1', '5']
  ),
  q(
    'rd1-004',
    'Ben has 1 toy car. Dad gives him 2 more toy cars. How many toy cars does Ben have?',
    '3',
    ['3', '2', '4', '1']
  ),
  q(
    'rd1-005',
    'There are 5 stars on the chart. 2 stars are taken away. How many stars are left?',
    '3',
    ['3', '5', '2', '7']
  ),
];

const RD2 = [
  q(
    'rd2-001',
    'Tom has 3 marbles on the table. He puts 4 more marbles on the table. How many marbles are on the table now?',
    '7',
    ['7', '6', '8', '5']
  ),
  q(
    'rd2-002',
    'Sara has 8 stickers. She gives 3 stickers to her friend. How many stickers does Sara have left?',
    '5',
    ['5', '8', '3', '11']
  ),
  q(
    'rd2-003',
    'A box has 6 crayons. Mom adds 2 more crayons. How many crayons are in the box now?',
    '8',
    ['8', '6', '4', '10']
  ),
  q(
    'rd2-004',
    'Leo counts 9 ducks. 4 ducks swim away. How many ducks are still there?',
    '5',
    ['5', '9', '4', '13']
  ),
  q(
    'rd2-005',
    'Mia has 7 beads. She finds 3 more beads. How many beads does Mia have now?',
    '10',
    ['10', '7', '3', '9']
  ),
];

const RD5 = [
  q(
    'rd5-001',
    'Look: Jack has 3 pencils, and Mai has 3. Is it a tie?',
    'Both the same',
    ['Mai', 'Both the same', 'Jack'],
    'text'
  ),
  q(
    'rd5-002',
    'Zoe has 4 stars. Jack has 4 stars. Do they have the same amount?',
    'Both the same',
    ['Both the same', 'Jack', 'Zoe'],
    'text'
  ),
  q(
    'rd5-003',
    'Tom has 5 balls. Ben has 3 balls. Who has more?',
    'Tom',
    ['Tom', 'Ben', 'Both the same'],
    'text'
  ),
  q(
    'rd5-004',
    'Anna has 2 books. Ben has 6 books. Who has fewer?',
    'Anna',
    ['Ben', 'Anna', 'Both the same'],
    'text'
  ),
  q(
    'rd5-005',
    'Lily and Max each have 7 stickers. Are their amounts equal?',
    'Both the same',
    ['Lily', 'Both the same', 'Max'],
    'text'
  ),
];

const RD8 = [
  q(
    'rd8-001',
    'Tom has 2 bags. Each bag has 2 apples. How many apples does Tom have?',
    '4',
    ['2', '3', '5', '4']
  ),
  q(
    'rd8-002',
    'On each of 2 sheets, Mai places 3 cookies. How many cookies does Mai place in all?',
    '6',
    ['6', '7', '5', '4']
  ),
  q(
    'rd8-003',
    'Sam buys 3 packs of marbles. Each pack has 2 marbles. How many marbles does Sam get?',
    '6',
    ['6', '5', '4', '8']
  ),
  q(
    'rd8-004',
    'There are 4 rows of chairs. Each row has 2 chairs. How many chairs are there?',
    '8',
    ['8', '6', '10', '4']
  ),
  q(
    'rd8-005',
    'Each plate has 5 grapes. There are 3 plates. How many grapes are there in all?',
    '15',
    ['15', '12', '10', '8']
  ),
];

export const MATH_TRIAL_READING_FALLBACK = {
  rd1: RD1,
  rd2: RD2,
  rd5: RD5,
  rd8: RD8,
};

export function buildTrialReadingSession(levelKey, limit = 20) {
  const pool = MATH_TRIAL_READING_FALLBACK[levelKey] ?? RD1;
  if (pool.length >= limit) {
    return shuffle([...pool]).slice(0, limit);
  }
  const out = [];
  while (out.length < limit) {
    out.push(...shuffle([...pool]));
  }
  return out.slice(0, limit);
}

function shuffle(arr) {
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr;
}
