<template>
  <div class="mb-8">
    <div class="rich-text-editor">
      <div
        class="text-gray-600 bg-gray-200 px-4 pt-2 pb-2 text-lg flex items-center justify-between gap-2"
      >
        <div class="flex items-center gap-2">
          <svg
            class="w-5 h-5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          <span>Nội dung yêu cầu của câu hỏi</span>
        </div>
        <!-- Toolbar Actions Slot -->
        <div class="flex items-center gap-2">
          <slot name="toolbar-actions"></slot>
        </div>
      </div>

      <!-- Editor Content -->
      <div
        ref="editorRef"
        contenteditable
        @input="handleInput"
        @keydown="handleKeydown"
        :placeholder="placeholder"
        class="editor-content p-4 text-lg min-h-[80px] max-h-[600px] overflow-y-auto outline-none"
      ></div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, nextTick } from 'vue';

const props = defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  placeholder: {
    type: String,
    default: 'Nội dung yêu cầu',
  },
});

const emit = defineEmits(['update:modelValue']);

const editorRef = ref(null);

const handleInput = () => {
  if (editorRef.value) {
    const html = editorRef.value.innerHTML;
    emit('update:modelValue', html);
    autoResize();
  }
};

const autoResize = () => {
  if (!editorRef.value) return;

  nextTick(() => {
    if (editorRef.value) {
      // Temporarily remove max-height to get true scrollHeight
      const originalMaxHeight = editorRef.value.style.maxHeight;
      editorRef.value.style.maxHeight = 'none';

      // Reset height to auto to get the correct scrollHeight
      editorRef.value.style.height = 'auto';

      // Get the actual content height
      const scrollHeight = editorRef.value.scrollHeight;

      // Restore max-height
      editorRef.value.style.maxHeight = originalMaxHeight || '600px';

      // Set height based on content, with min constraint
      const minHeight = 80;
      const newHeight = Math.max(scrollHeight, minHeight);
      editorRef.value.style.height = `${newHeight}px`;

      // If content exceeds max height, enable scrolling
      if (scrollHeight > 600) {
        editorRef.value.style.overflowY = 'auto';
      } else {
        editorRef.value.style.overflowY = 'hidden';
      }
    }
  });
};

const formatText = command => {
  if (!editorRef.value) return;

  editorRef.value.focus();

  if (command === 'bold' || command === 'italic' || command === 'underline') {
    document.execCommand(command, false, null);
  }

  handleInput();
};

const handleKeydown = event => {
  // Handle keyboard shortcuts
  if (event.ctrlKey || event.metaKey) {
    if (event.key === 'b') {
      event.preventDefault();
      formatText('bold');
    } else if (event.key === 'i') {
      event.preventDefault();
      formatText('italic');
    } else if (event.key === 'u') {
      event.preventDefault();
      formatText('underline');
    }
  }

  // Auto resize on enter or any key
  nextTick(() => {
    autoResize();
  });
};

watch(
  () => props.modelValue,
  newValue => {
    if (editorRef.value && editorRef.value.innerHTML !== newValue) {
      editorRef.value.innerHTML = newValue;
      autoResize();
    }
  },
  { immediate: true }
);

onMounted(() => {
  if (editorRef.value) {
    if (props.modelValue) {
      editorRef.value.innerHTML = props.modelValue;
    }
    autoResize();
  }
});

// Expose editorRef for parent components to access
defineExpose({
  editorRef,
});
</script>

<style scoped>
.rich-text-editor {
  @apply bg-white rounded-lg border border-gray-200 overflow-hidden;
}

.editor-content {
  @apply w-full resize-none border-none outline-none;
}

.editor-content:empty::before {
  content: attr(placeholder);
  @apply text-gray-400 pointer-events-none;
}

.editor-content:focus {
  @apply outline-none;
}
</style>
