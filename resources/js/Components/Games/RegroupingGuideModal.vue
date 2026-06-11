<template>
  <Teleport to="body">
    <Transition name="rgm-fade">
      <div
        v-if="open"
        class="fixed inset-0 z-[220] flex items-center justify-center bg-slate-900/55 px-3 py-4 backdrop-blur-[2px]"
        @click.self="$emit('close')"
      >
        <div
          class="w-full max-w-md rounded-3xl border-4 border-purple-200 bg-gradient-to-b from-purple-50 to-white p-3 shadow-2xl sm:p-4"
          role="dialog"
          aria-modal="true"
        >
          <div
            class="mb-3 rounded-2xl border-2 border-amber-200 bg-amber-50 p-3 text-base font-bold leading-relaxed text-purple-900 sm:text-lg"
          >
            {{ currentStep.bubble }}
          </div>

          <div
            class="rounded-2xl border-2 border-purple-200 bg-white p-3 sm:p-4"
          >
            <div class="rgm-grid mx-auto w-fit">
              <div class="rgm-carry-slot rgm-carry-slot--minuend-tens">
                <span v-if="showCarryDigit" class="rgm-carry">{{
                  showCarryDigit
                }}</span>
                <span v-else-if="showBorrowHint" class="rgm-carry">1</span>
              </div>

              <div class="rgm-op">{{ operator }}</div>
              <div :class="['rgm-digit', 'rgm-tens', digitClass('aT')]">
                {{ displayAT }}
              </div>
              <div
                :class="[
                  'rgm-digit',
                  'rgm-ones',
                  digitClass('aO'),
                  displayAO >= 10 ? 'rgm-ones-borrowed' : '',
                ]"
              >
                {{ displayAO }}
              </div>

              <div :class="['rgm-digit', 'rgm-tens', digitClass('bT')]">
                {{ bT }}
              </div>
              <div :class="['rgm-digit', 'rgm-ones', digitClass('bO')]">
                {{ bO }}
              </div>

              <div class="rgm-divider" />

              <div
                :class="[
                  'rgm-digit',
                  'rgm-tens',
                  'rgm-result',
                  digitClass('rT'),
                ]"
              >
                {{ showResultTens ? rT : '' }}
              </div>
              <div
                :class="[
                  'rgm-digit',
                  'rgm-ones',
                  'rgm-result',
                  digitClass('rO'),
                ]"
              >
                {{ showResultOnes ? rO : '' }}
              </div>
            </div>
          </div>

          <div class="mt-3 h-2 overflow-hidden rounded-full bg-purple-100">
            <div
              class="h-full rounded-full bg-gradient-to-r from-fuchsia-500 to-violet-500 transition-all duration-300"
              :style="{ width: `${progressPct}%` }"
            />
          </div>

          <div class="mt-4 flex flex-wrap justify-center gap-2">
            <button
              type="button"
              class="rounded-full bg-violet-500 px-4 py-2 text-sm font-black text-white shadow"
              :disabled="stepIndex >= steps.length - 1"
              @click="nextStep"
            >
              Tiếp theo
            </button>
            <button
              type="button"
              class="rounded-full bg-emerald-500 px-4 py-2 text-sm font-black text-white shadow"
              @click="resetGuide"
            >
              Làm lại
            </button>
            <button
              type="button"
              class="rounded-full bg-slate-500 px-4 py-2 text-sm font-black text-white shadow"
              @click="$emit('close')"
            >
              Đóng
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';

const props = defineProps({
  open: { type: Boolean, default: false },
  num1: { type: Number, default: 0 },
  num2: { type: Number, default: 0 },
  operator: { type: String, default: '+' },
});

defineEmits(['close']);

const stepIndex = ref(0);
const autoPlaying = ref(false);
let autoTimer = null;

