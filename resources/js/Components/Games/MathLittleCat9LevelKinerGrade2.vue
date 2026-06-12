<template>
  <div
    class="relative flex w-full flex-col items-center font-sans"
    :class="
      gameState === 'LEVEL_SELECT'
        ? 'min-h-screen justify-start overflow-visible py-1 sm:py-2'
        : gameState === 'PLAYING'
          ? 'min-h-screen justify-start overflow-hidden pt-3 sm:pt-4'
          : 'min-h-screen justify-center overflow-hidden'
    "
    :style="bgStyle"
  >
    <div
      class="pointer-events-none absolute inset-0 overflow-hidden opacity-30"
    >
      <div
        class="absolute left-10 top-10 animate-bounce text-6xl"
        style="animation-duration: 3s"
      >
        ☁️
      </div>
      <div
        class="absolute right-20 top-20 animate-bounce text-5xl"
        style="animation-duration: 4s"
      >
        ✨
      </div>
      <div class="absolute bottom-20 left-20 animate-pulse text-4xl">🌈</div>
      <div
        class="absolute bottom-10 right-10 animate-bounce text-6xl"
        style="animation-duration: 5s"
      >
        🎈
      </div>
      <div class="absolute left-1/4 top-1/2 animate-pulse text-5xl">⭐️</div>
      <div
        class="absolute right-1/4 top-1/3 animate-bounce text-4xl"
        style="animation-duration: 3.5s"
      >
        🎨
      </div>
      <div
        class="absolute inset-0"
        style="
          background-image: radial-gradient(
            circle,
            rgba(255, 255, 255, 0.4) 2px,
            transparent 2px
          );
          background-size: 40px 40px;
        "
      />
    </div>

    <DubbingCameraRecorder
      v-if="gameState !== 'LOBBY' && gameState !== 'LEVEL_SELECT'"
      file-name-prefix="math-record"
      mode="canvas"
      layout="math"
      :draw-callback="drawMathCustom"
    />

    <Transition name="tm-fade" mode="out-in">
      <!-- LOBBY -->
      <div
        v-if="gameState === 'LOBBY'"
        key="lobby"
        class="z-10 flex max-w-6xl flex-col items-center px-4 text-center sm:px-6"
      >
        <div
          class="relative mb-12 flex h-48 w-80 items-center justify-center rounded-[50px] border-8 border-yellow-300 bg-white shadow-[0_20px_0_rgba(0,0,0,0.05)] tm-bob"
        >
          <div
            class="absolute -left-10 -top-10 flex h-24 w-24 -rotate-[15deg] items-center justify-center rounded-full border-4 border-white bg-pink-400 text-4xl font-bold text-white shadow-lg"
          >
            +
          </div>
          <div
            class="absolute -bottom-8 -right-8 flex rotate-12 items-center justify-center rounded-3xl border-4 border-white bg-yellow-400 p-1 shadow-xl"
          >
            <img
              :src="lobbyUserAvatar"
              alt="User avatar"
              class="h-20 w-20 rounded-2xl object-cover"
              loading="lazy"
              decoding="async"
              @error="onLobbyAvatarError"
            />
          </div>
          <SparklesIcon class="h-20 w-20 text-blue-400" />
        </div>
        <h1
          class="mb-4 text-5xl font-black tracking-tight text-blue-600 drop-shadow-[0_8px_0_rgba(0,0,0,0.1)] sm:mb-6 sm:text-7xl"
        >
          Math
          <span class="text-pink-500 underline decoration-yellow-400"
            >Kids!</span
          >
        </h1>
        <!-- AGE_BANDS lobby — tạm tắt cho đến khi chia level theo nhóm tuổi/lớp
        <div
          class="grid w-full max-w-lg grid-cols-2 gap-3 sm:max-w-xl sm:gap-4"
        >
          <button
            v-for="band in AGE_BANDS"
            :key="band.id"
            type="button"
            class="tm-age-band-btn flex min-h-[5.75rem] min-w-0 flex-col items-center justify-center gap-2 rounded-[28px] bg-gradient-to-b px-4 py-5 text-lg font-black leading-snug text-white ring-4 ring-white/50 transition-all hover:scale-[1.03] active:translate-y-0.5 active:scale-[0.98] active:shadow-none sm:min-h-[6.5rem] sm:gap-2.5 sm:rounded-[32px] sm:px-5 sm:py-6 sm:text-xl"
            :class="[
              band.gradientFrom,
              band.gradientTo,
              band.id === 'grade-3' ? 'col-span-2' : '',
            ]"
            :style="{ '--tm-age-shadow': `rgb(${band.shadowRgb})` }"
            @click="onAgeBandClick(band.id)"
          >
            <span
              class="text-2xl sm:text-3xl"
              aria-hidden="true"
              >{{ band.icon }}</span
            >
            <span class="px-1">{{ band.buttonLabel }}</span>
          </button>
        </div>
        -->
        <button
          type="button"
          class="flex w-full max-w-[23rem] items-center justify-center gap-4 rounded-[40px] bg-gradient-to-b from-yellow-300 to-yellow-500 px-12 py-7 text-2xl font-black text-white shadow-[0_12px_0_rgb(202,138,4)] ring-8 ring-white/50 transition-all hover:scale-110 active:translate-y-2 active:scale-95 active:shadow-none sm:text-3xl"
          @click="onStartClick"
        >
          START!
        </button>
        <button
          type="button"
          :disabled="hallOfFameLoading"
          class="mt-6 flex w-full max-w-[23rem] items-center justify-center gap-3 rounded-[40px] bg-gradient-to-b from-cyan-300 to-cyan-500 px-12 py-5 text-xl font-black text-white shadow-[0_12px_0_rgb(8,145,178)] ring-8 ring-white/50 transition-all hover:scale-110 active:translate-y-2 active:scale-95 active:shadow-none sm:text-2xl"
          @click="openHallOfFameModal"
        >
          {{ hallOfFameLoading ? 'Đang tải...' : 'Bảng xếp hạng Top 10' }}
        </button>
      </div>

      <!-- LEVEL_SELECT -->
      <div
        v-else-if="gameState === 'LEVEL_SELECT'"
        key="levels"
        class="z-10 flex w-full max-w-[22rem] flex-col items-stretch overflow-x-hidden px-3 pb-6 pt-2.5 sm:max-w-2xl sm:px-5 sm:pb-8 sm:pt-3 md:max-w-3xl md:px-6 lg:max-w-[56rem]"
      >
        <header class="mb-3 shrink-0 px-1 text-center sm:mb-4 md:mb-5">
          <h2
            class="px-1 text-[clamp(1.1rem,3.5vw,1.65rem)] font-bold uppercase leading-snug tracking-tight text-slate-800 sm:text-[1.85rem] md:text-[1.95rem]"
          >
            {{ levelSelectHeaderTitle }}
          </h2>
        </header>

        <div class="mb-2 flex flex-wrap justify-center gap-2 px-2 sm:gap-3">
          <button
            v-for="group in levelGroups"
            :key="group.title"
            type="button"
            class="rounded-full px-4 py-2 text-sm font-bold shadow-sm transition-all sm:px-6 sm:py-2.5 sm:text-base"
            :class="
              activeTab === group.title
                ? 'bg-sky-500 text-white shadow-md'
                : 'bg-white/80 text-slate-600 hover:bg-white'
            "
            @click="activeTab = group.title"
          >
            {{ group.title }}
          </button>

          <!-- Settings icon + panel (click-outside closes) -->
          <div ref="settingsRef" class="relative">
            <button
              type="button"
              class="inline-flex h-9 w-9 items-center justify-center rounded-full shadow-sm transition-all sm:h-10 sm:w-10"
              :class="
                showSettingsPanel
                  ? 'bg-sky-500 text-white shadow-md'
                  : 'bg-white/80 text-slate-500 hover:bg-white'
              "
              :aria-label="'Cài đặt'"
              @click.stop="showSettingsPanel = !showSettingsPanel"
            >
              <svg
                class="h-4 w-4 sm:h-5 sm:w-5"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                />
              </svg>
            </button>
          </div>
        </div>

        <!-- Settings panel -->
        <Transition name="tq-fade">
          <div
            v-if="showSettingsPanel"
            class="mb-3 mx-2 rounded-2xl border border-slate-200/80 bg-white/95 px-4 py-3 shadow-sm backdrop-blur-sm sm:mx-4 sm:px-5 sm:py-4"
            @click.stop
          >
            <p
              class="mb-2.5 text-xs font-bold uppercase tracking-wide text-slate-400"
            >
              Cài đặt chung
            </p>
            <label
              class="flex cursor-pointer items-center justify-between gap-3"
            >
              <span class="text-sm font-semibold text-slate-700"
                >Hiển thị gợi ý hình ngay khi vào bài</span
              >
              <!-- Switch -->
              <button
                type="button"
                role="switch"
                :aria-checked="hintGlobal"
                class="relative inline-flex h-6 w-11 shrink-0 rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2"
                :class="hintGlobal ? 'bg-sky-500' : 'bg-slate-300'"
                @click="toggleHintGlobal"
              >
                <span
                  class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200"
                  :class="hintGlobal ? 'translate-x-5' : 'translate-x-0'"
                />
              </button>
            </label>
          </div>
        </Transition>

        <div class="flex w-full flex-col gap-6 px-1 pb-2 sm:px-2 md:gap-8">
          <template v-for="group in levelGroups" :key="group.title">
            <div v-if="activeTab === group.title" class="flex flex-col gap-5">
              <div
                v-for="section in group.sections || [
                  { title: '', keys: group.keys },
                ]"
                :key="`${group.title}-${section.title || 'all'}`"
                class="flex flex-col"
              >
                <h3
                  v-if="section.title"
                  class="mb-2 px-2 text-left text-sm font-black uppercase tracking-wide text-slate-600 sm:text-base"
                >
                  {{ section.title }}
                </h3>
                <div
                  class="grid w-full grid-cols-2 content-start gap-3 p-1 sm:grid-cols-3 sm:gap-3.5 sm:p-1.5 md:gap-4"
                >
                  <div
                    v-for="lvl in section.keys"
                    :key="lvl"
                    class="tm-level-card group/card relative flex min-h-[8.25rem] flex-col overflow-visible rounded-xl border border-slate-200/90 bg-white px-3 pb-3 pt-3.5 text-center shadow-sm transition-all hover:border-slate-300 hover:shadow-sm active:translate-y-px sm:min-h-[8.5rem] md:rounded-xl md:px-3.5 md:pb-3.5 md:pt-4"
                  >
                    <div
                      class="pointer-events-auto absolute left-2 right-2 top-2 z-20 flex items-start justify-between gap-2"
                    >
                      <label
                        class="flex cursor-pointer items-center gap-1 rounded-md bg-white/95 px-1 py-0.5 shadow-sm ring-1 ring-slate-200/90"
                        @click.stop
                      >
                        <input
                          type="checkbox"
                          class="h-4 w-4 shrink-0 rounded border-slate-300 text-emerald-600 focus:ring-2 focus:ring-emerald-500 focus:ring-offset-0"
                          :checked="!!levelCompletedMap[lvl]"
                          @change="onLevelCompletedCheckboxChange(lvl, $event)"
                        />
                        <span
                          v-if="levelCompletedMap[lvl]"
                          class="rounded-full bg-emerald-100 px-1.5 py-0.5 text-[0.625rem] font-bold uppercase tracking-wide text-emerald-700"
                        >
                          done
                        </span>
                        <span class="sr-only"
                          >Mark level {{ lvl }} as completed</span
                        >
                      </label>
                      <div
                        v-if="
                          LEVEL_CONFIG[lvl]?.isReadingComprehension ||
                          (!LEVEL_CONFIG[lvl]?.isTachGop &&
                            !LEVEL_CONFIG[lvl]?.isQuantity)
                        "
                        class="relative shrink-0"
                      >
                        <button
                          type="button"
                          class="rounded-full p-0.5 text-slate-500 outline-none ring-offset-1 transition-colors hover:bg-slate-100 hover:text-blue-600 focus-visible:ring-2 focus-visible:ring-blue-400"
                          :aria-controls="'level-guide-' + lvl"
                          :aria-expanded="openLevelGuide === lvl"
                          @click.stop="toggleLevelGuide(lvl, $event)"
                        >
                          <QuestionMarkCircleIcon
                            class="h-5 w-5"
                            aria-hidden="true"
                          />
                        </button>
                        <div
                          v-if="openLevelGuide === lvl"
                          :id="'level-guide-' + lvl"
                          role="tooltip"
                          class="absolute right-0 top-full z-[40] mt-1.5 w-[min(18.5rem,calc(100vw-3rem))] whitespace-pre-line rounded-lg bg-slate-900 px-3 py-2 text-left text-sm font-medium leading-relaxed text-white shadow-lg ring-1 ring-white/10 sm:text-[0.95rem]"
                        >
                          {{ getLevelGuideText(lvl) }}
                        </div>
                      </div>
                    </div>
                    <button
                      type="button"
                      class="flex min-h-0 flex-1 flex-col items-center rounded-lg pt-7 text-center outline-none transition-colors focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2 active:translate-y-px"
                      :class="
                        LEVEL_CONFIG[lvl]?.comingSoon
                          ? 'cursor-not-allowed opacity-80'
                          : 'hover:bg-slate-50/70'
                      "
                      :disabled="LEVEL_CONFIG[lvl]?.comingSoon"
                      :aria-label="levelPickAriaLabel(lvl)"
                      @click="onLevelPickClick(lvl)"
                    >
                      <div
                        class="relative mx-auto mb-2 flex min-h-[3.75rem] w-full max-w-[11.5rem] items-end justify-center overflow-hidden rounded-lg sm:mb-2.5 sm:min-h-[4.35rem] md:max-w-[12rem]"
                      >
                        <span
                          v-if="LEVEL_CONFIG[lvl]?.isReadingComprehension"
                          class="flex h-[3.75rem] items-center justify-center text-5xl sm:h-[4.35rem] sm:text-6xl"
                          aria-hidden="true"
                          >{{ LEVEL_CONFIG[lvl]?.icon || '📖' }}</span
                        >
                        <span
                          v-else-if="
                            LEVEL_CONFIG[lvl]?.isMultiplication ||
                            LEVEL_CONFIG[lvl]?.isDivision
                          "
                          class="flex h-[3.75rem] flex-col items-center justify-center gap-0.5 sm:h-[4.35rem]"
                          aria-hidden="true"
                        >
                          <span class="text-2xl sm:text-3xl">{{
                            LEVEL_CONFIG[lvl]?.icon ||
                            (LEVEL_CONFIG[lvl]?.isDivision ? '➗' : '✖️')
                          }}</span>
                          <span
                            class="text-4xl font-black leading-none sm:text-5xl"
                            :class="
                              LEVEL_CONFIG[lvl]?.isDivision
                                ? 'text-teal-600'
                                : 'text-violet-600'
                            "
                            >{{ LEVEL_CONFIG[lvl]?.table }}</span
                          >
                        </span>
                        <img
                          v-else
                          :src="catGameImg"
                          alt=""
                          role="presentation"
                          decoding="async"
                          class="pointer-events-none max-h-[5.35rem] w-auto max-w-[min(96%,11.5rem)] select-none object-contain transition-transform duration-200 group-hover/card:scale-[1.03] md:max-h-[5.85rem] md:max-w-[min(96%,12rem)]"
                          :class="levelPickCatImageClasses(lvl)"
                        />
                      </div>
                      <h3
                        class="mt-0.5 text-[0.9375rem] font-bold leading-tight tracking-tight text-slate-800 sm:text-base md:text-[1.05rem]"
                        :class="
                          LEVEL_CONFIG[lvl]?.isReadingComprehension
                            ? 'normal-case'
                            : 'uppercase'
                        "
                      >
                        {{ LEVEL_CONFIG[lvl]?.name || 'Level ' + lvl }}
                      </h3>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </template>
        </div>
      </div>

      <!-- PLAYING -->
      <div
        v-else-if="gameState === 'PLAYING'"
        key="playing"
        class="z-10 flex w-full max-w-5xl flex-col items-center px-4"
      >
        <SidebarOfGame
          class="mb-3 sm:mb-4"
          :score="sessionScore * 10"
          :question-count="questionCount"
          :questions-per-session="questionsPerSession"
          :level="level"
          :level-config="LEVEL_CONFIG[level]"
          :is-teaching-sequence="isTeachingSequence"
          :show-hints-toggle-ui="showHintsToggleUi"
          :show-hints="showHints"
          @toggle-hints="toggleHints"
          @open-history="openLevelHistoryModal"
          @go-back="goToLevelMainScreen"
        />

        <div
          v-if="LEVEL_CONFIG[level]?.isReadingComprehension && readingLoading"
          class="flex flex-col items-center gap-4 py-16 text-blue-800"
          role="status"
        >
          <ArrowPathIcon
            class="h-14 w-14 animate-spin text-blue-600"
            aria-hidden="true"
          />
          <p class="text-lg font-bold">Đang tải câu hỏi...</p>
        </div>

        <div
          v-else-if="
            LEVEL_CONFIG[level]?.isReadingComprehension && readingLoadError
          "
          class="flex max-w-md flex-col items-center gap-4 rounded-3xl border-4 border-white bg-white/80 p-8 text-center shadow-xl"
        >
          <p class="text-lg font-bold text-rose-600">{{ readingLoadError }}</p>
          <button
            type="button"
            class="rounded-full bg-blue-500 px-6 py-3 font-black text-white shadow-lg"
            @click="goToLevelMainScreen"
          >
            Quay lại
          </button>
        </div>

        <MathReadingComprehension
          v-else-if="
            LEVEL_CONFIG[level]?.isReadingComprehension &&
            readingQuestions.length
          "
          :questions="readingQuestions"
          :game-slug="gameSlug"
          :show-hints="showHints"
          @correct="handleReadingCorrect"
          @wrong="handleReadingWrong"
          @next="handleReadingNext"
        />

        <MathematicsOfQuantity
          v-else-if="LEVEL_CONFIG[level]?.isQuantity && problem"
          :mode="LEVEL_CONFIG[level]?.mode"
          :min="LEVEL_CONFIG[level]?.min ?? null"
          :max="LEVEL_CONFIG[level]?.max ?? null"
          :show-hints="showHints"
          @correct="handleQuantityCorrect"
          @wrong="handleQuantityWrong"
          @next="handleQuantityNext"
        />

        <AdditionAndSubtraction
          v-else-if="LEVEL_CONFIG[level]?.isTachGop && problem"
          :show-hints="showHints"
          :mode="LEVEL_CONFIG[level]?.mode"
          :difficulty="LEVEL_CONFIG[level]?.difficulty"
          @correct="handleTachGopCorrect"
          @wrong="handleTachGopWrong"
          @next="handleTachGopNext"
        />

        <template
          v-else-if="problem && !LEVEL_CONFIG[level]?.isReadingComprehension"
        >
          <div
            class="relative flex w-full flex-col items-center overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-3 py-6 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12 max-md:landscape:py-5"
          >
            <div
              v-if="
                showHints &&
                !LEVEL_CONFIG[level]?.regroupPractice &&
                !LEVEL_CONFIG[level]?.isMultiplication &&
                !LEVEL_CONFIG[level]?.isDivision
              "
              class="mb-6 w-full max-w-full scale-95 overflow-hidden px-1 opacity-80 sm:mb-10 sm:overflow-visible sm:px-0 max-md:landscape:mb-4"
            >
              <div
                class="tm-hints-row flex w-full min-w-0 items-center justify-center gap-3 flex-wrap sm:gap-8 sm:flex-wrap md:flex-nowrap md:gap-8"
              >
                <visual-rows
                  :count="problem.num1"
                  :icon="currentIcon"
                  :bg="currentColor"
                />
                <div
                  class="flex items-center justify-center font-black text-blue-300 text-[clamp(2.25rem,7vw,3.25rem)]"
                >
                  {{ problem.operator }}
                </div>
                <visual-rows
                  :count="problem.num2"
                  :icon="currentIcon"
                  :bg="currentColor"
                />
                <div
                  class="flex items-center justify-center font-black text-blue-300 text-[clamp(2.25rem,7vw,3.25rem)]"
                >
                  =
                </div>
                <visual-rows
                  :count="problem.result"
                  :icon="currentIcon"
                  :bg="currentColor"
                />
              </div>
            </div>

            <div
              class="mx-auto flex w-full items-center justify-center gap-2 sm:gap-3 md:gap-4"
            >
              <div class="relative flex items-center justify-center">
                <div
                  v-if="problem.missingPart === 0"
                  :class="numBoxClasses(!!userAnswer)"
                >
                  {{ userAnswer || '?' }}
                </div>
                <div
                  v-else
                  class="font-black text-blue-600 drop-shadow-[0_4px_4px_white] text-[clamp(2.75rem,9vw,6rem)] md:text-[10rem] max-md:landscape:text-[clamp(2.5rem,7vw,4.75rem)]"
                >
                  {{ problem.num1 }}
                </div>
              </div>
              <div
                class="font-black text-pink-500 text-[clamp(2.1rem,7vw,3.75rem)] md:text-6xl max-md:landscape:text-[clamp(2rem,6vw,3.25rem)]"
              >
                {{ problem.operator }}
              </div>
              <div class="relative flex items-center justify-center">
                <div
                  v-if="problem.missingPart === 1"
                  :class="numBoxClasses(!!userAnswer)"
                >
                  {{ userAnswer || '?' }}
                </div>
                <div
                  v-else
                  class="font-black text-green-600 drop-shadow-[0_4px_4px_white] text-[clamp(2.75rem,9vw,6rem)] md:text-[10rem] max-md:landscape:text-[clamp(2.5rem,7vw,4.75rem)]"
                >
                  {{ problem.num2 }}
                </div>
              </div>
              <div
                class="font-black text-blue-500 text-[clamp(2.1rem,7vw,3.75rem)] md:text-6xl max-md:landscape:text-[clamp(2rem,6vw,3.25rem)]"
              >
                =
              </div>
              <div class="relative flex items-center justify-center">
                <div
                  v-if="problem.missingPart === 2"
                  :class="numBoxClasses(!!userAnswer)"
                >
                  {{ userAnswer || '?' }}
                </div>
                <div
                  v-else
                  class="font-black text-blue-700 drop-shadow-[0_4px_4px_white] text-[clamp(2.75rem,9vw,6rem)] md:text-[10rem] max-md:landscape:text-[clamp(2.5rem,7vw,4.75rem)]"
                >
                  {{ problem.result }}
                </div>
              </div>
            </div>

            <Transition name="tm-pop">
              <div
                v-if="feedback"
                class="absolute inset-x-0 -bottom-6 z-50 flex justify-center sm:-bottom-8"
              >
                <div class="text-7xl drop-shadow-2xl sm:text-8xl">
                  {{ feedbackEmoji }}
                </div>
              </div>
            </Transition>
          </div>

          <div
            v-if="!feedback"
            class="mt-10 grid w-full max-w-md grid-cols-6 gap-1 px-1 sm:max-w-lg sm:gap-1.5 sm:px-2 md:max-w-xl md:gap-2"
          >
            <button
              v-for="opt in problem.options"
              :key="opt"
              type="button"
              :class="optionBtnClass(opt)"
              @click="pickOption(opt)"
            >
              {{ opt }}
            </button>
          </div>

          <div class="mt-10 flex min-h-0 items-center gap-3 sm:gap-4">
            <template v-if="!feedback">
              <button
                type="button"
                class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-4 border-white bg-yellow-400 shadow-xl transition-transform hover:scale-110 active:scale-90 md:h-20 md:w-20"
                @click="repeatQuestion"
              >
                <SpeakerWaveIcon class="h-9 w-9 text-white md:h-10 md:w-10" />
              </button>
              <button
                type="button"
                :disabled="!userAnswer"
                class="inline-flex h-16 min-w-[7.5rem] items-center justify-center rounded-full bg-gradient-to-b from-green-400 to-green-600 px-6 text-base font-black text-white shadow-[0_6px_0_rgb(22,101,52)] ring-4 ring-white/50 transition-all hover:scale-[1.02] disabled:grayscale sm:min-w-[8.5rem] sm:px-8 sm:text-lg active:translate-y-[3px] active:shadow-none md:h-20 md:min-w-[9.5rem] md:px-10 md:text-xl"
                @click="checkAnswer"
              >
                CHECK!
              </button>
            </template>
          </div>
        </template>
      </div>

      <!-- SUMMARY -->
      <div
        v-else-if="gameState === 'SUMMARY'"
        key="summary"
        class="relative z-10 flex w-full max-w-xl flex-col items-center rounded-[40px] border-8 border-white/50 bg-white/40 p-8 text-center shadow-2xl backdrop-blur-2xl sm:rounded-[60px] sm:p-12"
        :aria-busy="isSavingServerHistory"
      >
        <Transition name="tm-fade">
          <div
            v-if="isSavingServerHistory"
            class="absolute inset-0 z-30 flex flex-col items-center justify-center gap-4 rounded-[32px] bg-white/92 px-4 text-center backdrop-blur-sm sm:rounded-[52px]"
            role="status"
          >
            <ArrowPathIcon
              class="h-14 w-14 shrink-0 animate-spin text-blue-600 sm:h-16 sm:w-16"
              aria-hidden="true"
            />
            <p
              class="max-w-[18rem] text-sm font-bold leading-snug text-blue-950 sm:text-base"
            >
              Đang lưu lịch sử làm bài...
            </p>
          </div>
        </Transition>
        <h2
          class="mb-4 text-4xl font-black uppercase tracking-tight text-blue-700 sm:text-6xl"
        >
          Finished!
        </h2>
        <div
          class="w-full rounded-[40px] border-4 border-white bg-white/60 p-8 sm:p-10"
        >
          <span class="text-6xl font-black text-pink-500 sm:text-7xl"
            >{{ sessionScore * 10 }} Points</span
          >
          <p
            class="mt-3 text-2xl font-black tabular-nums text-blue-900 sm:text-3xl"
          >
            {{ sessionScore }} / {{ questionsPerSession }}
          </p>
          <p
            class="mt-2 text-[0.65rem] font-semibold uppercase tracking-wide text-blue-900/55 sm:text-xs"
          >
            Correct answers / total questions
          </p>
        </div>
        <div class="mt-8 flex w-full max-w-md flex-col gap-3 sm:gap-4">
          <button
            type="button"
            class="inline-flex w-full items-center justify-center gap-3 rounded-[3rem] bg-gradient-to-br from-pink-400 to-pink-600 px-6 py-5 text-xl font-black uppercase tracking-wide text-white shadow-xl ring-4 ring-white/50 transition-transform hover:scale-[1.02] disabled:cursor-not-allowed disabled:opacity-45 disabled:hover:scale-100 active:scale-[0.98] sm:gap-4 sm:py-6 sm:text-2xl"
            :disabled="isSavingServerHistory"
            aria-label="View saved round history for this level"
            @click="openLevelHistoryModal"
          >
            <EyeIcon
              class="h-8 w-8 shrink-0 sm:h-9 sm:w-9"
              aria-hidden="true"
            />
            View result
          </button>
          <button
            type="button"
            class="inline-flex w-full items-center justify-center rounded-[3rem] border-4 border-emerald-400/90 bg-gradient-to-b from-emerald-400 to-emerald-600 px-6 py-4 text-lg font-black uppercase tracking-wide text-white shadow-lg ring-2 ring-white/40 transition-transform hover:scale-[1.02] disabled:cursor-not-allowed disabled:opacity-45 disabled:hover:scale-100 active:scale-[0.98] sm:py-5 sm:text-xl"
            :disabled="isSavingServerHistory"
            @click="continueSameLevelNewRound"
          >
            Continue
          </button>
          <button
            type="button"
            class="inline-flex w-full items-center justify-center rounded-[3rem] border-4 border-slate-300 bg-white/90 px-6 py-4 text-lg font-black uppercase tracking-wide text-slate-800 shadow-md transition-colors hover:bg-white disabled:cursor-not-allowed disabled:opacity-45 active:scale-[0.98] sm:py-5 sm:text-xl"
            :disabled="isSavingServerHistory"
            @click="goToLevelMainScreen"
          >
            Main screen
          </button>
        </div>
      </div>
    </Transition>

    <RegroupingGuideModal
      :open="showRegroupGuideModal"
      :num1="problem?.num1 ?? 0"
      :num2="problem?.num2 ?? 0"
      :operator="problem?.operator ?? '+'"
      @close="showRegroupGuideModal = false"
    />

    <Teleport to="body">
      <div
        v-if="showHallOfFameModal"
        class="fixed inset-0 z-[190] bg-slate-900/50 backdrop-blur-[2px]"
        @click.self="closeHallOfFameModal"
      >
        <div
          class="mx-auto flex min-h-full w-full max-w-[27.5rem] items-center px-3 py-6 sm:px-4"
        >
          <div
            class="w-full rounded-3xl border border-white/60 bg-white/90 p-4 shadow-2xl sm:p-5"
          >
            <div class="mb-3 flex items-center justify-between gap-2">
              <h3
                class="text-base font-extrabold uppercase tracking-wide text-slate-800 sm:text-lg"
              >
                🏆 Bảng xếp hạng Top 10
              </h3>
              <button
                type="button"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 transition-colors hover:bg-slate-50 hover:text-slate-700"
                aria-label="Đóng bảng xếp hạng"
                @click="closeHallOfFameModal"
              >
                <XMarkIcon class="h-5 w-5" aria-hidden="true" />
              </button>
            </div>

            <div class="pr-1">
              <Top10HonorBoard :entries="hallOfFameTop10" />
            </div>
          </div>
        </div>
      </div>
    </Teleport>

    <Teleport to="body">
      <Transition name="tm-fade">
        <div
          v-if="showLevelHistoryModal"
          class="fixed inset-0 z-[200] flex items-center justify-center overflow-y-auto bg-black/55 p-3 sm:p-6"
          role="dialog"
          aria-modal="true"
          aria-labelledby="tm-history-title"
          @click.self="closeLevelHistoryModal"
        >
          <div class="relative w-full max-w-md" @click.stop>
            <div
              class="max-h-[min(85vh,32rem)] flex flex-col rounded-3xl border-4 border-white/80 bg-gradient-to-b from-slate-50 to-white shadow-2xl"
            >
              <div
                class="flex shrink-0 items-start justify-between gap-3 rounded-t-[1.35rem] border-b border-slate-200 bg-white/95 px-4 py-4 sm:px-5"
              >
                <div>
                  <h2
                    id="tm-history-title"
                    class="text-lg font-black uppercase tracking-tight text-blue-900 sm:text-xl"
                  >
                    <template v-if="LEVEL_CONFIG[level]?.isQuantity">
                      {{ LEVEL_CONFIG[level].name }} History
                    </template>
                    <template v-else-if="LEVEL_CONFIG[level]?.isTachGop">
                      {{
                        LEVEL_CONFIG[level].mode === 'decompose'
                          ? 'Tách Số'
                          : 'Gộp Số'
                      }}
                      ({{ LEVEL_CONFIG[level].name.split(' ')[1] }}) History
                    </template>
                    <template v-else-if="LEVEL_CONFIG[level]?.isMultiplication">
                      Bảng nhân {{ LEVEL_CONFIG[level].table }} History
                    </template>
                    <template v-else-if="LEVEL_CONFIG[level]?.isDivision">
                      Bảng chia {{ LEVEL_CONFIG[level].table }} History
                    </template>
                    <template v-else> Level {{ level }} history </template>
                  </h2>
                  <p
                    class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-500"
                  >
                    {{ levelHistoryAttemptsCount }}
                    {{ levelHistoryAttemptsCount === 1 ? 'round' : 'rounds' }}
                  </p>
                </div>
                <button
                  type="button"
                  class="rounded-full border border-slate-200 bg-white p-2 text-slate-600 transition-colors hover:bg-slate-50"
                  aria-label="Close"
                  @click="closeLevelHistoryModal"
                >
                  <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                </button>
              </div>
              <div
                class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-3 py-3 sm:px-4 sm:py-4"
              >
                <div
                  v-if="levelHistoryLoading"
                  class="flex flex-col items-center justify-center gap-3 px-4 py-10 text-sm font-semibold text-slate-600"
                  role="status"
                >
                  <ArrowPathIcon
                    class="h-10 w-10 animate-spin text-blue-600"
                    aria-hidden="true"
                  />
                  Đang tải lịch sử...
                </div>
                <p
                  v-else-if="!gameSlug.trim()"
                  class="rounded-2xl border border-dashed border-amber-200 bg-amber-50/70 px-4 py-8 text-center text-sm font-semibold text-amber-900"
                  lang="vi"
                >
                  Mở trò chơi từ trang Games (đăng nhập) để xem lịch sử đã lưu
                  trên hệ thống.
                </p>
                <p
                  v-else-if="levelHistoryLoadError"
                  class="rounded-2xl border border-dashed border-rose-200 bg-rose-50/70 px-4 py-8 text-center text-sm font-semibold text-rose-800"
                  lang="vi"
                >
                  {{ levelHistoryLoadError }}
                </p>
                <template v-else-if="levelHistoryList.length > 0">
                  <div class="space-y-2.5">
                    <article
                      v-for="(row, idx) in levelHistoryList"
                      :key="String(row.id || idx)"
                      class="rounded-2xl border border-slate-200/90 bg-white px-3 py-3 text-sm shadow-sm sm:px-4"
                    >
                      <div
                        class="flex flex-wrap items-baseline justify-between gap-2 gap-y-1"
                      >
                        <span class="font-black text-blue-950">
                          Round {{ levelHistoryList.length - idx }}
                        </span>
                        <time
                          class="text-xs font-semibold uppercase tracking-wide text-slate-500 sm:text-[0.8rem]"
                          :datetime="row.created_at"
                        >
                          {{ formatAttemptTime(row.created_at) }}
                        </time>
                      </div>
                      <dl
                        class="mt-2 grid grid-cols-3 gap-x-2 gap-y-2 text-xs sm:text-sm"
                      >
                        <div
                          class="rounded-lg bg-yellow-50/90 px-2 py-1.5 text-center ring-1 ring-yellow-100"
                        >
                          <dt
                            class="font-bold uppercase tracking-wide text-yellow-900/75"
                          >
                            Points
                          </dt>
                          <dd
                            class="text-lg font-black tabular-nums text-yellow-700 sm:text-xl"
                          >
                            {{ row.total_points }}
                          </dd>
                        </div>
                        <div
                          class="rounded-lg bg-emerald-50/90 px-2 py-1.5 text-center ring-1 ring-emerald-100"
                        >
                          <dt
                            class="font-bold uppercase tracking-wide text-emerald-800/75"
                          >
                            Correct
                          </dt>
                          <dd
                            class="text-lg font-black tabular-nums text-emerald-700 sm:text-xl"
                          >
                            {{ row.total_correct }}
                          </dd>
                        </div>
                        <div
                          class="rounded-lg bg-rose-50/90 px-2 py-1.5 text-center ring-1 ring-rose-100"
                        >
                          <dt
                            class="font-bold uppercase tracking-wide text-rose-900/75"
                          >
                            Wrong
                          </dt>
                          <dd
                            class="text-lg font-black tabular-nums text-rose-700 sm:text-xl"
                          >
                            {{ row.total_failed }}
                          </dd>
                        </div>
                      </dl>
                    </article>
                  </div>
                </template>
                <div
                  v-else
                  class="rounded-2xl border border-dashed border-slate-200 bg-white/60 px-4 py-8 text-center"
                  lang="vi"
                >
                  <div
                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500"
                    aria-hidden="true"
                  >
                    <svg
                      class="h-6 w-6"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5h6m-6 4h6m-7 4h8m-9 8h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                      />
                    </svg>
                  </div>
                  <p class="mt-3 text-sm font-black text-slate-700">
                    No history yet
                  </p>
                  <p class="mt-1 text-xs font-semibold text-slate-600">
                    Finish one full round on this level (while logged in) to
                    save it here.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup>
