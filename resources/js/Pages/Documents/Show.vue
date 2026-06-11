<template>
  <MasterLayout>
    <template #sidebar>
      <ExamsSidebar />
    </template>
    <div class="max-w-6xl mx-auto px-4 py-8 space-y-6">
      <div
        class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-2"
      >
        <p class="text-xs uppercase font-semibold text-blue-600 tracking-wide">
          Document
        </p>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
          {{ document.title }}
        </h1>
        <p class="text-sm text-gray-500">
          {{ document.created_at }}
        </p>
      </div>

      <div
        class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4"
      >
        <div
          class="flex flex-col md:flex-row md:items-center md:justify-between gap-4"
        >
          <div>
            <p class="text-sm text-gray-500">Audio</p>
            <p class="font-semibold text-gray-900">Tap a word to jump</p>
          </div>
          <div class="flex items-center gap-3">
            <button
              type="button"
              class="px-4 py-2 rounded-lg text-white font-semibold transition-colors"
              :class="
                isPlaying
                  ? 'bg-red-500 hover:bg-red-600'
                  : 'bg-blue-600 hover:bg-blue-700'
              "
              @click="togglePlay"
            >
              {{ isPlaying ? 'Pause' : 'Play' }}
            </button>
            <button
              type="button"
              class="px-4 py-2 rounded-lg border text-sm font-semibold text-gray-700 hover:bg-gray-50"
              @click="togglePlaybackRate"
            >
              {{ playbackRate === 1 ? 'Slow mode (0.85x)' : 'Normal (1x)' }}
            </button>
          </div>
        </div>

        <div class="space-y-3">
          <div class="flex items-center gap-3 text-sm text-gray-600">
            <span class="font-semibold text-gray-900">{{
              formatTime(currentTime)
            }}</span>
            <input
              type="range"
              min="0"
              :max="duration"
              step="0.01"
              class="flex-1 accent-blue-600"
              :value="currentTime"
              @input="onScrub($event.target.value)"
            />
            <span class="font-semibold text-gray-900">{{
              formatTime(duration)
            }}</span>
          </div>
          <audio
            v-if="document.audio_url"
            ref="audioRef"
            class="w-full"
            preload="metadata"
            :src="document.audio_url"
            controls
          />
          <p v-else class="text-sm text-red-600">No audio available.</p>

          <div class="flex flex-wrap gap-2 text-xs text-gray-500">
            <span
              class="px-2 py-1 rounded-full bg-blue-50 text-blue-700 font-semibold"
            >
              Current word: {{ currentWordLabel }}
            </span>
            <span
              class="px-2 py-1 rounded-full bg-green-50 text-green-700 font-semibold"
            >
              Active sentence: {{ activeSentenceLabel }}
            </span>
          </div>
        </div>
      </div>

      <!-- Karaoke Player -->
      <div
        class="bg-gradient-to-br from-purple-50 to-blue-50 border-2 border-purple-200 rounded-xl shadow-lg p-6 space-y-6"
      >
        <div class="flex items-center justify-between">
          <h2 class="text-2xl font-bold text-gray-900">🎤 Karaoke Player</h2>
          <div class="flex items-center gap-3">
            <button
              type="button"
              class="px-4 py-2 rounded-lg text-white font-semibold transition-colors"
              :class="
                karaokePlaying
                  ? 'bg-red-500 hover:bg-red-600'
                  : 'bg-purple-600 hover:bg-purple-700'
              "
              @click="toggleKaraokePlay"
            >
              {{ karaokePlaying ? '⏸ Pause' : '▶️ Play' }}
            </button>
            <button
              type="button"
              class="px-3 py-2 rounded-lg border text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-50"
              :disabled="currentSentenceIndex <= 0"
              @click="previousSentence"
            >
              ⏮ Previous
            </button>
            <button
              type="button"
              class="px-3 py-2 rounded-lg border text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-50"
              :disabled="currentSentenceIndex >= karaokeSentences.length - 1"
              @click="nextSentence"
            >
              Next ⏭
            </button>
          </div>
        </div>

        <!-- File Uploads -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              📁 Audio File (MP3)
            </label>
            <input
              type="file"
              accept="audio/mp3,audio/mpeg,.mp3"
              @change="handleKaraokeAudioUpload"
              class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100"
            />
            <p v-if="karaokeAudioUrl" class="mt-1 text-xs text-green-600">
              ✅ Audio loaded
            </p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              📄 Timestamp JSON
            </label>
            <input
              type="file"
              accept=".json,application/json"
              @change="handleKaraokeJsonUpload"
              class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
            />
            <p
              v-if="karaokeAlignment.length > 0"
              class="mt-1 text-xs text-green-600"
            >
              ✅ {{ karaokeAlignment.length }} words loaded
            </p>
          </div>
        </div>

        <!-- Audio Player -->
        <div v-if="karaokeAudioUrl" class="space-y-3">
          <div class="flex items-center gap-3 text-sm text-gray-600">
            <span class="font-semibold text-gray-900">{{
              formatTime(karaokeCurrentTime)
            }}</span>
            <input
              type="range"
              min="0"
              :max="karaokeDuration"
              step="0.01"
              class="flex-1 accent-purple-600"
              :value="karaokeCurrentTime"
              @input="onKaraokeScrub($event.target.value)"
            />
            <span class="font-semibold text-gray-900">{{
              formatTime(karaokeDuration)
            }}</span>
          </div>
          <audio
            ref="karaokeAudioRef"
            class="w-full"
            preload="metadata"
            :src="karaokeAudioUrl"
            @timeupdate="handleKaraokeTimeUpdate"
            @loadedmetadata="handleKaraokeLoadedMetadata"
            @ended="handleKaraokeEnded"
          />
        </div>

        <!-- Karaoke Display -->
        <div v-if="karaokeSentences.length > 0" class="space-y-4">
          <div class="text-center text-sm text-gray-600">
            Sentence {{ currentSentenceIndex + 1 }} /
            {{ karaokeSentences.length }}
          </div>

          <!-- Sentences Display -->
          <div
            class="bg-white rounded-xl p-6 shadow-inner border-2 border-purple-200 min-h-[200px] flex items-center justify-center"
          >
            <div class="space-y-6 w-full max-w-4xl">
              <div
                v-for="(sentence, index) in karaokeSentences"
                :key="index"
                :id="`karaoke-sentence-${index}`"
                class="text-center transition-all duration-300"
                :class="{
                  'scale-110': index === currentSentenceIndex,
                  'opacity-40': index < currentSentenceIndex,
                  'opacity-100': index === currentSentenceIndex,
                  'opacity-60': index > currentSentenceIndex,
                }"
              >
                <div
                  class="text-2xl md:text-3xl font-bold leading-relaxed px-4 py-3 rounded-lg transition-all"
                  :class="{
                    'bg-yellow-200 text-gray-900 shadow-lg border-2 border-yellow-400':
                      index === currentSentenceIndex,
                    'text-gray-700': index !== currentSentenceIndex,
                  }"
                >
                  <span
                    v-for="(word, wordIndex) in sentence.words"
                    :key="wordIndex"
                    class="inline-block mx-1 px-2 py-1 rounded transition-all"
                    :class="{
                      'bg-yellow-300 text-gray-900 font-extrabold scale-110 shadow-md':
                        index === currentSentenceIndex &&
                        wordIndex === currentWordInSentence,
                      'text-gray-600':
                        index !== currentSentenceIndex ||
                        wordIndex !== currentWordInSentence,
                    }"
                  >
                    {{ word.word }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div
          v-else
          class="text-center py-12 bg-white rounded-lg border-2 border-dashed border-gray-300"
        >
          <div class="text-6xl mb-4">🎤</div>
          <h3 class="text-lg font-semibold text-gray-900 mb-2">
            Ready to Sing?
          </h3>
          <p class="text-sm text-gray-500">
            Upload MP3 audio and JSON timestamp files to get started
          </p>
        </div>
      </div>

      <!-- PDF Viewer -->
      <div
        class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4"
      >
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-semibold text-gray-900">PDF Viewer</h2>
          <div>
            <input
              type="file"
              accept=".pdf"
              @change="handlePdfUpload"
              class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
            />
          </div>
        </div>

        <!-- PDF Pages List -->
        <div v-if="pdfPages.length > 0" class="space-y-6">
          <div
            v-for="(page, index) in pdfPages"
            :key="index"
            class="bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-4"
          >
            <div class="flex items-center justify-between">
              <h3 class="text-sm font-semibold text-gray-700">
                Page {{ index + 1 }} / {{ pdfPages.length }}
              </h3>
            </div>

            <!-- Page Image with Highlight Overlay -->
            <div
              class="flex justify-center bg-white rounded-lg p-4 border border-gray-200 relative"
            >
              <div v-if="page.image" class="relative inline-block">
                <img
                  :ref="
                    el => {
                      try {
                        if (el) {
                          if (!pdfImages.value) {
                            pdfImages.value = {};
                          }
                          pdfImages.value[`pdfImage-${index}`] = el;
                        }
                      } catch (error) {
                        console.error('Error setting pdfImage ref:', error);
                      }
                    }
                  "
                  :src="page.image"
                  class="max-w-full h-auto shadow-md rounded"
                  :alt="`PDF Page ${index + 1}`"
                  @load="
                    () => {
                      console.log(`✅ Page ${index + 1} image loaded`);
                      setupPageHighlight(index);
                    }
                  "
                  @error="
                    () => console.error(`❌ Page ${index + 1} image error`)
                  "
                />
                <!-- Highlight Overlay Canvas -->
                <canvas
                  :ref="
                    el => {
                      try {
                        if (el) {
                          if (!highlightCanvases.value) {
                            highlightCanvases.value = {};
                          }
                          highlightCanvases.value[`highlightCanvas-${index}`] =
                            el;
                        }
                      } catch (error) {
                        console.error(
                          'Error setting highlightCanvas ref:',
                          error
                        );
                      }
                    }
                  "
                  class="absolute top-0 left-0 pointer-events-none"
                  :style="{
                    width: '100%',
                    height: '100%',
                    imageRendering: 'pixelated',
                  }"
                ></canvas>
              </div>
              <div v-else class="flex items-center justify-center h-64 w-full">
                <div class="text-center">
                  <div
                    class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto mb-2"
                  ></div>
                  <p class="text-xs text-gray-500">
                    Loading page {{ index + 1 }}...
                  </p>
                </div>
              </div>
            </div>

            <!-- Page Text Input -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Text for Page {{ index + 1 }}
              </label>
              <textarea
                v-model="page.text"
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                :placeholder="`Enter text for page ${index + 1}...`"
              ></textarea>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-12">
          <svg
            class="mx-auto h-12 w-12 text-gray-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
            />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">
            No PDF uploaded
          </h3>
          <p class="mt-1 text-sm text-gray-500">
            Upload a PDF file to get started
          </p>
        </div>
      </div>

      <div
        v-if="!words.length"
        class="bg-yellow-50 text-yellow-800 border border-yellow-200 rounded-lg p-4"
      >
        Alignment data is empty. Upload audio and run the alignment job first.
      </div>

      <div v-else class="space-y-4">
        <div
          v-for="sentence in sentences"
          :key="sentence.id"
          class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 space-y-3"
          :class="
            sentence.id === activeSentenceId
              ? 'ring-2 ring-blue-500 ring-offset-1'
              : ''
          "
        >
          <div class="flex items-start justify-between gap-3">
            <div>
              <p class="text-xs uppercase text-gray-500 font-semibold">
                Sentence {{ sentence.id }}
              </p>
              <p class="text-sm text-gray-500">
                {{ formatTime(sentence.start) }} →
                {{ formatTime(sentence.end) }}
              </p>
            </div>
            <button
              type="button"
              class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 transition-colors"
              @click="replaySentence(sentence)"
            >
              <span>Replay sentence</span>
            </button>
          </div>

          <p class="leading-8 flex flex-wrap gap-2">
            <span
              v-for="word in sentence.words"
              :key="word.index"
              :id="`doc-word-${word.index}`"
              class="cursor-pointer px-1.5 py-0.5 rounded-md transition-colors border border-transparent"
              :class="{
                'bg-yellow-200 text-gray-900 border-yellow-300 shadow-inner':
                  currentWordIndex === word.index,
                'bg-blue-50 text-blue-800 border-blue-100':
                  sentence.id === activeSentenceId,
              }"
              @click="jumpToWord(word)"
            >
              {{ word.word }}
            </span>
          </p>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { computed, markRaw, nextTick, onMounted, onUnmounted, ref } from 'vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import ExamsSidebar from '@/Components/Layouts/Sidebars/ExamsSidebar.vue';