const aT = computed(() => Math.floor(props.num1 / 10));
const aO = computed(() => props.num1 % 10);
const bT = computed(() => Math.floor(props.num2 / 10));
const bO = computed(() => props.num2 % 10);
const result = computed(() =>
  props.operator === '+' ? props.num1 + props.num2 : props.num1 - props.num2
);
const rT = computed(() => Math.floor(result.value / 10));
const rO = computed(() => result.value % 10);
const carry = computed(() => Math.floor((aO.value + bO.value) / 10));
const borrow = computed(() => (aO.value < bO.value ? 1 : 0));
/** After borrow step: tens shows reduced value; ones shows 10 (not on borrow step — avoids “210”). */
const showBorrowedColumns = computed(
  () => props.operator === '-' && borrow.value && stepIndex.value >= 2
);
const displayAT = computed(() =>
  showBorrowedColumns.value ? Math.max(0, aT.value - 1) : aT.value
);
const displayAO = computed(() =>
  showBorrowedColumns.value ? aO.value + 10 : aO.value
);

const steps = computed(() => {
  if (props.operator === '+') {
    const base = [
      {
        bubble: `Bước 1: Cộng hàng đơn vị trước: ${aO.value} + ${bO.value}.`,
        highlight: ['aO', 'bO'],
      },
    ];
    if (carry.value > 0) {
      base.push({
        bubble: `Ta được ${aO.value + bO.value}. Viết ${rO.value}, nhớ 1 sang hàng chục.`,
        highlight: ['aO', 'bO'],
        showCarry: true,
        showResultOnes: true,
      });
      base.push({
        bubble: `Bước 2: Cộng hàng chục: ${aT.value} + ${bT.value} + 1 = ${rT.value}.`,
        highlight: ['aT', 'bT'],
        showCarry: true,
        showResultOnes: true,
      });
    } else {
      base.push({
        bubble: `Viết ${rO.value} xuống hàng đơn vị. Không cần nhớ.`,
        highlight: ['aO', 'bO'],
        showResultOnes: true,
      });
      base.push({
        bubble: `Bước 2: Cộng hàng chục: ${aT.value} + ${bT.value} = ${rT.value}.`,
        highlight: ['aT', 'bT'],
        showResultOnes: true,
      });
    }
    base.push({
      bubble: `Viết ${rT.value} xuống hàng chục. Kết quả: ${props.num1} + ${props.num2} = ${result.value}.`,
      showCarry: carry.value > 0,
      showResultOnes: true,
      showResultTens: true,
      highlight: [],
    });
    return base;
  }

  const base = [
    {
      bubble: `Bước 1: Trừ hàng đơn vị — lấy ${aO.value} trừ ${bO.value}.`,
      highlight: ['aO', 'bO'],
    },
  ];
  if (borrow.value) {
    base.push({
      bubble: `${aO.value} không trừ được ${bO.value}, mượn 1 từ hàng chục.`,
      highlight: ['aT', 'aO'],
      showBorrow: true,
    });
    base.push({
      bubble: `Hàng đơn vị mới là ${aO.value + 10}. Ta có ${aO.value + 10} trừ ${bO.value} bằng ${rO.value}.`,
      highlight: ['aO', 'bO'],
      showBorrow: true,
      showResultOnes: true,
    });
    base.push({
      bubble: `Bước 2: Hàng chục còn ${aT.value - 1}. Ta có ${aT.value - 1} trừ ${bT.value} bằng ${rT.value}.`,
      highlight: ['aT', 'bT'],
      showBorrow: true,
      showResultOnes: true,
    });
  } else {
    base.push({
      bubble: `Trừ được ngay: ${aO.value} trừ ${bO.value} bằng ${rO.value}.`,
      highlight: ['aO', 'bO'],
      showResultOnes: true,
    });
    base.push({
      bubble: `Bước 2: Trừ hàng chục — ${aT.value} trừ ${bT.value} bằng ${rT.value}.`,
      highlight: ['aT', 'bT'],
      showResultOnes: true,
    });
  }
  base.push({
    bubble: `Viết kết quả: ${props.num1} - ${props.num2} = ${result.value}.`,
    showBorrow: borrow.value > 0,
    showResultOnes: true,
    showResultTens: true,
    highlight: [],
  });
  return base;
});

const currentStep = computed(
  () => steps.value[stepIndex.value] ?? steps.value[0] ?? { bubble: '' }
);
const progressPct = computed(() =>
  steps.value.length ? ((stepIndex.value + 1) / steps.value.length) * 100 : 0
);