/**
 * Vue port of `tiny-math-adventure/src/components/MathGame.tsx`.
 * Logic (levels, RNG,SpeechSynthesisUtterance, timings, scoring) preserved.
 */
import {
  computed,
  h,
  nextTick,
  onBeforeUnmount,
  onMounted,
  ref,
  watch,
} from 'vue';
import { usePage } from '@inertiajs/vue3';
import catGameImg from '@/assets/img/cat-game.png';
import avatarDefault from '@/assets/img/avatar-default.png';
import {
  burstMathConfetti,
  mathFeedbackEmojiFromValue,
} from './mathGameFeedback';
import {
  EyeIcon,
  QuestionMarkCircleIcon,
  SparklesIcon,
} from '@heroicons/vue/24/outline';
import {
  ArrowPathIcon,
  SpeakerWaveIcon,
  XMarkIcon,
} from '@heroicons/vue/24/solid';

import AdditionAndSubtraction from './AdditionAndSubtraction.vue';
import MathReadingComprehension from './MathReadingComprehension.vue';
import MathematicsOfQuantity from './MathematicsOfQuantity.vue';
import RegroupingGuideModal from './RegroupingGuideModal.vue';
import SidebarOfGame from './SidebarOfGame.vue';
import Top10HonorBoard from './Top10HonorBoard.vue';
import { useMathLittleCatServerHistory } from '@/Components/Games/useMathLittleCatServerHistory';
import DubbingCameraRecorder from '@/Components/DubbingCameraRecorder.vue';
import {
  drawMathCanvasFrame,
  initGlobalAudioContext,
} from './mathCanvasHelper.js';
import mouseSoundUrl from '@/assets/audio/mouse-sound.mp3';
// Tạm tắt AGE_BANDS — chờ chia level theo mầm non / tiền tiểu học / lớp 1–3
// import {
//   AGE_BANDS,
//   AGE_BAND_STORAGE_KEY,
//   getAgeBandById,
// } from '@/Components/Games/mathCurriculum';

