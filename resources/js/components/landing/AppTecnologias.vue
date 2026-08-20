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
import { technologies } from '@/data/landing'
</script>

<template>
  <section id="stack" class="scroll-mt-[var(--nav-height)] bg-brand-bg py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-brand-primary text-brand-primary"
      >
        {{ $t('sections.stack.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6 mb-4"
      >
        {{ $t('sections.stack.title') }}
      </h2>
      <p class="text-brand-text-muted text-lg max-w-xl mx-auto">
        {{ $t('sections.stack.subtitle') }}
      </p>
    </div>

    <div
      class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 max-w-6xl mx-auto"
    >
      <div
        v-for="tech in technologies"
        :key="tech.id"
        class="group flex flex-col items-center gap-3 p-6 rounded-lg border border-brand-border bg-brand-card hover:border-brand-primary hover:bg-brand-primary/10 transition duration-300"
      >
        <svg
          aria-hidden="true"
          viewBox="0 0 24 24"
          class="w-10 h-10 fill-brand-text-muted grayscale opacity-60 group-hover:fill-brand-primary group-hover:grayscale-0 group-hover:opacity-100 transition duration-300"
        >
          <path :d="tech.svgPath" />
        </svg>
        <span class="text-brand-text-muted text-sm text-center font-medium group-hover:text-brand-primary transition-colors">{{ $t('tech.' + tech.id + '.name') }}</span>
      </div>
    </div>
  </section>
</template>