// Import PDF.js - use legacy build to avoid private member issues
let pdfjsLib = null;

// Dynamically import PDF.js to avoid SSR issues
const initPDFJS = async () => {
  if (typeof window === 'undefined') return null;
  if (pdfjsLib) return pdfjsLib; // Already initialized

  try {
    // Import PDF.js (version 4.0.379 - more stable)
    pdfjsLib = await import('pdfjs-dist');

    // Set worker path for version 4.0.379
    const pdfjsVersion = pdfjsLib.version || '4.0.379';
    pdfjsLib.GlobalWorkerOptions.workerSrc = `https://cdn.jsdelivr.net/npm/pdfjs-dist@${pdfjsVersion}/build/pdf.worker.min.mjs`;

    return pdfjsLib;
  } catch (error) {
    console.error('Failed to load PDF.js:', error);
    return null;
  }
};

// Initialize PDF.js on mount
initPDFJS();

const props = defineProps({
  document: {
    type: Object,
    required: true,
  },
});

const audioRef = ref(null);
const isPlaying = ref(false);
const playbackRate = ref(1);
const duration = ref(0);
const currentTime = ref(0);
const currentWordIndex = ref(-1);
const activeSentenceId = ref(null);
const sentenceEndTarget = ref(null);

// PDF Viewer state
const pdfUrl = ref(null);
const pdfDoc = ref(null);
const totalPages = ref(0);
const pdfPages = ref([]); // Array of { image: string, text: string, wordPositions: [] }