const props = defineProps({
  game: {
    type: Object,
    default: null,
  },
  gameAccess: {
    type: Object,
    default: null,
  },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user || null);
const lobbyUserAvatar = computed(() => {
  const avatar = authUser.value?.avatar;
  if (typeof avatar === 'string' && avatar.trim() !== '') {
    return avatar;
  }
  return avatarDefault;
});

function onLobbyAvatarError(event) {
  const img = event?.target;
  if (!img) {
    return;
  }
  img.onerror = null;
  img.src = avatarDefault;
}

const gameSlug = computed(() =>
  props.game && typeof props.game.slug === 'string'
    ? props.game.slug.trim()
    : ''
);

const { resetRoundLog, recordQuestionAttempt, persistCompletedRoundIfReady } =
  useMathLittleCatServerHistory(() => gameSlug.value);

/** Match React `VisualCounter`: hide visual grid when count exceeds 20. */
const VisualRows = {
  name: 'VisualRows',
  props: {
    count: { type: Number, required: true },
    icon: { type: String, required: true },
    bg: { type: String, required: true },
    label: { type: String, default: '' },
  },
  setup(props) {
    return () => {
      if (props.count > 20) {
        return null;
      }
      const n = Math.max(0, props.count);
      const cells = [];
      for (let i = 0; i < n; i++) {
        cells.push(
          h(
            'span',
            {
              key: i,
              class:
                'tm-counter-pop inline-block opacity-90 text-2xl sm:text-3xl',
              style: { animationDelay: `${i * 0.05}s` },
            },
            props.icon
          )
        );
      }
      return h(
        'div',
        { class: 'flex flex-col items-center gap-1.5 sm:gap-2' },
        [
          h(
            'div',
            {
              class: `grid grid-cols-5 place-content-center rounded-2xl border-2 border-dashed border-white/50 ${props.bg} bg-opacity-20 p-2 gap-1 min-h-[78px] min-w-[118px] sm:p-3 sm:gap-2 sm:min-h-[104px] sm:min-w-[156px] md:min-w-[150px] md:min-h-[96px]`,
            },
            n > 0
              ? cells
              : [
                  h(
                    'span',
                    { class: 'text-xs font-bold italic text-slate-300' },
                    '0'
                  ),
                ]
          ),
          props.label
            ? h(
                'span',
                {
                  class:
                    'text-xs font-bold capitalize text-slate-600 sm:text-sm',
                },
                props.label
              )
            : null,
        ]
      );
    };
  },
};

const bgStyle = {
  background:
    'radial-gradient(circle at top left, #FFD7E8 0%, #E0F2FF 50%, #E8FDE8 100%)',
};

const LEVEL_CONFIG = {
  q1: {
    name: 'Number Sequence',
    desc: 'Learn 0–9',
    icon: '🔢',
    isQuantity: true,
    mode: 'sequence',
  },
  q2: {
    name: 'Missing number',
    desc: 'Find the missing number',
    icon: '❓',
    isQuantity: true,
    mode: 'sort',
  },
  q3: {
    name: 'Counting',
    desc: 'Count objects',
    icon: '🐾',
    isQuantity: true,
    mode: 'count',
  },
  q4: {
    name: 'Matching',
    desc: 'Match groups to numbers',
    icon: '🔗',
    isQuantity: true,
    mode: 'match',
  },
  q5: {
    name: 'Comparing',
    desc: 'More or fewer?',
    icon: '⚖️',
    isQuantity: true,
    mode: 'compare',
  },
  q6: {
    name: 'Addition 0-5',
    desc: 'Practice adding within 0-5',
    icon: '➕',
    isQuantity: true,
    mode: 'add',
  },
  q7: {
    name: 'Subtraction 0-5',
    desc: 'Practice subtracting within 0-5',
    icon: '➖',
    isQuantity: true,
    mode: 'subtract',
  },
  q8: {
    name: 'Addition 6-10',
    desc: 'Practice adding within 6-10',
    icon: '➕',
    isQuantity: true,
    mode: 'add',
    max: 10,
  },
  q9: {
    name: 'Subtraction 6-10',
    desc: 'Practice subtracting within 6-10',
    icon: '➖',
    isQuantity: true,
    mode: 'subtract',
    min: 6,
    max: 10,
  },
  q10: {
    name: 'Missing Operation',
    desc: 'Choose + or − to complete the equation',
    icon: '🔣',
    isQuantity: true,
    mode: 'missing-op',
    max: 10,
  },
  q11: {
    name: 'Compare two expressions',
    desc: 'Compare an expression to a number: <, =, or >?',
    icon: '🔢',
    isQuantity: true,
    mode: 'compare-to-number',
    max: 10,
  },
  q12: {
    name: 'Compare Expressions',
    desc: 'Compare two expressions: which is bigger?',
    icon: '⚖️',
    isQuantity: true,
    mode: 'compare-expr',
    max: 10,
  },
  1: {
    name: 'Level 1',
    desc: '1-6 Standard',
    icon: '🐣',
    min: 1,
    max: 6,
    resultOnly: true,
  },
  2: {
    name: 'Level 2',
    desc: '1-6 Hidden',
    icon: '🔍',
    min: 1,
    max: 6,
    hiddenOnly: true,
  },
  3: {
    name: 'Level 3',
    desc: '6-10 Standard',
    icon: '🐥',
    min: 6,
    max: 10,
    resultOnly: true,
  },
  4: {
    name: 'Level 4',
    desc: '6-10 Hidden',
    icon: '🕵️',
    min: 6,
    max: 10,
    hiddenOnly: true,
  },
  5: {
    name: 'Level 5',
    desc: '10-20 Standard',
    icon: '🐓',
    min: 10,
    max: 20,
    resultOnly: true,
  },
  6: {
    name: 'Level 6',
    desc: '10-20 Hidden',
    icon: '🎓',
    min: 10,
    max: 20,
    hiddenOnly: true,
  },
  7: {
    name: 'Level 7',
    desc: '20-100 Basic',
    icon: '🐉',
    min: 20,
    max: 100,
    resultOnly: true,
    noRegrouping: true,
  },
  8: {
    name: 'Level 8',
    desc: '20-100 Hidden',
    icon: '🏰',
    min: 20,
    max: 100,
    hiddenOnly: true,
    noRegrouping: true,
  },
  9: {
    name: 'Level 9',
    desc: '20-100 Expert',
    icon: '⚔️',
    min: 20,
    max: 100,
    hiddenOnly: true,
    regroupingOnly: true,
  },
  18: {
    name: 'Cộng Có Nhớ',
    desc: 'Luyện cộng có nhớ trong phạm vi 20-100',
    icon: '➕',
    min: 20,
    max: 100,
    resultOnly: true,
    regroupingOnly: true,
    forceOperator: '+',
    regroupPractice: true,
  },
  19: {
    name: 'Trừ Có Mượn',
    desc: 'Luyện trừ có mượn trong phạm vi 20-100',
    icon: '➖',
    min: 20,
    max: 100,
    resultOnly: true,
    regroupingOnly: true,
    forceOperator: '-',
    regroupPractice: true,
  },
  10: {
    name: 'Tách 1-6',
    desc: 'Phạm vi 1-6',
    icon: '🧩',
    isTachGop: true,
    mode: 'decompose',
    difficulty: 'easy',
  },
  11: {
    name: 'Tách 6-10',
    desc: 'Phạm vi 6-10',
    icon: '🧩',
    isTachGop: true,
    mode: 'decompose',
    difficulty: 'medium',
  },
  12: {
    name: 'Tách 10-20',
    desc: 'Phạm vi 10-20',
    icon: '🧩',
    isTachGop: true,
    mode: 'decompose',
    difficulty: 'hard',
  },
  13: {
    name: 'Tách 20-50',
    desc: 'Phạm vi 20-50',
    icon: '🧩',
    isTachGop: true,
    mode: 'decompose',
    difficulty: 'expert',
  },
  14: {
    name: 'Gộp 1-6',
    desc: 'Phạm vi 1-6',
    icon: '➕',
    isTachGop: true,
    mode: 'compose',
    difficulty: 'easy',
  },
  15: {
    name: 'Gộp 6-10',
    desc: 'Phạm vi 6-10',
    icon: '➕',
    isTachGop: true,
    mode: 'compose',
    difficulty: 'medium',
  },
  16: {
    name: 'Gộp 10-20',
    desc: 'Phạm vi 10-20',
    icon: '➕',
    isTachGop: true,
    mode: 'compose',
    difficulty: 'hard',
  },
  17: {
    name: 'Gộp 20-50',
    desc: 'Phạm vi 20-50',
    icon: '➕',
    isTachGop: true,
    mode: 'compose',
    difficulty: 'expert',
  },
  mul2: {
    name: '2',
    desc: '2×1 đến 2×10 và 1×2 đến 10×2 — 20 câu',
    icon: '✖️',
    isMultiplication: true,
    table: 2,
  },
  mul3: {
    name: '3',
    desc: '3×1 đến 3×10 và 1×3 đến 10×3 — 20 câu',
    icon: '✖️',
    isMultiplication: true,
    table: 3,
  },
  mul4: {
    name: '4',
    desc: '4×1 đến 4×10 và 1×4 đến 10×4 — 20 câu',
    icon: '✖️',
    isMultiplication: true,
    table: 4,
  },
  mul5: {
    name: '5',
    desc: '5×1 đến 5×10 và 1×5 đến 10×5 — 20 câu',
    icon: '✖️',
    isMultiplication: true,
    table: 5,
  },
  mul6: {
    name: '6',
    desc: '6×1 đến 6×10 và 1×6 đến 10×6 — 20 câu',
    icon: '✖️',
    isMultiplication: true,
    table: 6,
  },
  mul7: {
    name: '7',
    desc: '7×1 đến 7×10 và 1×7 đến 10×7 — 20 câu',
    icon: '✖️',
    isMultiplication: true,
    table: 7,
  },
  mul8: {
    name: '8',
    desc: '8×1 đến 8×10 và 1×8 đến 10×8 — 20 câu',
    icon: '✖️',
    isMultiplication: true,
    table: 8,
  },
  mul9: {
    name: '9',
    desc: '9×1 đến 9×10 và 1×9 đến 10×9 — 20 câu',
    icon: '✖️',
    isMultiplication: true,
    table: 9,
  },
  div2: {
    name: '2',
    desc: 'Chia cho 2 — 20 câu, chia hết (không dư)',
    icon: '➗',
    isDivision: true,
    table: 2,
  },
  div3: {
    name: '3',
    desc: 'Chia cho 3 — 20 câu, chia hết (không dư)',
    icon: '➗',
    isDivision: true,
    table: 3,
  },
  div4: {
    name: '4',
    desc: 'Chia cho 4 — 20 câu, chia hết (không dư)',
    icon: '➗',
    isDivision: true,
    table: 4,
  },
  div5: {
    name: '5',
    desc: 'Chia cho 5 — 20 câu, chia hết (không dư)',
    icon: '➗',
    isDivision: true,
    table: 5,
  },
  div6: {
    name: '6',
    desc: 'Chia cho 6 — 20 câu, chia hết (không dư)',
    icon: '➗',
    isDivision: true,
    table: 6,
  },
  div7: {
    name: '7',
    desc: 'Chia cho 7 — 20 câu, chia hết (không dư)',
    icon: '➗',
    isDivision: true,
    table: 7,
  },
  div8: {
    name: '8',
    desc: 'Chia cho 8 — 20 câu, chia hết (không dư)',
    icon: '➗',
    isDivision: true,
    table: 8,
  },
  div9: {
    name: '9',
    desc: 'Chia cho 9 — 20 câu, chia hết (không dư)',
    icon: '➗',
    isDivision: true,
    table: 9,
  },
  rd1: {
    name: 'Cộng trừ 1 bước (0-5)',
    desc: 'Đọc đề và giải bài toán cộng trừ một bước trong phạm vi 0 đến 5',
    icon: '📖',
    isReadingComprehension: true,
  },
  rd2: {
    name: 'Cộng trừ 1 bước (0-10)',
    desc: 'Đọc đề và giải bài toán cộng trừ một bước trong phạm vi 0 đến 10',
    icon: '📖',
    isReadingComprehension: true,
  },
  rd3: {
    name: 'Cộng trừ 1 bước (0-20)',
    desc: 'Đọc đề và giải bài toán cộng trừ một bước trong phạm vi 0 đến 20',
    icon: '📖',
    isReadingComprehension: true,
  },
  rd4: {
    name: 'Cộng trừ trong phạm vi 100',
    desc: 'Giải bài toán có lời văn với phép cộng trừ trong phạm vi 100',
    icon: '🔍',
    isReadingComprehension: true,
  },
  rd5: {
    name: 'So sánh số có lời văn',
    desc: 'Đọc đề và so sánh các lượng trong bài toán có lời văn',
    icon: '⚖️',
    isReadingComprehension: true,
  },
  rd6: {
    name: 'Bẫy đọc hiểu',
    desc: 'Nhận biết thông tin thừa và bẫy trong đề bài toán',
    icon: '🪤',
    isReadingComprehension: true,
  },
  rd7: {
    name: 'Tìm phần còn thiếu',
    desc: 'Đọc đề và tìm số hoặc phần còn thiếu trong bài toán',
    icon: '📝',
    isReadingComprehension: true,
  },
  rd8: {
    name: 'Nhân có lời văn',
    desc: 'Đọc đề và giải bài toán nhân có lời văn',
    icon: '✖️',
    isReadingComprehension: true,
  },
  rd9: {
    name: 'Chia có lời văn',
    desc: 'Đọc đề và giải bài toán chia có lời văn',
    icon: '➗',
    isReadingComprehension: true,
  },
};

const QUESTIONS_PER_SESSION = 20;

const defaultHallOfFameTop10 = [
  { name: 'Bao Anh', score: 200, level: '9', accuracy: 100 },
  { name: 'Khanh Nhi', score: 190, level: '8', accuracy: 95 },
  { name: 'Minh Khoa', score: 180, level: '7', accuracy: 92 },
  { name: 'Thu Trang', score: 170, level: '7', accuracy: 90 },
  { name: 'Gia Linh', score: 165, level: '6', accuracy: 88 },
  { name: 'Hoang Phuc', score: 160, level: '6', accuracy: 86 },
  { name: 'An Nhien', score: 150, level: '5', accuracy: 85 },
  { name: 'Duc Huy', score: 145, level: '5', accuracy: 82 },
  { name: 'Yen Nhi', score: 140, level: '4', accuracy: 80 },
  { name: 'Quoc Bao', score: 135, level: '4', accuracy: 78 },
];

const hallOfFameTop10 = ref([...defaultHallOfFameTop10]);
const showHallOfFameModal = ref(false);
const hallOfFameLoading = ref(false);
const hallOfFameLoadedOnce = ref(false);

const hallOfFameStorageKey = computed(
  () => `math_little_cat_hof_top10_${gameSlug.value || 'default'}`
);

function normalizeHallOfFameEntry(entry, index = 0) {
  return {
    name: String(entry?.name || 'Nguoi choi'),
    score: Math.max(0, Number(entry?.score || 0)),
    level: String(entry?.level || '-'),
    accuracy: Math.max(0, Math.min(100, Number(entry?.accuracy || 0))),
    playedAt: Number(entry?.playedAt || Date.now() - index),
  };
}

function sortAndTrimHallOfFame(entries) {
  return [...entries]
    .sort((a, b) => {
      if (b.score !== a.score) {
        return b.score - a.score;
      }
      if (b.accuracy !== a.accuracy) {
        return b.accuracy - a.accuracy;
      }
      return b.playedAt - a.playedAt;
    })
    .slice(0, 10);
}

function loadHallOfFameTop10() {
  if (typeof window === 'undefined') {
    hallOfFameTop10.value = [...defaultHallOfFameTop10];
    return;
  }
  try {
    const raw = window.localStorage?.getItem?.(hallOfFameStorageKey.value);
    if (!raw) {
      hallOfFameTop10.value = [...defaultHallOfFameTop10];
      return;
    }
    const parsed = JSON.parse(raw);
    if (!Array.isArray(parsed) || parsed.length === 0) {
      hallOfFameTop10.value = [...defaultHallOfFameTop10];
      return;
    }
    hallOfFameTop10.value = sortAndTrimHallOfFame(
      parsed.map((item, i) => normalizeHallOfFameEntry(item, i))
    );
  } catch {
    hallOfFameTop10.value = [...defaultHallOfFameTop10];
  }
}

function ensureHallOfFameLoaded() {
  if (hallOfFameLoadedOnce.value) {
    return;
  }
  loadHallOfFameTop10();
  hallOfFameLoadedOnce.value = true;
}

async function fetchHallOfFameTop10FromApi() {
  const slug = String(gameSlug.value || '').trim();
  if (!slug || typeof window === 'undefined' || !window.axios?.get) {
    ensureHallOfFameLoaded();
    return;
  }

  try {
    const { data } = await window.axios.get(
      `/games/${encodeURIComponent(slug)}/leaderboard-top10`
    );
    const users = Array.isArray(data?.users) ? data.users : [];
    hallOfFameTop10.value = users
      .map((item, i) => normalizeHallOfFameEntry(item, i))
      .slice(0, 10);
    hallOfFameLoadedOnce.value = true;
  } catch {
    // Fallback to local cache/default list if API fails.
    ensureHallOfFameLoaded();
  }
}

async function openHallOfFameModal() {
  if (hallOfFameLoading.value) {
    return;
  }
  hallOfFameLoading.value = true;
  await fetchHallOfFameTop10FromApi();
  await nextTick();
  showHallOfFameModal.value = true;
  hallOfFameLoading.value = false;
}

function closeHallOfFameModal() {
  showHallOfFameModal.value = false;
}

function saveHallOfFameTop10() {
  if (typeof window === 'undefined') {
    return;
  }
  try {
    window.localStorage?.setItem?.(
      hallOfFameStorageKey.value,
      JSON.stringify(hallOfFameTop10.value)
    );
  } catch {
    // ignore private mode/localStorage quota errors
  }
}

function updateHallOfFameOnRoundEnd() {
  ensureHallOfFameLoaded();
  const score = Math.max(0, sessionScore.value * 10);
  const accuracy = Math.round(
    Math.max(0, Math.min(1, sessionScore.value / questionsPerSession.value)) *
      100
  );
  const newEntry = normalizeHallOfFameEntry({
    name: 'Ban',
    score,
    level: level.value,
    accuracy,
    playedAt: Date.now(),
  });

  hallOfFameTop10.value = sortAndTrimHallOfFame([
    ...hallOfFameTop10.value,
    newEntry,
  ]);
  saveHallOfFameTop10();
}

const FUN_COLORS = [
  'bg-pink-400',
  'bg-blue-400',
  'bg-green-400',
  'bg-yellow-400',
  'bg-purple-400',
  'bg-orange-400',
  'bg-cyan-400',
];
const FUN_ICONS = ['🍎', '⭐️', '🐶', '🦄', '🌈', '🍦', '🎈', '🍭'];

const levelKeys = Object.keys(LEVEL_CONFIG);

const levelGroups = computed(() => {
  const quantityKeys = levelKeys.filter(k => LEVEL_CONFIG[k].isQuantity);
  const standardKeys = levelKeys.filter(
    k =>
      !LEVEL_CONFIG[k].isTachGop &&
      !LEVEL_CONFIG[k].isQuantity &&
      !LEVEL_CONFIG[k].isReadingComprehension &&
      !LEVEL_CONFIG[k].regroupPractice &&
      !LEVEL_CONFIG[k].isMultiplication &&
      !LEVEL_CONFIG[k].isDivision
  );
  const multiplicationKeys = [
    'mul2',
    'mul3',
    'mul4',
    'mul5',
    'mul6',
    'mul7',
    'mul8',
    'mul9',
  ];
  const divisionKeys = [
    'div2',
    'div3',
    'div4',
    'div5',
    'div6',
    'div7',
    'div8',
    'div9',
  ];
  const regroupAddKeys = levelKeys.filter(
    k =>
      LEVEL_CONFIG[k].regroupPractice && LEVEL_CONFIG[k].forceOperator === '+'
  );
  const regroupSubtractKeys = levelKeys.filter(
    k =>
      LEVEL_CONFIG[k].regroupPractice && LEVEL_CONFIG[k].forceOperator === '-'
  );
  const tachGopKeys = levelKeys
    .filter(k => LEVEL_CONFIG[k].isTachGop)
    .sort((a, b) => Number(a) - Number(b));
  const readingKeys = [
    'rd1',
    'rd2',
    'rd3',
    'rd4',
    'rd5',
    'rd6',
    'rd7',
    'rd8',
    'rd9',
  ].filter(k => LEVEL_CONFIG[k]?.isReadingComprehension);
  const regroupKeys = [...regroupAddKeys, ...regroupSubtractKeys];
  return [
    { title: 'Toán về lượng', keys: quantityKeys, color: 'text-pink-600' },
    { title: '9 levels toán', keys: standardKeys, color: 'text-blue-800' },
    {
      title: 'Cộng trừ có nhớ',
      keys: regroupKeys,
      color: 'text-rose-600',
    },
    {
      title: 'Toán tách gộp',
      keys: tachGopKeys,
      color: 'text-amber-700',
    },
    {
      title: 'Phép nhân',
      keys: multiplicationKeys,
      color: 'text-violet-700',
    },
    {
      title: 'Phép chia',
      keys: divisionKeys,
      color: 'text-teal-700',
    },
    {
      title: 'Toán có lời văn',
      keys: readingKeys,
      color: 'text-indigo-600',
    },
  ];
});

const activeTab = ref('Toán về lượng');

// const selectedAgeBandId = ref(/** @type {string | null} */ (null));
// const selectedAgeBand = computed(() =>
//   selectedAgeBandId.value ? getAgeBandById(selectedAgeBandId.value) : null
// );
const levelSelectHeaderTitle = computed(
  () => 'Math program for ages 3–8'
  // () => selectedAgeBand.value?.headerTitle ?? 'Math program for ages 3–8'
);

// function loadSavedAgeBand() {
//   if (typeof window === 'undefined') {
//     return;
//   }
//   try {
//     const saved = window.localStorage.getItem(AGE_BAND_STORAGE_KEY);
//     if (saved && getAgeBandById(saved)) {
//       selectedAgeBandId.value = saved;
//     }
//   } catch {
//     //
//   }
// }
//
// function persistAgeBand(bandId) {
//   if (typeof window === 'undefined') {
//     return;
//   }
//   try {
//     window.localStorage.setItem(AGE_BAND_STORAGE_KEY, bandId);
//   } catch {
//     //
//   }
// }

// ── Global hint setting (localStorage) ───────────────────────────────────────
const hintGlobal = ref(
  typeof window !== 'undefined'
    ? localStorage.getItem('hint_global') !== 'false'
    : true
);
const showSettingsPanel = ref(false);
const settingsRef = ref(null);

function toggleHintGlobal() {
  hintGlobal.value = !hintGlobal.value;
  localStorage.setItem('hint_global', String(hintGlobal.value));
}

function onDocumentClick(e) {
  if (
    showSettingsPanel.value &&
    settingsRef.value &&
    !settingsRef.value.contains(e.target)
  ) {
    showSettingsPanel.value = false;
  }
}

const questionsPerSession = computed(() => {
  if (
    LEVEL_CONFIG[level.value]?.isReadingComprehension &&
    readingQuestions.value.length
  ) {
    return readingQuestions.value.length;
  }
  return QUESTIONS_PER_SESSION;
});

const readingQuestions = ref([]);
const readingLoading = ref(false);
const readingLoadError = ref('');

const isTeachingSequence = computed(
  () =>
    LEVEL_CONFIG[level.value]?.isQuantity &&
    LEVEL_CONFIG[level.value]?.mode === 'sequence'
);

const LEVEL_COMPLETED_STORAGE_KEY =
  'MathLittleCat9LevelKinerGrade2_levelsCompleted';

function loadLevelCompletedMap() {
  if (typeof window === 'undefined') {
    return {};
  }
  try {
    const raw = window.localStorage?.getItem(LEVEL_COMPLETED_STORAGE_KEY);
    if (!raw) {
      return {};
    }
    const o = JSON.parse(raw);
    if (o && typeof o === 'object') {
      return /** @type {Record<string, boolean>} */ (
        Object.fromEntries(Object.entries(o).filter(([, v]) => v === true))
      );
    }
  } catch {
    //
  }
  return {};
}

function persistLevelCompletedMap(/** @type {Record<string, boolean>} */ map) {
  try {
    window.localStorage?.setItem(
      LEVEL_COMPLETED_STORAGE_KEY,
      JSON.stringify(map)
    );
  } catch {
    //
  }
}

/** User-checked “I finished this level” flags (per browser). */
const levelCompletedMap = ref(loadLevelCompletedMap());

/** Only show the level guide tooltip when the icon is clicked. */
const openLevelGuide = ref(/** @type {null | string} */ (null));

function setLevelCompleted(levelKey, /** @type {boolean} */ checked) {
  const next = { ...levelCompletedMap.value };
  if (checked) {
    next[levelKey] = true;
  } else {
    delete next[levelKey];
  }
  levelCompletedMap.value = next;
  persistLevelCompletedMap(next);
}

function onLevelCompletedCheckboxChange(levelKey, /** @type {Event} */ event) {
  event.stopPropagation();
  const t = /** @type {HTMLInputElement} */ (event.target);
  setLevelCompleted(levelKey, t.checked);
}

function closeLevelGuide() {
  openLevelGuide.value = null;
}

function toggleLevelGuide(levelKey, /** @type {Event} */ event) {
  event?.stopPropagation?.();
  const k = String(levelKey);
  openLevelGuide.value = openLevelGuide.value === k ? null : k;
}

function onDocumentPointerDownForLevelGuide() {
  // Click outside => close; click on the icon uses @click.stop so it won't reach here.
  if (openLevelGuide.value === null) return;
  closeLevelGuide();
}

function onLevelGuideKeydown(e) {
  if (e.key === 'Escape') {
    closeLevelGuide();
  }
}

/** Tooltip copy: what math patterns this level uses (English). */
function getLevelGuideText(levelKey) {
  const c = LEVEL_CONFIG[levelKey];
  if (!c) {
    return '';
  }
  if (c.isReadingComprehension) {
    return c.desc || c.name;
  }
  if (c.isMultiplication) {
    const t = c.table;
    return `20 questions per round.\n${t}×1 … ${t}×10 and 1×${t} … 10×${t}.\nExample: ${t}×4 = ? and 7×${t} = ?`;
  }
  if (c.isDivision) {
    const t = c.table;
    return `20 questions per round. Exact division only (no remainder).\n${t * 1}÷${t} … ${t * 10}÷${t}, and ${t * 1}÷1 … ${t * 10}÷10.\nExample: ${t * 6}÷${t} = ? and ${t * 6}÷6 = ?`;
  }
  const { min, max, noRegrouping, regroupingOnly } = c;
  const span = `from ${min} to ${max}`;
  let s = `Addition and subtraction with numbers ${span}.`;

  switch (String(levelKey)) {
    case '1':
      s += '\nExample: 2 + 3 = ? or 6 - 1 = ?';
      break;
    case '2':
      s += '\nExamples: ? + 3 = 5, 2 + ? = 5, 5 - ? = 2';
      break;
    case '3':
      s += '\nExample: 7 + 2 = ? or 10 - 3 = ?';
      break;
    case '4':
      s += '\nExamples: ? + 2 = 8, 6 + ? = 9, 9 - ? = 3';
      break;
    case '5':
      s += '\nExample: 12 + 5 = ? or 18 - 4 = ?';
      break;
    case '6':
      s += '\nExamples: ? + 6 = 15, 13 + ? = 19, 20 - ? = 11';
      break;
    case '7':
      s += '\nExamples: 34 + 25 = ? or 58 - 24 = ?';
      break;
    case '8':
      s += '\nExamples: ? + 23 = 57, 41 + ? = 68, 73 - ? = 31';
      break;
    case '9':
      s += '\nExamples: ? + 18 = 45, 27 + ? = 52, 61 - ? = 34';
      break;
    default:
      s += '\nExample: 2 + 3 = ?';
      break;
  }

  if (noRegrouping) {
    s += '\nProblems stay within each column (no regrouping across tens).';
  }
  if (regroupingOnly) {
    s += '\nIncludes regrouping (carrying or borrowing) across tens.';
  }
  return s;
}

function levelPickAriaLabel(levelKey) {
  const cfg = LEVEL_CONFIG[levelKey];
  const completed = levelCompletedMap.value[levelKey];
  const suffix = completed ? ' Marked completed.' : '';
  if (cfg?.comingSoon) {
    return `${cfg.name}. Sắp ra mắt.`;
  }
  return `Level ${levelKey}: ${cfg.desc}. Tap to play.${suffix}`;
}

function onLevelPickClick(levelKey) {
  if (LEVEL_CONFIG[levelKey]?.comingSoon) {
    return;
  }
  startLevel(levelKey);
}

/** @typedef {'LOBBY'|'LEVEL_SELECT'|'PLAYING'|'SUMMARY'} GameState */

const gameState = ref(/** @type {GameState} */ ('LOBBY'));
const GAME_NAV_STATE_EVENT = 'math-kids:state-change';
const GAME_NAV_STATE_REQUEST_EVENT = 'math-kids:state-request';
const GAME_NAV_BACK_REQUEST_EVENT = 'math-kids:back-request';
/** @typedef {'1'|'2'|'3'|'4'|'5'|'6'|'7'|'8'|'9'} LevelKey */
const level = ref(/** @type {LevelKey} */ ('1'));
const problem = ref(null);
const sessionScore = ref(0);
const questionCount = ref(0);
const userAnswer = ref('');
/** @typedef {'CORRECT'|'WRONG'|null} Feedback */
const feedback = ref(/** @type {Feedback} */ (null));
const currentIcon = ref(FUN_ICONS[0]);
const currentColor = ref(FUN_COLORS[0]);
const showHints = ref(true);
const showRegroupGuideModal = ref(false);

/** Overlay trên màn Victory khi đang POST /games/:slug/histories. */
const isSavingServerHistory = ref(false);

/** Hiện HINTS button cho level 1–6 và nhóm luyện cộng/trừ có nhớ. */
const showHintsToggleUi = computed(() => {
  const cfg = LEVEL_CONFIG[level.value];
  if (!cfg) return false;
  if (cfg.isMultiplication || cfg.isDivision) return false;
  if (cfg.regroupPractice) return true;
  const numLevel = Number(level.value);
  if (!isNaN(numLevel) && numLevel >= 7) return false;
  return true;
});

const showLevelHistoryModal = ref(false);
/** Rows from GET /games/:slug/histories?level=… (newest first). */
const levelHistoryList = ref([]);
const levelHistoryLoading = ref(false);
const levelHistoryLoadError = ref('');

const mouseClickAudio = ref(null);
function playMouseClick() {
  try {
    if (typeof window === 'undefined') return;
    if (!mouseClickAudio.value) {
      mouseClickAudio.value = new Audio(mouseSoundUrl);
      mouseClickAudio.value.preload = 'auto';
      mouseClickAudio.value.volume = 0.9;
    }
    mouseClickAudio.value.currentTime = 0;
    void mouseClickAudio.value.play();
  } catch {
    // ignore autoplay / decode errors
  }
}

function toggleHints() {
  playMouseClick();
  if (LEVEL_CONFIG[level.value]?.regroupPractice) {
    showRegroupGuideModal.value = true;
    return;
  }
  showHints.value = !showHints.value;
}

// function onAgeBandClick(bandId) {
//   playMouseClick();
//   selectedAgeBandId.value = bandId;
//   persistAgeBand(bandId);
//   startGameSelect();
// }

function onStartClick() {
  playMouseClick();
  startGameSelect();
}

watch(
  () => [level.value, gameState.value],
  () => {
    showRegroupGuideModal.value = false;
  }
);

async function fetchLevelHistoriesFromServer() {
  const slug = gameSlug.value?.trim();
  levelHistoryLoadError.value = '';
  levelHistoryList.value = [];
  if (!slug || typeof window === 'undefined' || !window.axios?.get) {
    levelHistoryLoading.value = false;
    return;
  }
  levelHistoryLoading.value = true;
  try {
    const { data } = await window.axios.get(
      `/games/${encodeURIComponent(slug)}/histories`,
      {
        params: { level: String(level.value) },
      }
    );
    levelHistoryList.value = Array.isArray(data?.histories)
      ? data.histories
      : [];
  } catch (err) {
    levelHistoryList.value = [];
    if (typeof import.meta !== 'undefined' && import.meta.env?.DEV) {
      console.error('[MathLittleCat history] load failed:', err);
    }
    levelHistoryLoadError.value =
      err?.response?.data?.message ||
      'Không tải được lịch sử. Vui lòng thử lại.';
  } finally {
    levelHistoryLoading.value = false;
  }
}

const levelHistoryAttemptsCount = computed(() => levelHistoryList.value.length);

function formatAttemptTime(ts) {
  try {
    const d = new Date(ts);
    if (!Number.isFinite(d.getTime())) {
      return '';
    }
    const pad = /** @param {number} */ n => String(n).padStart(2, '0');
    const day = pad(d.getDate());
    const month = pad(d.getMonth() + 1);
    const year = d.getFullYear();
    const hours = pad(d.getHours());
    const minutes = pad(d.getMinutes());
    return `Date: ${day}/${month}/${year} ${hours}:${minutes}`;
  } catch {
    return '';
  }
}

function openLevelHistoryModal() {
  playMouseClick();
  showLevelHistoryModal.value = true;
  void fetchLevelHistoriesFromServer();
}

function closeLevelHistoryModal() {
  showLevelHistoryModal.value = false;
}

function onHistoryModalKeydown(e) {
  if (e.key === 'Escape') {
    closeLevelHistoryModal();
  }
}

watch(showLevelHistoryModal, visible => {
  if (typeof window === 'undefined') {
    return;
  }
  if (visible) {
    window.addEventListener('keydown', onHistoryModalKeydown);
  } else {
    window.removeEventListener('keydown', onHistoryModalKeydown);
  }
});

watch(gameState, () => {
  emitGlobalGameState();
});

let advanceTimerId = null;

/** Problem fingerprints already used in current play-through (same level session). Cleared when starting a level. */
let sessionProblemFingerprints = new Set();
/** Shuffled table drills for current round (length 20). */
const multiplicationSessionQueue = ref([]);
const divisionSessionQueue = ref([]);

function shuffleArray(items) {
  const copy = [...items];
  for (let i = copy.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [copy[i], copy[j]] = [copy[j], copy[i]];
  }
  return copy;
}

function buildMultiplicationSessionQueue(table) {
  const queue = [];
  for (let i = 1; i <= 10; i++) {
    queue.push({
      num1: table,
      num2: i,
      operator: '×',
      result: table * i,
      missingPart: 2,
    });
    queue.push({
      num1: i,
      num2: table,
      operator: '×',
      result: table * i,
      missingPart: 2,
    });
  }
  return shuffleArray(queue);
}

/** Grade-2 division: only dividends that divide evenly (no remainder). */
function buildDivisionSessionQueue(divisor) {
  const queue = [];
  for (let i = 1; i <= 10; i++) {
    const dividend = divisor * i;
    queue.push({
      num1: dividend,
      num2: divisor,
      operator: '÷',
      result: i,
      missingPart: 2,
    });
    queue.push({
      num1: dividend,
      num2: i,
      operator: '÷',
      result: divisor,
      missingPart: 2,
    });
  }
  return shuffleArray(queue);
}

function applyTableSessionProblem(item) {
  const { num1, num2, operator, result, missingPart } = item;
  const targetValue = result;
  const optionsSet = new Set([targetValue]);
  const rangeMin = Math.max(0, targetValue - 12);
  const rangeMax = Math.min(100, targetValue + 12);
  while (optionsSet.size < 6) {
    const distractor =
      Math.floor(Math.random() * (rangeMax - rangeMin + 1)) + rangeMin;
    if (distractor >= 0) {
      optionsSet.add(distractor);
    }
  }
  const options = Array.from(optionsSet).sort(() => Math.random() - 0.5);
  problem.value = {
    num1,
    num2,
    operator,
    result,
    missingPart,
    targetValue,
    options,
  };
  currentIcon.value = FUN_ICONS[Math.floor(Math.random() * FUN_ICONS.length)];
  currentColor.value =
    FUN_COLORS[Math.floor(Math.random() * FUN_COLORS.length)];
  userAnswer.value = '';
  feedback.value = null;
  clearAdvanceTimer();
  advanceTimerId = window.setTimeout(() => {
    advanceTimerId = null;
    speak(speechPromptForProblem(problem.value));
  }, 600);
}

function problemFingerprint(num1, num2, operator, missingPart) {
  return `${operator}:${num1}:${num2}:${missingPart}`;
}

function clearAdvanceTimer() {
  if (advanceTimerId !== null) {
    window.clearTimeout(advanceTimerId);
    advanceTimerId = null;
  }
}

function emitGlobalGameState() {
  if (typeof window === 'undefined') {
    return;
  }
  window.dispatchEvent(
    new CustomEvent(GAME_NAV_STATE_EVENT, {
      detail: { state: gameState.value },
    })
  );
}

function handleGlobalBackRequest() {
  if (gameState.value === 'LOBBY') {
    return;
  }

  if (gameState.value === 'LEVEL_SELECT') {
    clearAdvanceTimer();
    if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
      window.speechSynthesis.cancel();
    }
    gameState.value = 'LOBBY';
    return;
  }

  goToLevelMainScreen();
}

