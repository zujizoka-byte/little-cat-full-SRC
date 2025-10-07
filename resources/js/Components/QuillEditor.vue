<template>
  <div class="quill-editor-wrapper">
    <div ref="editor" class="quill-editor"></div>
    <!-- Loading overlay -->
    <div v-if="isUploading" class="upload-overlay">
      <div class="upload-spinner">
        <svg
          class="animate-spin w-6 h-6 text-blue-600"
          fill="none"
          viewBox="0 0 24 24"
        >
          <circle
            class="opacity-25"
            cx="12"
            cy="12"
            r="10"
            stroke="currentColor"
            stroke-width="4"
          ></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
        <span class="ml-2 text-sm text-gray-600">Đang upload ảnh...</span>
      </div>
    </div>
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
const isUploading = ref(false);

// Quill configuration
const quillOptions = {
  theme: 'snow',
  readOnly: props.readOnly,
  placeholder: props.placeholder,
  modules: {
    toolbar: [['bold', 'italic', 'underline'], ['image']],
  },
  formats: ['bold', 'italic', 'underline', 'image'],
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

    // Custom image handler
    const toolbar = quillInstance.getModule('toolbar');
    toolbar.addHandler('image', selectLocalImage);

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

// Function to select local image
const selectLocalImage = () => {
  const input = document.createElement('input');
  input.setAttribute('type', 'file');
  input.setAttribute('accept', 'image/*');
  input.click();

  input.onchange = () => {
    const file = input.files[0];
    if (file) {
      // Validate file size (5MB max)
      const maxSize = 5 * 1024 * 1024; // 5MB
      if (file.size > maxSize) {
        alert('Kích thước file quá lớn. Vui lòng chọn file nhỏ hơn 5MB.');
        return;
      }

      // Validate file type
      const allowedTypes = [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/svg+xml',
      ];
      if (!allowedTypes.includes(file.type)) {
        alert(
          'Định dạng file không được hỗ trợ. Vui lòng chọn file JPG, PNG, GIF, WebP hoặc SVG.'
        );
        return;
      }

      uploadImage(file);
    }
  };
};

// Function to upload image
const uploadImage = async file => {
  if (isUploading.value) return;

  isUploading.value = true;

  try {
    const formData = new FormData();
    formData.append('image', file);

    const response = await fetch('/admin/media/upload-image', {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN':
          document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content') || '',
      },
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const result = await response.json();

    if (result.success && result.url) {
      // Insert image wrapped in div with class
      const range = quillInstance.getSelection();

      // Method 1: Try using dangerouslyPasteHTML with a simple approach
      const imageHtml = `<div class="from-editor-upload"><img src="${result.url}" alt="Uploaded image" /></div>`;
      console.log('Inserting HTML:', imageHtml);

      // Insert using dangerouslyPasteHTML
      quillInstance.clipboard.dangerouslyPasteHTML(range.index, imageHtml);

      // Move cursor after the inserted content
      quillInstance.setSelection(range.index + 1);

      // Debug: Check the HTML content after insertion
      setTimeout(() => {
        console.log(
          'Editor HTML after insertion:',
          quillInstance.root.innerHTML
        );

        // Check if our div was preserved
        const uploadDivs = quillInstance.root.querySelectorAll(
          '.from-editor-upload'
        );
        console.log('Found upload divs:', uploadDivs.length);
        uploadDivs.forEach((div, index) => {
          console.log(`Upload div ${index}:`, div.outerHTML);
        });
      }, 100);
    } else {
      throw new Error(result.message || 'Upload failed');
    }
  } catch (error) {
    console.error('Upload error:', error);
  } finally {
    isUploading.value = false;
  }
};
</script>

<style scoped>
.quill-editor-wrapper {
  position: relative;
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

:deep(.ql-editor img) {
  max-width: 60px;
  max-height: 60px;
  width: auto;
  height: auto;
  object-fit: contain;
  border-radius: 4px;
  margin: 2px;
  vertical-align: middle;
}

:deep(.from-editor-upload) {
  display: inline-block;
  margin: 4px;
  padding: 2px;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  background-color: #f9fafb;
}

:deep(.from-editor-upload img) {
  max-width: 60px;
  max-height: 60px;
  width: auto;
  height: auto;
  object-fit: contain;
  border-radius: 4px;
  margin: 0;
  display: block;
}

.upload-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(255, 255, 255, 0.8);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10;
}

.upload-spinner {
  display: flex;
  align-items: center;
  background: white;
  padding: 12px 16px;
  border-radius: 8px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}
</style>