// Karaoke Player state
const karaokeAudioRef = ref(null);
const karaokeAudioUrl = ref(null);
const karaokeAlignment = ref([]);
const karaokeSentences = ref([]);
const karaokePlaying = ref(false);
const karaokeCurrentTime = ref(0);
const karaokeDuration = ref(0);
const currentSentenceIndex = ref(0);
const currentWordInSentence = ref(-1);
const highlightCanvases = ref({}); // Canvas refs for highlighting
const pdfImages = ref({}); // Image refs

const words = computed(() =>
  (props.document.alignment || []).map((w, idx) => ({
    ...w,
    index: idx,
    sentenceId: null,
  }))
);

const sentences = computed(() => {
  const raw = props.document.text || '';
  const parts = raw.match(/[^.!?]+[.!?]?/g) || [];
  const result = [];
  let cursor = 0;

  parts.forEach((text, idx) => {
    const wordCount = text.trim().split(/\s+/).filter(Boolean).length;
    const slice = words.value.slice(cursor, cursor + wordCount).map(word => ({
      ...word,
      sentenceId: idx + 1,
    }));
    const start = slice.length ? slice[0].start : 0;
    const end = slice.length ? slice[slice.length - 1].end : 0;
    result.push({
      id: idx + 1,
      text: text.trim(),
      start,
      end,
      words: slice,
    });
    cursor += wordCount;
  });

  // If no text segmentation found, fallback to single sentence
  if (!result.length && words.value.length) {
    result.push({
      id: 1,
      text: '',
      start: words.value[0].start ?? 0,
      end: words.value[words.value.length - 1].end ?? 0,
      words: words.value,
    });
  }

  return result;
});