onMounted(() => {
  initGlobalAudioContext();
  // loadSavedAgeBand();
  try {
    /** Legacy client-only key — history is server-only now */
    window.localStorage?.removeItem?.(
      'MathLittleCat9LevelKinerGrade2_levelAttempts'
    );
  } catch {
    //
  }
  if ('speechSynthesis' in window) {
    window.speechSynthesis.getVoices();
  }
  if (typeof window !== 'undefined') {
    document.addEventListener('click', onDocumentClick);
    window.addEventListener('pointerdown', onDocumentPointerDownForLevelGuide);
    window.addEventListener('keydown', onLevelGuideKeydown);
    window.addEventListener(
      GAME_NAV_BACK_REQUEST_EVENT,
      handleGlobalBackRequest
    );
    window.addEventListener(GAME_NAV_STATE_REQUEST_EVENT, emitGlobalGameState);
    emitGlobalGameState();
  }
});

onBeforeUnmount(() => {
  clearAdvanceTimer();
  if (typeof window !== 'undefined') {
    document.removeEventListener('click', onDocumentClick);
    window.removeEventListener('keydown', onHistoryModalKeydown);
    window.removeEventListener(
      'pointerdown',
      onDocumentPointerDownForLevelGuide
    );
    window.removeEventListener('keydown', onLevelGuideKeydown);
    window.removeEventListener(
      GAME_NAV_BACK_REQUEST_EVENT,
      handleGlobalBackRequest
    );
    window.removeEventListener(
      GAME_NAV_STATE_REQUEST_EVENT,
      emitGlobalGameState
    );
  }
  if ('speechSynthesis' in window) {
    window.speechSynthesis.cancel();
  }
});

