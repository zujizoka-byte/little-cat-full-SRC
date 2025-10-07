<template>
  <div class="quill-editor-wrapper">
    <div ref="editor" class="quill-editor"></div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch, nextTick } from 'vue';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const props = defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  placeholder: {
    type: String,
    default: '',
  },
  height: {
    type: String,
    default: '200px',
  },
  readOnly: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['update:modelValue']);

const editor = ref(null);
let quillInstance = null;

// Quill configuration
const quillOptions = {
  theme: 'snow',
  readOnly: props.readOnly,
  placeholder: props.placeholder,
  modules: {
    toolbar: [
      ['bold', 'italic', 'underline'],
      [{ list: 'ordered' }, { list: 'bullet' }],
      ['clean'],
    ],
  },
  formats: ['bold', 'italic', 'underline', 'list', 'bullet'],
};

onMounted(async () => {
  await nextTick();

  if (editor.value) {
    quillInstance = new Quill(editor.value, quillOptions);

    // Set initial content
    if (props.modelValue) {
      quillInstance.root.innerHTML = props.modelValue;
    }

    // Listen for text changes
    quillInstance.on('text-change', () => {
      const html = quillInstance.root.innerHTML;
      emit('update:modelValue', html);
    });

    // Set height
    if (props.height) {
      editor.value.style.height = props.height;
    }
  }
});

onUnmounted(() => {
  if (quillInstance) {
    quillInstance = null;
  }
});

// Watch for external changes to modelValue
watch(
  () => props.modelValue,
  newValue => {
    if (quillInstance && quillInstance.root.innerHTML !== newValue) {
      quillInstance.root.innerHTML = newValue || '';
    }
  }
);

// Watch for readOnly changes
watch(
  () => props.readOnly,
  newValue => {
    if (quillInstance) {
      quillInstance.enable(!newValue);
    }
  }
);
</script>

<style scoped>
.quill-editor-wrapper {
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  overflow: hidden;
}

.quill-editor {
  min-height: 200px;
}

:deep(.ql-editor) {
  min-height: 200px;
  font-size: 16px;
  line-height: 1.6;
}

:deep(.ql-toolbar) {
  border-bottom: 1px solid #d1d5db;
}

:deep(.ql-container) {
  border: none;
}

:deep(.ql-editor.ql-blank::before) {
  color: #9ca3af;
  font-style: normal;
}
</style>