const showCarryDigit = computed(() =>
  currentStep.value.showCarry ? carry.value || '' : ''
);
/** Chỉ khi đang mượn (chưa đổi 2→1 và 10 ở hàng đơn vị); sau đó dùng số trên lưới */
const showBorrowHint = computed(
  () =>
    currentStep.value.showBorrow &&
    borrow.value > 0 &&
    !showBorrowedColumns.value
);
const showResultOnes = computed(() => !!currentStep.value.showResultOnes);
const showResultTens = computed(() => !!currentStep.value.showResultTens);

function digitClass(key) {
  const hit = (currentStep.value.highlight || []).includes(key);
  return hit ? 'rgm-digit rgm-highlight' : 'rgm-digit';
}

function nextStep() {
  if (stepIndex.value < steps.value.length - 1) {
    stepIndex.value += 1;
  }
}

function resetGuide() {
  stopAuto();
  stepIndex.value = 0;
}

function stopAuto() {
  autoPlaying.value = false;
  if (autoTimer !== null) {
    window.clearTimeout(autoTimer);
    autoTimer = null;
  }
}

function startAuto() {
  if (autoPlaying.value) return;
  autoPlaying.value = true;
  const run = () => {
    if (!autoPlaying.value) return;
    if (stepIndex.value >= steps.value.length - 1) {
      stopAuto();
      return;
    }
    stepIndex.value += 1;
    autoTimer = window.setTimeout(run, 1300);
  };
  autoTimer = window.setTimeout(run, 900);
}

watch(
  () => [props.open, props.num1, props.num2, props.operator],
  () => {
    resetGuide();
  }
);

onBeforeUnmount(() => stopAuto());
</script>

<style scoped>
.rgm-grid {
  display: grid;
  /* Cột số hẹp — 48 gần nhau theo chiều ngang */
  grid-template-columns: 3.05rem 3.05rem 3.05rem;
  grid-template-rows: minmax(1.75rem, auto) repeat(2, auto) 0.45rem repeat(
      2,
      auto
    );
  column-gap: 0.15rem;
  row-gap: 0.15rem;
  align-items: center;
  justify-items: center;
}

/* Nhớ / mượn: đặt trên hàng chục của số bị trừ (hàng trên), không lệch sang số trừ */
.rgm-carry-slot--minuend-tens {
  grid-column: 2;
  grid-row: 1;
  justify-self: center;
  align-self: end;
}

.rgm-op {
  grid-column: 1;
  grid-row: 2 / 4;
  align-self: center;
  justify-self: center;
  font-family: 'Nunito', sans-serif;
  font-size: 2.8rem;
  font-weight: 900;
  line-height: 1;
  color: #2563eb;
}

.rgm-tens {
  grid-column: 2;
}

.rgm-ones {
  grid-column: 3;
}

.rgm-digit {
  font-family: 'Nunito', sans-serif;
  font-size: clamp(2.7rem, 8vw, 3.25rem);
  font-weight: 900;
  line-height: 1;
  color: #2563eb;
  min-height: 3.15rem;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  letter-spacing: -0.04em;
}

.rgm-digit.rgm-highlight {
  color: #dc2626;
  transform: scale(1.08);
}

.rgm-digit.rgm-ones-borrowed {
  font-size: clamp(2.15rem, 6.5vw, 2.65rem);
  letter-spacing: -0.06em;
}

.rgm-digit.rgm-result {
  color: #15803d;
}

.rgm-divider {
  grid-column: 1 / -1;
  grid-row: 5;
  width: 100%;
  height: 0;
  border: none;
  border-top: 3px solid #555;
  margin: 0.25rem 0 0.15rem;
}

.rgm-result {
  grid-row: 6;
}

.rgm-carry {
  display: inline-flex;
  width: 1.65rem;
  height: 1.65rem;
  align-items: center;
  justify-content: center;
  border-radius: 999px;
  border: 2px solid #ea580c;
  background: #fff7ed;
  color: #ea580c;
  font-size: 0.95rem;
  font-weight: 900;
  font-family: 'Nunito', sans-serif;
}

.rgm-fade-enter-active,
.rgm-fade-leave-active {
  transition: opacity 0.2s ease;
}
.rgm-fade-enter-from,
.rgm-fade-leave-to {
  opacity: 0;
}
</style>