/**
 * @param {string} text
 * @param {{ onEnd?: () => void, fallbackMs?: number | null }} [options]
 * `onEnd` runs after this utterance finishes. `fallbackMs` ensures `onEnd`
 * still runs on older iOS WebKit where `onend` may never fire.
 */
function speak(text, options = {}) {
  const onEnd = typeof options.onEnd === 'function' ? options.onEnd : null;
  const fallbackMsRaw = options.fallbackMs;
  const fallbackMs = !onEnd
    ? null
    : fallbackMsRaw === null
      ? null
      : typeof fallbackMsRaw === 'number'
        ? fallbackMsRaw
        : 5000;

  let finished = false;
  let fallbackTimer = null;
  const finish = () => {
    if (!onEnd || finished) return;
    finished = true;
    if (fallbackTimer !== null) {
      clearTimeout(fallbackTimer);
      fallbackTimer = null;
    }
    onEnd();
  };
  if (typeof window === 'undefined' || !('speechSynthesis' in window)) {
    finish();
    return;
  }
  window.speechSynthesis.cancel();
  const utterance = new SpeechSynthesisUtterance(text);
  const voices = window.speechSynthesis.getVoices();
  const bestVoice =
    voices.find(v => v.lang === 'en-US' && v.name.includes('Google')) ||
    voices.find(v => v.lang === 'en-US' && v.name.includes('Natural')) ||
    voices.find(v => v.lang.startsWith('en-US')) ||
    voices.find(v => v.lang.startsWith('en'));
  if (bestVoice) {
    utterance.voice = bestVoice;
    utterance.lang = 'en-US';
  }
  utterance.rate = 0.7;
  utterance.pitch = 1;
  if (onEnd) {
    utterance.onend = finish;
    utterance.onerror = finish;
    if (fallbackMs !== null && fallbackMs > 0) {
      fallbackTimer = setTimeout(finish, fallbackMs);
    }
  }
  window.speechSynthesis.speak(utterance);
}

