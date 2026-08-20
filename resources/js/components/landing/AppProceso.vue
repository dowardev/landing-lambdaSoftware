<!--
  Vortinext Labs — Landing website
  Copyright (C) 2026 Vortinext Labs

  This program is free software: you can redistribute it and/or modify
  it under the terms of the GNU General Public License as published by
  the Free Software Foundation, either version 3 of the License, or
  (at your option) any later version.

  This program is distributed in the hope that it will be useful,
  but WITHOUT ANY WARRANTY; without even the implied warranty of
  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
  GNU General Public License for more details.

  You should have received a copy of the GNU General Public License
  along with this program.  If not, see <https://www.gnu.org/licenses/>.
-->

<script setup lang="ts">
import { processSteps } from '@/data/landing'
</script>

<template>
  <section id="proceso" class="scroll-mt-[var(--nav-height)] bg-brand-bg py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-brand-primary text-brand-primary">
        {{ $t('sections.proceso.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6"
      >
        {{ $t('sections.proceso.title') }}
      </h2>
      <p class="text-brand-text-muted text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.proceso.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 md:gap-8 lg:flex lg:flex-row lg:justify-center lg:gap-8 max-w-5xl mx-auto">
      <div
        v-for="(step, index) in processSteps"
        :key="step.id"
        class="flex flex-col items-center text-center relative lg:max-w-[200px]"
      >
        <div class="w-14 h-14 rounded-full border-2 border-brand-primary bg-brand-bg flex items-center justify-center shrink-0 z-10 mb-5 transition-transform duration-300 hover:scale-110">
          <span class="text-brand-primary font-bold text-sm">{{ String(index + 1).padStart(2, '0') }}</span>
        </div>

        <div v-if="index < processSteps.length - 1" class="hidden lg:block absolute top-7 left-[calc(50%+1.75rem)] right-[calc(-50%-1.75rem)] h-1 bg-gradient-to-r from-brand-primary to-brand-violet/40 rounded-full" />

        <h3 class="font-[family-name:var(--font-heading)] font-semibold text-lg mb-2">
          {{ $t('process.' + step.id + '.title') }}
        </h3>
        <p class="text-brand-text-secondary text-sm leading-relaxed">
          {{ $t('process.' + step.id + '.description') }}
        </p>
      </div>
    </div>
  </section>
</template>