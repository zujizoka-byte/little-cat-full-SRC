<template>
  <MasterLayout>
    <template #sidebar>
      <ExamsSidebar />
    </template>
    <div class="max-w-4xl mx-auto px-4 py-10">
      <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-200">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">
          Upload Document
        </h1>
        <p class="text-gray-600 mb-6">
          Upload PDF và audio file để tạo document với word-level alignment
        </p>

        <form @submit.prevent="submitForm" class="space-y-6">
          <!-- Title -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Title <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.title"
              type="text"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Enter document title"
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
              {{ form.errors.title }}
            </p>
          </div>

          <!-- PDF Upload -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              PDF File <span class="text-red-500">*</span>
            </label>
            <input
              ref="pdfInput"
              type="file"
              accept=".pdf"
              required
              @change="handlePdfChange"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.pdf" class="mt-2 text-sm text-gray-600">
              Selected: {{ form.pdf.name }}
            </p>
            <p v-if="form.errors.pdf" class="mt-1 text-sm text-red-600">
              {{ form.errors.pdf }}
            </p>
          </div>

          <!-- Audio Upload -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Audio File <span class="text-red-500">*</span>
            </label>
            <input
              ref="audioInput"
              type="file"
              accept=".mp3,.wav,.m4a,.ogg"
              required
              @change="handleAudioChange"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.audio" class="mt-2 text-sm text-gray-600">
              Selected: {{ form.audio.name }}
            </p>
            <p v-if="form.errors.audio" class="mt-1 text-sm text-red-600">
              {{ form.errors.audio }}
            </p>
          </div>

          <!-- Run Alignment Option -->
          <div class="flex items-center">
            <input
              v-model="form.run_alignment"
              type="checkbox"
              id="run_alignment"
              class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
            />
            <label for="run_alignment" class="ml-2 text-sm text-gray-700">
              Run alignment automatically (requires queue worker)
            </label>
          </div>

          <!-- Submit Button -->
          <div class="flex items-center gap-4">
            <button
              type="submit"
              :disabled="form.processing"
              class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="form.processing">Uploading...</span>
              <span v-else>Upload Document</span>
            </button>
            <Link
              href="/"
              class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-colors"
            >
              Cancel
            </Link>
          </div>
        </form>

        <!-- Error Message -->
        <div
          v-if="Object.keys(form.errors).length > 0"
          class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg"
        >
          <p class="text-red-800 font-semibold mb-2">
            Please fix the following errors:
          </p>
          <ul class="list-disc list-inside text-red-700">
            <li v-for="(error, field) in form.errors" :key="field">
              {{ error }}
            </li>
          </ul>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import ExamsSidebar from '@/Components/Layouts/Sidebars/ExamsSidebar.vue';

const pdfInput = ref(null);
const audioInput = ref(null);

const form = useForm({
  title: '',
  pdf: null,
  audio: null,
  run_alignment: true,
});

const handlePdfChange = event => {
  form.pdf = event.target.files[0];
};

const handleAudioChange = event => {
  form.audio = event.target.files[0];
};

const submitForm = () => {
  if (!form.pdf || !form.audio) {
    return;
  }

  form.post(route('documents.store'), {
    forceFormData: true,
    preserveScroll: true,
  });
};
</script>