const CORRECT_MIN_VISIBLE_MS = 420;
const CORRECT_MAX_WAIT_MS = 880;
const WRONG_MAX_WAIT_MS = 900;

const ONES = [
  'zero',
  'one',
  'two',
  'three',
  'four',
  'five',
  'six',
  'seven',
  'eight',
  'nine',
];
const TEENS = [
  'ten',
  'eleven',
  'twelve',
  'thirteen',
  'fourteen',
  'fifteen',
  'sixteen',
  'seventeen',
  'eighteen',
  'nineteen',
];
const TENS = [
  '',
  '',
  'twenty',
  'thirty',
  'forty',
  'fifty',
  'sixty',
  'seventy',
  'eighty',
  'ninety',
];

/** Cardinal words for integers 0–999 (speech-friendly for kids). */
function numToEnglishWord(n) {
  const x = Number(n);
  if (!Number.isFinite(x)) {
    return String(n);
  }
  const rounded = Math.trunc(Math.abs(x));
  const neg = x < 0;
  let s = _numToEnglishWordNonNegative(rounded);
  if (neg && rounded !== 0) {
    s = `minus ${s}`;
  }
  return s;
}

function _numToEnglishWordNonNegative(n) {
  if (n < 10) {
    return ONES[n];
  }
  if (n < 20) {
    return TEENS[n - 10];
  }
  if (n < 100) {
    const t = Math.floor(n / 10);
    const o = n % 10;
    if (o === 0) {
      return TENS[t];
    }
    return `${TENS[t]} ${ONES[o]}`;
  }
  if (n < 1000) {
    const h = Math.floor(n / 100);
    const rest = n % 100;
    if (rest === 0) {
      return `${ONES[h]} hundred`;
    }
    return `${ONES[h]} hundred ${_numToEnglishWordNonNegative(rest)}`;
  }
  return String(n);
}

