<template>
  <component
    :is="Current"
    v-bind="extraProps"
    @correct="emit('correct')"
    @wrong="emit('wrong')"
    @next="emit('next')"
  />
</template>

<script setup>
import { computed } from 'vue';
import MathematicsOfQuantityCountObjects from './MathematicsOfQuantity/MathematicsOfQuantityCountObjects.vue';
import MathematicsOfQuantityMatching from './MathematicsOfQuantity/MathematicsOfQuantityMatching.vue';
import MathematicsOfQuantityComparing from './MathematicsOfQuantity/MathematicsOfQuantityComparing.vue';
import MathematicsOfQuantityMissing from './MathematicsOfQuantity/MathematicsOfQuantityMissing.vue';
import MathematicsOfQuantityNumberSequence from './MathematicsOfQuantity/MathematicsOfQuantityNumberSequence.vue';
import MathematicsOfQuantityAddition from './MathematicsOfQuantity/MathematicsOfQuantityAddition.vue';
import MathematicsOfQuantitySubtraction from './MathematicsOfQuantity/MathematicsOfQuantitySubtraction.vue';
import MathematicsOfQuantityMissingOperation from './MathematicsOfQuantity/MathematicsOfQuantityMissingOperation.vue';
import MathematicsOfQuantityCompareExpressions from './MathematicsOfQuantity/MathematicsOfQuantityCompareExpressions.vue';
import MathematicsOfQuantityCompareToNumber from './MathematicsOfQuantity/MathematicsOfQuantityCompareToNumber.vue';

const props = defineProps({
  mode: {
    type: String,
    required: true,
    // 'count' | 'match' | 'compare' | 'sort' | 'sequence' | 'add' | 'subtract' | 'missing-op'
  },
  min: {
    type: Number,
    default: null,
  },
  max: {
    type: Number,
    default: null,
  },
  showHints: {
    type: Boolean,
    default: true,
  },
});

const extraProps = computed(() => {
  const p = {};
  if (props.min !== null) p.min = props.min;
  if (props.max !== null) p.max = props.max;
  if (['add', 'subtract', 'compare'].includes(props.mode))
    p.showHints = props.showHints;
  return p;
});

const emit = defineEmits(['correct', 'wrong', 'next']);

const Current = computed(() => {
  switch (props.mode) {
    case 'count':
      return MathematicsOfQuantityCountObjects;
    case 'match':
      return MathematicsOfQuantityMatching;
    case 'compare':
      return MathematicsOfQuantityComparing;
    case 'sort':
      return MathematicsOfQuantityMissing;
    case 'sequence':
      return MathematicsOfQuantityNumberSequence;
    case 'add':
      return MathematicsOfQuantityAddition;
    case 'subtract':
      return MathematicsOfQuantitySubtraction;
    case 'missing-op':
      return MathematicsOfQuantityMissingOperation;
    case 'compare-expr':
      return MathematicsOfQuantityCompareExpressions;
    case 'compare-to-number':
      return MathematicsOfQuantityCompareToNumber;
    default:
      return MathematicsOfQuantityCountObjects;
  }
});
</script>

<style scoped>
@keyframes tq-shake {
  0%,
  100% {
    transform: translateX(0);
  }
  20% {
    transform: translateX(-8px);
  }
  40% {
    transform: translateX(8px);
  }
  60% {
    transform: translateX(-5px);
  }
  80% {
    transform: translateX(5px);
  }
}

.tq-shake {
  animation: tq-shake 0.42s ease both;
}

@keyframes tq-pop-in {
  from {
    opacity: 0;
    transform: scale(0.4) rotate(-15deg);
  }
  to {
    opacity: 1;
    transform: scale(1) rotate(0);
  }
}

.tq-pop-in {
  animation: tq-pop-in 0.38s cubic-bezier(0.36, 1.6, 0.4, 1) both;
}

@keyframes tq-train-pop {
  from {
    opacity: 0;
    transform: translateY(20px) scale(0.5);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.tq-train-pop {
  animation: tq-train-pop 0.45s cubic-bezier(0.36, 1.6, 0.4, 1) both;
}

.tq-fade-enter-active,
.tq-fade-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}

.tq-fade-enter-from,
.tq-fade-leave-to {
  opacity: 0;
  transform: scale(0.97);
}

.tq-pop-enter-active,
.tq-pop-leave-active {
  transition:
    opacity 0.2s ease,
    transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.tq-pop-enter-from,
.tq-pop-leave-to {
  opacity: 0;
  transform: scale(0.5);
}
</style>
