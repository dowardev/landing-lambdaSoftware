<script setup lang="ts">
import { processSteps } from '@/data/landing'
</script>

<template>
  <section id="proceso" class="bg-ctp-base py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-ctp-accent text-ctp-accent">
        {{ $t('sections.proceso.badge') }}
      </span>
      <h2         class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6">
        {{ $t('sections.proceso.title') }}
      </h2>
      <p class="text-ctp-subtext1 text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.proceso.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 md:gap-8 lg:flex lg:flex-row lg:justify-center lg:gap-8 max-w-5xl mx-auto">
      <div
        v-for="(step, index) in processSteps"
        :key="step.id"
        class="flex flex-col items-center text-center relative lg:max-w-[200px]"
      >
        <div class="w-14 h-14 rounded-full border-2 border-ctp-accent bg-ctp-accent/10 flex items-center justify-center shrink-0 z-10 mb-5">
          <div class="w-6 h-6 text-ctp-accent">
            <svg v-if="step.icon === 'discovery'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <svg v-else-if="step.icon === 'design'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 18.75V8.25a2.25 2.25 0 012.25-2.25H13" />
            </svg>
            <svg v-else-if="step.icon === 'code'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
            </svg>
            <svg v-else-if="step.icon === 'rocket'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
            </svg>
          </div>
        </div>

        <div v-if="index < processSteps.length - 1" class="hidden lg:block absolute top-7 left-[calc(50%+1.75rem)] right-[calc(-50%-1.75rem)] h-0.5 bg-ctp-surface1" />

        <h3 class="font-[family-name:var(--font-heading)] font-semibold text-lg mb-2">
          {{ $t('process.' + step.id + '.title') }}
        </h3>
        <p class="text-ctp-subtext0 text-sm leading-relaxed">
          {{ $t('process.' + step.id + '.description') }}
        </p>
      </div>
    </div>
  </section>
</template>