function capitalizeWord(w) {
  if (!w) {
    return '';
  }
  return w.charAt(0).toUpperCase() + w.slice(1);
}

/**
 * Natural English prompts for kindergarten-style math cues.
 * - Hidden first: "What plus two equals five?"
 * - Hidden second: "Two plus what equals five?"
 * - Result missing: "Two minus one equals?"
 */
function speechPromptForProblem(pr) {
  const { num1: n1, num2: n2, result: rs, operator, missingPart } = pr;
  const a = numToEnglishWord(n1);
  const b = numToEnglishWord(n2);
  const r = numToEnglishWord(rs);

  if (missingPart === 0) {
    return operator === '+'
      ? `What plus ${b} equals ${r}?`
      : `What minus ${b} equals ${r}?`;
  }
  if (missingPart === 1) {
    return operator === '+'
      ? `${capitalizeWord(a)} plus what equals ${r}?`
      : `${capitalizeWord(a)} minus what equals ${r}?`;
  }
  if (operator === '×') {
    return `${capitalizeWord(a)} times ${b} equals?`;
  }
  if (operator === '÷') {
    return `${capitalizeWord(a)} divided by ${b} equals?`;
  }
  return operator === '+'
    ? `${capitalizeWord(a)} plus ${b} equals?`
    : `${capitalizeWord(a)} minus ${b} equals?`;
}

function generateProblem(currentLevelKey) {
  const cfg = LEVEL_CONFIG[currentLevelKey];

  if (cfg.isReadingComprehension) {
    problem.value = null;
    return;
  }

  if (cfg.isQuantity) {
    problem.value = { isQuantity: true };
    return;
  }

  if (cfg.isTachGop) {
    problem.value = { isTachGop: true };
    return;
  }

  if (cfg.isMultiplication) {
    const item = multiplicationSessionQueue.value[questionCount.value];
    if (!item) {
      return;
    }
    applyTableSessionProblem(item);
    return;
  }

  if (cfg.isDivision) {
    const item = divisionSessionQueue.value[questionCount.value];
    if (!item) {
      return;
    }
    applyTableSessionProblem(item);
    return;
  }

  const {
    min,
    max,
    noRegrouping,
    regroupingOnly,
    hiddenOnly,
    resultOnly,
    forceOperator,
  } = cfg;

  let num1 = 0;
  let num2 = 0;
  let result = 0;
  let operator = '+';
  let missingPart = 0;

  const maxDedupPasses = 400;
  for (let pass = 0; pass < maxDedupPasses; pass++) {
    operator =
      forceOperator === '+' || forceOperator === '-'
        ? forceOperator
        : Math.random() > 0.5
          ? '+'
          : '-';
    let valid = false;
    let attempts = 0;
    while (!valid && attempts < 100) {
      attempts++;
      if (operator === '+') {
        result = Math.floor(Math.random() * (max - min + 1)) + min;
        num1 = Math.floor(Math.random() * (result - 1)) + 1;
        num2 = result - num1;
        if (noRegrouping) {
          valid = (num1 % 10) + (num2 % 10) < 10;
        } else if (regroupingOnly) {
          valid = (num1 % 10) + (num2 % 10) >= 10;
        } else {
          valid = true;
        }
      } else {
        num1 = Math.floor(Math.random() * (max - min + 1)) + min;
        num2 = Math.floor(Math.random() * (num1 - 1)) + 1;
        result = num1 - num2;
        if (noRegrouping) {
          valid = num1 % 10 >= num2 % 10;
        } else if (regroupingOnly) {
          valid = num1 % 10 < num2 % 10;
        } else {
          valid = true;
        }
      }
    }

    if (resultOnly) {
      missingPart = 2;
    } else if (hiddenOnly) {
      missingPart = Math.random() > 0.5 ? 0 : 1;
    } else {
      missingPart = Math.floor(Math.random() * 3);
    }

    const fp = problemFingerprint(num1, num2, operator, missingPart);
    if (!sessionProblemFingerprints.has(fp) || pass === maxDedupPasses - 1) {
      sessionProblemFingerprints.add(fp);
      break;
    }
  }

  const targetValue =
    missingPart === 0 ? num1 : missingPart === 1 ? num2 : result;

  const optionsSet = new Set([targetValue]);
  const offset = max > 20 ? 15 : 10;
  const rangeMin = Math.max(0, targetValue - offset);
  const rangeMax = targetValue + offset;
  while (optionsSet.size < 6) {
    const distractor =
      Math.floor(Math.random() * (rangeMax - rangeMin + 1)) + rangeMin;
    if (distractor >= 0 && distractor <= max + 10) {
      optionsSet.add(distractor);
    }
  }

  const options = Array.from(optionsSet).sort(() => Math.random() - 0.5);

  problem.value = {
    num1,
    num2,
    operator,
    result,
    missingPart,
    targetValue,
    options,
  };
  currentIcon.value = FUN_ICONS[Math.floor(Math.random() * FUN_ICONS.length)];
  currentColor.value =
    FUN_COLORS[Math.floor(Math.random() * FUN_COLORS.length)];
  userAnswer.value = '';
  feedback.value = null;

  const textToSpeak = speechPromptForProblem({
    num1,
    num2,
    operator,
    result,
    missingPart,
  });

  clearAdvanceTimer();
  advanceTimerId = window.setTimeout(() => {
    advanceTimerId = null;
    speak(textToSpeak);
  }, 600);
}

function repeatQuestion() {
  if (!problem.value) {
    return;
  }
  speak(speechPromptForProblem(problem.value));
}

async function fetchReadingQuestions(levelKey) {
  const slug = gameSlug.value?.trim();
  if (!slug || typeof window === 'undefined' || !window.axios?.get) {
    throw new Error('Không thể tải câu hỏi. Vui lòng đăng nhập và thử lại.');
  }

  const { data } = await window.axios.get(
    `/games/${encodeURIComponent(slug)}/reading-questions`,
    {
      params: {
        level_key: levelKey,
        limit: QUESTIONS_PER_SESSION,
      },
    }
  );

  const questions = Array.isArray(data?.questions) ? data.questions : [];
  if (questions.length === 0) {
    throw new Error(
      data?.message ||
        'Chưa có câu hỏi cho dạng bài này. Hãy chạy seeder trước.'
    );
  }

  return questions.map(normalizeReadingQuestion);
}

/** Use question_options from API as-is — no padding or extra distractors. */
function normalizeReadingQuestion(question) {
  const options = (Array.isArray(question?.options) ? question.options : [])
    .map((opt, index) => ({
      id: opt?.id ?? index,
      content: String(opt?.content ?? opt ?? '').trim(),
    }))
    .filter(opt => opt.content !== '');

  return {
    id: question.id,
    question_text: question.question_text,
    instruction: question.instruction,
    question_audio: question.question_audio ?? null,
    correct_answer: question.correct_answer,
    answer_type: question.answer_type ?? 'number',
    options,
  };
}