const currentWordLabel = computed(() => {
  const word = words.value.find(w => w.index === currentWordIndex.value);
  return word ? word.word : '—';
});

const activeSentenceLabel = computed(() => {
  const sentence = sentences.value.find(
    item => item.id === activeSentenceId.value
  );
  if (!sentence) return '—';
  return `Sentence ${sentence.id}`;
});

const formatTime = value => {
  if (!value || Number.isNaN(value)) return '0:00';
  const minutes = Math.floor(value / 60);
  const seconds = Math.floor(value % 60)
    .toString()
    .padStart(2, '0');
  return `${minutes}:${seconds}`;
};

const updateActiveWord = time => {
  if (!words.value.length || time < 0) {
    currentWordIndex.value = -1;
    return;
  }

  // Tìm word chứa time hiện tại
  // Sử dụng binary search để tối ưu performance với danh sách lớn
  let foundIndex = -1;
  const tolerance = 0.01; // Tolerance để handle floating point errors

  // Binary search để tìm word có start time <= time
  let left = 0;
  let right = words.value.length - 1;
  let candidateIndex = -1;

  while (left <= right) {
    const mid = Math.floor((left + right) / 2);
    const word = words.value[mid];

    // Kiểm tra nếu time nằm trong khoảng của word này
    if (time >= word.start - tolerance && time <= word.end + tolerance) {
      foundIndex = mid;
      break;
    }

    // Nếu time nhỏ hơn start của word này, tìm ở bên trái
    if (time < word.start) {
      right = mid - 1;
    }
    // Nếu time lớn hơn end của word này, tìm ở bên phải
    else {
      candidateIndex = mid; // Lưu candidate
      left = mid + 1;
    }
  }

  // Nếu không tìm thấy word chứa time, thử tìm word tiếp theo
  if (foundIndex === -1) {
    // Nếu có candidate, kiểm tra word tiếp theo
    if (candidateIndex >= 0 && candidateIndex < words.value.length - 1) {
      const nextWord = words.value[candidateIndex + 1];
      // Nếu time gần với start của word tiếp theo (trong 0.1s), chọn word đó
      if (Math.abs(time - nextWord.start) < 0.1) {
        foundIndex = candidateIndex + 1;
      }
    }

    // Nếu vẫn không tìm thấy, tìm word có start time gần nhất
    if (foundIndex === -1) {
      for (let i = 0; i < words.value.length; i++) {
        const word = words.value[i];
        // Nếu time nằm giữa end của word này và start của word tiếp theo
        if (
          time >= word.end - tolerance &&
          (i === words.value.length - 1 ||
            time <= words.value[i + 1].start + tolerance)
        ) {
          // Chọn word tiếp theo nếu time gần với start của nó hơn
          if (i < words.value.length - 1) {
            const nextWord = words.value[i + 1];
            if (Math.abs(time - nextWord.start) < Math.abs(time - word.end)) {
              foundIndex = i + 1;
            } else {
              foundIndex = i;
            }
          } else {
            foundIndex = i;
          }
          break;
        }
      }
    }
  }

  // Cập nhật currentWordIndex nếu tìm thấy word mới
  if (foundIndex !== -1 && foundIndex !== currentWordIndex.value) {
    currentWordIndex.value = foundIndex;
    const word = words.value[foundIndex];
    activeSentenceId.value = word.sentenceId;
    scrollToWord(foundIndex);
  } else if (foundIndex === -1) {
    // Nếu không tìm thấy word, reset về -1
    if (currentWordIndex.value !== -1) {
      currentWordIndex.value = -1;
    }
  }
};