async function startLevel(selectedLevelKey) {
  showSettingsPanel.value = false;
  playMouseClick();
  clearAdvanceTimer();
  level.value = selectedLevelKey;
  sessionScore.value = 0;
  questionCount.value = 0;
  sessionProblemFingerprints.clear();
  multiplicationSessionQueue.value = [];
  divisionSessionQueue.value = [];
  resetRoundLog();
  readingQuestions.value = [];
  readingLoadError.value = '';

  const cfg = LEVEL_CONFIG[selectedLevelKey];
  const numLevel = Number(selectedLevelKey);
  if (cfg?.isMultiplication) {
    showHints.value = false;
    multiplicationSessionQueue.value = buildMultiplicationSessionQueue(
      cfg.table
    );
  } else if (cfg?.isDivision) {
    showHints.value = false;
    divisionSessionQueue.value = buildDivisionSessionQueue(cfg.table);
  } else {
    showHints.value =
      !isNaN(numLevel) && numLevel >= 7 ? false : hintGlobal.value;
  }

  if (LEVEL_CONFIG[selectedLevelKey]?.isReadingComprehension) {
    gameState.value = 'PLAYING';
    readingLoading.value = true;
    problem.value = null;

    try {
      readingQuestions.value = await fetchReadingQuestions(selectedLevelKey);
    } catch (err) {
      readingLoadError.value =
        err?.response?.data?.message ||
        err?.message ||
        'Không tải được câu hỏi.';
      readingQuestions.value = [];
    } finally {
      readingLoading.value = false;
    }
    return;
  }

  gameState.value = 'PLAYING';
  generateProblem(selectedLevelKey);
}

function startGameSelect() {
  clearAdvanceTimer();
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.cancel();
  }
  gameState.value = 'LEVEL_SELECT';
}

/** Từ màn Finished: làm vòng mới cùng level (danh sách câu random mới). */
function continueSameLevelNewRound() {
  if (isSavingServerHistory.value) {
    return;
  }
  if (showLevelHistoryModal.value) {
    closeLevelHistoryModal();
  }
  startLevel(level.value);
}

/** Về màn danh sách level (Pick Your Level). */
function goToLevelMainScreen() {
  playMouseClick();
  if (isSavingServerHistory.value) {
    return;
  }
  if (showLevelHistoryModal.value) {
    closeLevelHistoryModal();
  }
  readingQuestions.value = [];
  readingLoadError.value = '';
  readingLoading.value = false;
  problem.value = null;
  startGameSelect();
}

function drawMathCustom(ctx, canvas, cameraVideo, cameraEnabled) {
  drawMathCanvasFrame(ctx, canvas, cameraVideo, cameraEnabled, {
    levelName: LEVEL_CONFIG[level.value]?.name || 'Level ' + level.value,
    score: sessionScore.value,
    questionCount: questionCount.value,
    questionsPerSession: questionsPerSession.value,
    showHints: showHints.value,
    problem: problem.value,
    isReadingComprehension: LEVEL_CONFIG[level.value]?.isReadingComprehension,
    readingQuestion: readingQuestions.value[questionCount.value],
    isTachGop: LEVEL_CONFIG[level.value]?.isTachGop,
    isQuantity: LEVEL_CONFIG[level.value]?.isQuantity,
    userAnswer: userAnswer.value,
    feedback: feedback.value,
    feedbackEmoji: feedbackEmoji.value,
  });
}

function pickOption(opt) {
  userAnswer.value = String(opt);
  const n = parseInt(String(opt), 10);
  speak(Number.isFinite(n) ? numToEnglishWord(n) : String(opt));
}

function checkAnswer() {
  if (!problem.value || feedback.value) {
    return;
  }
  const numericAnswer = parseInt(userAnswer.value, 10);
  if (Number.isNaN(numericAnswer)) {
    return;
  }

  clearAdvanceTimer();

  /** Câu cuối / đủ X câu: trả lời đúng thì chờ đọc xong "Great job!" rồi mới sang màn Finished (không dùng timeout ngắn). */
  const isLastQuestionOfRound =
    questionCount.value + 1 >= questionsPerSession.value;

  if (numericAnswer === problem.value.targetValue) {
    feedback.value = 'CORRECT';
    sessionScore.value += 1;
    burstMathConfetti();
    const startedAt = performance.now();
    let advanced = false;

    const scheduleAdvance = () => {
      if (advanced) return;
      advanced = true;
      const elapsed = performance.now() - startedAt;
      const remain = Math.max(0, CORRECT_MIN_VISIBLE_MS - elapsed);
      advanceTimerId = window.setTimeout(() => {
        advanceTimerId = null;
        nextQuestion();
      }, remain);
    };

    // Hard cap: never freeze if speech onend doesn't fire (older iOS).
    advanceTimerId = window.setTimeout(() => {
      advanceTimerId = null;
      scheduleAdvance();
    }, CORRECT_MAX_WAIT_MS);

    speak('Great job!', {
      fallbackMs: CORRECT_MAX_WAIT_MS,
      onEnd: scheduleAdvance,
    });
  } else {
    feedback.value = 'WRONG';
    advanceTimerId = window.setTimeout(() => {
      advanceTimerId = null;
      nextQuestion();
    }, WRONG_MAX_WAIT_MS);
  }

  if (problem.value && feedback.value) {
    recordQuestionAttempt(problem.value, userAnswer.value, feedback.value);
  }
}

function handleTachGopCorrect() {
  sessionScore.value++;
  recordQuestionAttempt({ type: 'tachgop' }, 'correct', 'CORRECT');
}

function handleTachGopWrong() {
  recordQuestionAttempt({ type: 'tachgop' }, 'wrong', 'WRONG');
}

function handleTachGopNext() {
  questionCount.value++;
  if (questionCount.value >= questionsPerSession.value) {
    finalizeRoundVictoryScreenAndPersist();
  }
}

function handleQuantityCorrect() {
  sessionScore.value++;
  recordQuestionAttempt({ type: 'quantity' }, 'correct', 'CORRECT');
}

function handleQuantityWrong() {
  recordQuestionAttempt({ type: 'quantity' }, 'wrong', 'WRONG');
}

function handleQuantityNext() {
  questionCount.value++;
  if (questionCount.value >= questionsPerSession.value) {
    finalizeRoundVictoryScreenAndPersist();
  }
}

function handleReadingCorrect(snapshot) {
  sessionScore.value++;
  recordQuestionAttempt(snapshot, 'correct', 'CORRECT');
}

function handleReadingWrong(snapshot, userAnswerRaw) {
  recordQuestionAttempt(snapshot, userAnswerRaw ?? '', 'WRONG');
}

function handleReadingNext() {
  questionCount.value++;
  if (questionCount.value >= questionsPerSession.value) {
    finalizeRoundVictoryScreenAndPersist();
  }
}

function nextQuestion() {
  if (gameState.value !== 'PLAYING') {
    return;
  }

  /** Đủ X câu → Victory + lưu server */
  const isRoundComplete = questionCount.value + 1 >= questionsPerSession.value;
  if (isRoundComplete) {
    finalizeRoundVictoryScreenAndPersist();
    return;
  }

  questionCount.value += 1;
  feedback.value = null;
  generateProblem(level.value);
}

/** Victory + POST game history (server DB only). */
function finalizeRoundVictoryScreenAndPersist() {
  updateHallOfFameOnRoundEnd();
  gameState.value = 'SUMMARY';
  feedback.value = null;
  void persistServerRoundOnVictory();
}

async function persistServerRoundOnVictory() {
  const needServerSave = Boolean(gameSlug.value?.trim());
  if (needServerSave) {
    isSavingServerHistory.value = true;
  }
  try {
    await persistCompletedRoundIfReady({
      slug: gameSlug.value,
      level: level.value,
      questionsPerSession: questionsPerSession.value,
      sessionScore: sessionScore.value,
    });
  } finally {
    isSavingServerHistory.value = false;
  }
  if (showLevelHistoryModal.value && gameSlug.value?.trim()) {
    void fetchLevelHistoriesFromServer();
  }
  speak(`You  have  completed`);
}

const feedbackEmoji = computed(() =>
  mathFeedbackEmojiFromValue(feedback.value)
);

/** Cat mascot image height on level picker: smallest at L1 → largest at L9. */
function levelPickCatImageClasses(levelKey) {
  const i = parseInt(levelKey, 10) - 1;
  const tiers = [
    'h-[2.3rem] sm:h-[2.65rem]',
    'h-[2.55rem] sm:h-[2.9rem]',
    'h-[2.8rem] sm:h-[3.2rem]',
    'h-[3.1rem] sm:h-[3.5rem]',
    'h-[3.4rem] sm:h-[3.85rem]',
    'h-[3.75rem] sm:h-[4.2rem]',
    'h-[4.1rem] sm:h-[4.6rem]',
    'h-[4.5rem] sm:h-[5rem]',
    'h-[4.9rem] sm:h-[5.45rem]',
  ];
  return tiers[i >= 0 && i < 9 ? i : 0] ?? tiers[0];
}

function numBoxClasses(filled) {
  return [
    'flex items-center justify-center border-8 border-dashed border-blue-400 shadow-inner font-black rounded-[28px] sm:rounded-[40px] max-md:landscape:rounded-[24px]',
    'h-20 w-20 text-4xl sm:h-28 sm:w-28 sm:text-6xl md:h-40 md:w-40 md:text-8xl max-md:landscape:h-[4.25rem] max-md:landscape:w-[4.25rem] max-md:landscape:text-4xl',
    filled ? 'bg-white/60 text-blue-600' : 'bg-white/20 text-blue-300',
  ].join(' ');
}

function optionBtnClass(opt) {
  const s = String(opt);
  const sel = userAnswer.value === s;
  return [
    'flex h-12 w-full min-w-0 max-w-full items-center justify-center rounded-2xl border-[5px] bg-white px-0.5 text-lg font-black leading-none text-blue-800 shadow-lg transition-all hover:scale-[1.04] active:scale-95 sm:h-14 sm:rounded-[1.65rem] sm:text-2xl md:h-[3.75rem] md:rounded-[2rem] md:text-3xl md:border-[6px]',
    sel
      ? 'z-[1] scale-105 -translate-y-1 border-yellow-400 bg-yellow-50 shadow-[0_8px_0_rgb(234,179,8)] sm:scale-105'
      : 'border-blue-50 shadow-[0_6px_0_rgba(0,0,0,0.05)]',
  ].join(' ');
}
</script>

<style scoped>
.tm-bob {
  animation: tm-bob 2.8s ease-in-out infinite;
}

@keyframes tm-bob {
  0%,
  100% {
    transform: translateY(0);
  }

  50% {
    transform: translateY(-8px);
  }
}

@keyframes tm-counter-pop {
  from {
    transform: scale(0.5) rotate(-12deg);
    opacity: 0;
  }

  to {
    transform: scale(1) rotate(0);
    opacity: 1;
  }
}

.tm-counter-pop {
  animation: tm-counter-pop 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

.tm-fade-enter-active,
.tm-fade-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}

.tm-fade-enter-from,
.tm-fade-leave-to {
  opacity: 0;
  transform: scale(0.98);
}

.tm-pop-enter-active,
.tm-pop-leave-active {
  transition:
    opacity 0.22s ease,
    transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.tm-pop-enter-from,
.tm-pop-leave-to {
  opacity: 0;
  transform: scale(0.6);
}

/* Mobile-only: keep hints blocks + signs aligned, no horizontal scroll. */
@media (max-width: 639.98px) and (orientation: portrait) {
  .tm-hints-row {
    flex-direction: column;
    align-items: center;
    gap: 0.55rem;
    transform: none;
    transform-origin: center;
  }
}

@media (max-width: 639.98px) and (orientation: landscape) {
  .tm-hints-row {
    flex-wrap: nowrap;
    gap: 0.5rem;
    transform: scale(0.82);
    transform-origin: center;
  }
}

.tm-age-band-btn {
  box-shadow: 0 4px 0 var(--tm-age-shadow, rgb(202, 138, 4));
}

@media (min-width: 640px) {
  .tm-age-band-btn {
    box-shadow: 0 5px 0 var(--tm-age-shadow, rgb(202, 138, 4));
  }
}

.tm-grade-badge {
  display: flex;
  height: 2.875rem;
  width: 2.875rem;
  flex-shrink: 0;
  align-items: center;
  justify-content: center;
  border-radius: 1rem;
  border: 3px solid rgba(255, 255, 255, 0.72);
  background: linear-gradient(
    180deg,
    rgba(255, 255, 255, 0.38) 0%,
    rgba(255, 255, 255, 0.14) 100%
  );
  font-size: 1.65rem;
  font-weight: 900;
  font-variant-numeric: tabular-nums;
  line-height: 1;
  color: #fff;
  text-shadow: 0 2px 0 rgba(0, 0, 0, 0.14);
  box-shadow:
    inset 0 2px 0 rgba(255, 255, 255, 0.45),
    0 5px 0 rgba(0, 0, 0, 0.14);
}

@media (min-width: 640px) {
  .tm-grade-badge {
    height: 3.125rem;
    width: 3.125rem;
    font-size: 1.875rem;
  }
}

.tm-grade-badge--compact {
  height: 2.5rem;
  width: 2.5rem;
  border-radius: 0.875rem;
  border-width: 2px;
  font-size: 1.375rem;
}

@media (min-width: 640px) {
  .tm-grade-badge--compact {
    height: 2.875rem;
    width: 2.875rem;
    font-size: 1.625rem;
  }
}
</style>