const scrollToWord = async index => {
  await nextTick();
  const el = document.getElementById(`doc-word-${index}`);
  if (el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
};

const togglePlay = () => {
  if (!audioRef.value) return;
  if (isPlaying.value) {
    audioRef.value.pause();
  } else {
    audioRef.value.play();
  }
};

const togglePlaybackRate = () => {
  if (!audioRef.value) return;
  playbackRate.value = playbackRate.value === 1 ? 0.85 : 1;
  audioRef.value.playbackRate = playbackRate.value;
};

const onScrub = value => {
  if (!audioRef.value) return;
  const time = Number(value);

  // Đảm bảo time trong khoảng hợp lệ
  if (isNaN(time) || time < 0) return;

  audioRef.value.currentTime = time;
  currentTime.value = time;

  // Cập nhật active word ngay khi scrub
  updateActiveWord(time);
};

const jumpToWord = word => {
  if (!audioRef.value || !word) return;

  // Set currentTime chính xác đến start của word
  const targetTime = Math.max(0, word.start);
  const wordEnd = word.end || targetTime + 0.5; // Fallback nếu không có end

  audioRef.value.currentTime = targetTime;
  currentTime.value = targetTime;

  // Cập nhật active word ngay lập tức
  updateActiveWord(targetTime);

  // Set target để pause khi đến cuối word
  sentenceEndTarget.value = wordEnd;

  // Play audio
  audioRef.value.play();
};

const replaySentence = sentence => {
  if (!audioRef.value) return;
  sentenceEndTarget.value = sentence.end;
  const start = Math.max(0, sentence.start ?? 0);
  audioRef.value.currentTime = start;
  currentTime.value = start;
  // Cập nhật active word ngay khi replay
  updateActiveWord(start);
  audioRef.value.play();
};

const handleTimeUpdate = () => {
  if (!audioRef.value) return;

  // Chỉ cập nhật text khi audio đang phát
  if (audioRef.value.paused || !isPlaying.value) {
    return;
  }

  // Lấy currentTime chính xác từ audio element
  const audioTime = audioRef.value.currentTime;

  // Đảm bảo time là số hợp lệ
  if (isNaN(audioTime) || audioTime < 0) {
    return;
  }

  currentTime.value = audioTime;

  // Cập nhật active word với time chính xác
  updateActiveWord(audioTime);

  // Highlight text trên PDF
  highlightPdfText(audioTime);

  // Kiểm tra nếu đã đến cuối word/sentence (khi click word hoặc replay sentence)
  if (sentenceEndTarget.value && audioTime >= sentenceEndTarget.value) {
    audioRef.value.pause();
    isPlaying.value = false;
    sentenceEndTarget.value = null;
  }
};

const handleLoadedMetadata = () => {
  if (!audioRef.value) return;
  duration.value = audioRef.value.duration || 0;
  audioRef.value.playbackRate = playbackRate.value;
};

// PDF Functions
const handlePdfUpload = async event => {
  const file = event.target.files[0];
  if (!file || file.type !== 'application/pdf') {
    alert('Please select a valid PDF file');
    return;
  }

  // Ensure PDF.js is initialized
  if (!pdfjsLib) {
    await initPDFJS();
  }

  if (!pdfjsLib || !pdfjsLib.getDocument) {
    console.error('PDF.js is not available or not properly initialized');
    alert('PDF.js failed to initialize');
    return;
  }

  try {
    console.log('📄 Loading PDF file:', file.name);

    // Create object URL from file
    const fileUrl = URL.createObjectURL(file);
    pdfUrl.value = fileUrl;

    // Load PDF document
    const loadingTask = pdfjsLib.getDocument({
      url: fileUrl,
      verbosity: 0,
    });

    console.log('⏳ Waiting for PDF to load...');
    const doc = await loadingTask.promise;
    console.log('✅ PDF loaded successfully');

    // Use markRaw to prevent Vue from wrapping PDF document in Proxy
    pdfDoc.value = markRaw(doc);

    // Verify document is loaded correctly
    if (!pdfDoc.value || typeof pdfDoc.value.numPages !== 'number') {
      throw new Error('PDF document loaded but invalid');
    }

    totalPages.value = pdfDoc.value.numPages;
    console.log(`✅ PDF has ${totalPages.value} pages, rendering all pages...`);

    // Initialize pages array
    pdfPages.value = Array.from({ length: totalPages.value }, () => ({
      image: null,
      text: '',
      wordPositions: [], // Will store word positions for highlighting
    }));

    // Render all pages
    await renderAllPages();
    console.log('✅ All pages rendered');
  } catch (error) {
    console.error('❌ Error loading PDF:', error);
    alert('Error loading PDF: ' + error.message);
    pdfDoc.value = null;
    pdfUrl.value = null;
    totalPages.value = 0;
    pdfPages.value = [];
  }
};

const renderAllPages = async () => {
  if (!pdfDoc.value) return;

  for (let pageNum = 1; pageNum <= totalPages.value; pageNum++) {
    try {
      const page = await pdfDoc.value.getPage(pageNum);
      const viewport = page.getViewport({ scale: 2.0 });

      // Create canvas
      const canvas = document.createElement('canvas');
      const context = canvas.getContext('2d');
      canvas.height = viewport.height;
      canvas.width = viewport.width;

      // Render PDF page to canvas
      const renderContext = {
        canvasContext: context,
        viewport: viewport,
      };

      const renderTask = page.render(renderContext);
      await renderTask.promise;

      // Convert canvas to image
      const imageDataUrl = canvas.toDataURL('image/png');

      // Update page in array
      pdfPages.value[pageNum - 1].image = imageDataUrl;

      console.log(`✅ Page ${pageNum} rendered`);
    } catch (error) {
      console.error(`❌ Error rendering page ${pageNum}:`, error);
    }
  }
};

onMounted(() => {
  const audio = audioRef.value;
  if (!audio) return;

  audio.addEventListener('timeupdate', handleTimeUpdate);
  audio.addEventListener('loadedmetadata', handleLoadedMetadata);
  audio.addEventListener('play', () => (isPlaying.value = true));
  audio.addEventListener('pause', () => (isPlaying.value = false));
  audio.addEventListener('ended', () => {
    isPlaying.value = false;
    currentWordIndex.value = -1;
    activeSentenceId.value = null;
  });

  // Initialize PDF.js on mount (but don't auto-load any PDF)
  const initPDFJSOnMount = async () => {
    if (!pdfjsLib) {
      console.log('⏳ Initializing PDF.js...');
      await initPDFJS();
    }

    if (!pdfjsLib) {
      console.error('❌ PDF.js failed to initialize');
    } else {
      console.log('✅ PDF.js ready');
    }
  };

  initPDFJSOnMount();
});

// PDF Highlight Functions
const setupPageHighlight = pageIndex => {
  const img = pdfImages.value[`pdfImage-${pageIndex}`];
  const canvas = highlightCanvases.value[`highlightCanvas-${pageIndex}`];

  if (!img || !canvas) return;

  // Wait for image to load
  if (!img.complete) {
    img.onload = () => setupPageHighlight(pageIndex);
    return;
  }

  // Set canvas size to match image
  canvas.width = img.offsetWidth;
  canvas.height = img.offsetHeight;

  console.log(`✅ Highlight canvas setup for page ${pageIndex + 1}`);
};

const highlightPdfText = audioTime => {
  if (!words.value.length || !pdfPages.value.length) return;

  // Find current word from alignment
  const currentWord = words.value.find(
    w => audioTime >= w.start && audioTime <= w.end
  );

  if (!currentWord) {
    // Clear all highlights if no word is active
    clearAllHighlights();
    return;
  }

  // Find which page contains this word
  // This is a simplified approach - you may need to map words to pages more accurately
  const wordText = currentWord.word.toLowerCase().trim();

  // Search through all pages to find the word
  pdfPages.value.forEach((page, pageIndex) => {
    if (!page.text) return;

    const pageText = page.text.toLowerCase();
    const wordIndex = pageText.indexOf(wordText);

    if (wordIndex !== -1) {
      highlightWordOnPage(pageIndex, wordIndex, wordText.length);
    } else {
      clearPageHighlight(pageIndex);
    }
  });
};

const highlightWordOnPage = (pageIndex, textIndex, wordLength) => {
  if (!highlightCanvases.value || !pdfImages.value) return;

  const canvas = highlightCanvases.value[`highlightCanvas-${pageIndex}`];
  const img = pdfImages.value[`pdfImage-${pageIndex}`];

  if (!canvas || !img || !img.complete) return;

  const ctx = canvas.getContext('2d');

  // Clear canvas
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  // Calculate approximate position (simplified - you may need OCR for exact positions)
  // This is a basic implementation - for accurate highlighting, you'd need:
  // 1. OCR to get exact text positions, or
  // 2. Pre-calculated word positions from PDF.js text layer

  // For now, we'll highlight a region based on text position estimate
  const page = pdfPages.value[pageIndex];
  if (!page.text) return;

  // Estimate position (this is simplified - real implementation needs text position data)
  const textRatio = textIndex / page.text.length;
  const wordRatio = wordLength / page.text.length;

  const x = canvas.width * 0.1; // Left margin
  const y = canvas.height * (0.2 + textRatio * 0.6); // Estimated Y position
  const width = canvas.width * 0.8 * wordRatio; // Estimated width
  const height = canvas.height * 0.05; // Estimated height

  // Draw highlight
  ctx.fillStyle = 'rgba(255, 255, 0, 0.4)'; // Yellow highlight
  ctx.fillRect(x, y, width, height);

  // Draw border
  ctx.strokeStyle = 'rgba(255, 200, 0, 0.8)';
  ctx.lineWidth = 2;
  ctx.strokeRect(x, y, width, height);
};

const clearPageHighlight = pageIndex => {
  const canvas = highlightCanvases.value[`highlightCanvas-${pageIndex}`];
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  ctx.clearRect(0, 0, canvas.width, canvas.height);
};

const clearAllHighlights = () => {
  pdfPages.value.forEach((_, index) => {
    clearPageHighlight(index);
  });
};

onUnmounted(() => {
  const audio = audioRef.value;
  if (!audio) return;
  audio.removeEventListener('timeupdate', handleTimeUpdate);
  audio.removeEventListener('loadedmetadata', handleLoadedMetadata);
});

// Karaoke Player Functions
const handleKaraokeAudioUpload = event => {
  const file = event.target.files[0];
  if (!file) return;

  if (!file.type.includes('audio')) {
    alert('Please select a valid audio file');
    return;
  }

  const url = URL.createObjectURL(file);
  karaokeAudioUrl.value = url;
  console.log('✅ Karaoke audio loaded:', file.name);
};

const handleKaraokeJsonUpload = async event => {
  const file = event.target.files[0];
  if (!file) return;

  try {
    const text = await file.text();
    const data = JSON.parse(text);

    if (!Array.isArray(data)) {
      alert('Invalid JSON format. Expected an array of words.');
      return;
    }

    karaokeAlignment.value = data;
    buildKaraokeSentences();
    console.log('✅ Karaoke alignment loaded:', data.length, 'words');
  } catch (error) {
    console.error('Error loading JSON:', error);
    alert('Error loading JSON file: ' + error.message);
  }
};

const buildKaraokeSentences = () => {
  if (!karaokeAlignment.value.length) return;

  // Group words into sentences based on punctuation
  const sentences = [];
  let currentSentence = { words: [], start: null, end: null };

  karaokeAlignment.value.forEach((word, index) => {
    const isLastWord = index === karaokeAlignment.value.length - 1;
    const hasPunctuation = /[.!?]$/.test(word.word);
    const isNewSentence = hasPunctuation || isLastWord;

    currentSentence.words.push({
      ...word,
      wordIndex: currentSentence.words.length,
    });

    if (currentSentence.start === null) {
      currentSentence.start = word.start;
    }
    currentSentence.end = word.end;

    if (isNewSentence) {
      sentences.push({
        ...currentSentence,
        id: sentences.length + 1,
      });
      currentSentence = { words: [], start: null, end: null };
    }
  });

  // If there's a remaining sentence without punctuation
  if (currentSentence.words.length > 0) {
    sentences.push({
      ...currentSentence,
      id: sentences.length + 1,
    });
  }

  karaokeSentences.value = sentences;
  currentSentenceIndex.value = 0;
  console.log('✅ Built', sentences.length, 'sentences for karaoke');
};

const toggleKaraokePlay = () => {
  if (!karaokeAudioRef.value) return;

  if (karaokePlaying.value) {
    karaokeAudioRef.value.pause();
  } else {
    karaokeAudioRef.value.play();
  }
};

const previousSentence = () => {
  if (currentSentenceIndex.value > 0) {
    currentSentenceIndex.value--;
    playSentence(currentSentenceIndex.value);
  }
};

const nextSentence = () => {
  if (currentSentenceIndex.value < karaokeSentences.value.length - 1) {
    currentSentenceIndex.value++;
    playSentence(currentSentenceIndex.value);
  }
};

const playSentence = index => {
  if (!karaokeAudioRef.value || !karaokeSentences.value[index]) return;

  const sentence = karaokeSentences.value[index];
  karaokeAudioRef.value.currentTime = sentence.start;
  karaokeCurrentTime.value = sentence.start;
  currentWordInSentence.value = -1;

  if (!karaokePlaying.value) {
    karaokeAudioRef.value.play();
  }

  scrollToKaraokeSentence(index);
};

const scrollToKaraokeSentence = async index => {
  await nextTick();
  const el = document.getElementById(`karaoke-sentence-${index}`);
  if (el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
};

const handleKaraokeTimeUpdate = () => {
  if (!karaokeAudioRef.value) return;

  if (karaokeAudioRef.value.paused || !karaokePlaying.value) {
    return;
  }

  const audioTime = karaokeAudioRef.value.currentTime;
  karaokeCurrentTime.value = audioTime;

  // Find current sentence
  const sentenceIndex = karaokeSentences.value.findIndex(
    s => audioTime >= s.start && audioTime <= s.end
  );

  if (sentenceIndex !== -1 && sentenceIndex !== currentSentenceIndex.value) {
    currentSentenceIndex.value = sentenceIndex;
    scrollToKaraokeSentence(sentenceIndex);
  }

  // Find current word in current sentence
  if (sentenceIndex !== -1) {
    const sentence = karaokeSentences.value[sentenceIndex];
    const wordIndex = sentence.words.findIndex(
      w => audioTime >= w.start && audioTime <= w.end
    );

    if (wordIndex !== -1 && wordIndex !== currentWordInSentence.value) {
      currentWordInSentence.value = wordIndex;
    } else if (wordIndex === -1) {
      currentWordInSentence.value = -1;
    }
  } else {
    currentWordInSentence.value = -1;
  }
};

const handleKaraokeLoadedMetadata = () => {
  if (!karaokeAudioRef.value) return;
  karaokeDuration.value = karaokeAudioRef.value.duration || 0;
};

const handleKaraokeEnded = () => {
  karaokePlaying.value = false;
  currentSentenceIndex.value = 0;
  currentWordInSentence.value = -1;
};

const onKaraokeScrub = value => {
  if (!karaokeAudioRef.value) return;
  const time = Number(value);
  if (isNaN(time) || time < 0) return;

  karaokeAudioRef.value.currentTime = time;
  karaokeCurrentTime.value = time;
  handleKaraokeTimeUpdate();
};
</script>
