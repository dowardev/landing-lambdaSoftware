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
</script>

<template>
  <section id="planes" class="scroll-mt-[var(--nav-height)] bg-brand-bg-soft py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-brand-primary text-brand-primary"
      >
        {{ $t('sections.planes.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6"
      >
        {{ $t('sections.planes.title') }}
      </h2>
      <p class="text-brand-text-muted text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.planes.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto items-stretch">
      <!-- Plan 3: Landing Express -->
      <div
        class="p-6 sm:p-8 rounded-xl border border-brand-border bg-brand-card shadow-sm transition duration-300 flex flex-col relative"
      >
        <div
          class="absolute -top-3 left-1/2 -translate-x-1/2 bg-brand-primary text-white text-xs font-semibold px-4 py-1 rounded-full"
        >
          {{ $t('planes.plan3.badge') }}
        </div>
        <span class="text-brand-primary text-xs font-semibold uppercase tracking-wider mt-2">EXPRESS</span>
        <h3
          class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl mt-3"
        >
          {{ $t('planes.plan3.name') }}
        </h3>
        <div class="mt-4">
          <span class="text-3xl sm:text-4xl font-bold tabular-nums">{{ $t('planes.plan3.price') }}</span>
          <span class="text-brand-text-secondary text-sm">{{ $t('planes.plan3.per') }}</span>
        </div>
        <span class="bg-brand-bg text-sm text-brand-text-secondary font-medium rounded-lg px-4 py-2 mt-4">
          {{ $t('planes.plan3.tagline') }}
        </span>
        <ul class="mt-6 space-y-3 flex-1">
          <li
            v-for="i in 6"
            :key="'plan3-f-' + (i - 1)"
            class="flex items-start gap-3 text-sm"
          >
            <svg
              class="w-5 h-5 text-brand-primary shrink-0 mt-0.5"
              aria-hidden="true"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="3"
            >
              <polyline points="20 6 9 17 4 12" />
            </svg>
            {{ $t('planes.plan3.feature.' + (i - 1)) }}
          </li>
        </ul>
        <div class="mt-6 pt-4 border-t border-brand-border">
          <p class="text-xs text-brand-text-secondary">
            <span class="font-semibold text-brand-text">{{ $t('planes.plan3.ideal') }}</span>
          </p>
        </div>
        <a
          href="#contacto"
          class="mt-6 inline-flex items-center justify-center border border-brand-primary text-brand-primary hover:bg-brand-primary hover:text-white dark:hover:bg-brand-border-strong dark:hover:text-brand-text rounded-lg px-6 py-3 text-sm font-medium transition duration-300"
        >
          {{ $t('planes.plan3.cta') }}
          <svg
            class="w-4 h-4 ml-2"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
          </svg>
        </a>
      </div>

      <!-- Plan 1: Continuidad Digital -->
      <div
        class="p-6 sm:p-8 rounded-xl border border-brand-border bg-brand-card shadow-sm transition duration-300 flex flex-col"
      >
        <span class="text-brand-primary text-xs font-semibold uppercase tracking-wider">PLAN 1</span>
        <h3
          class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl mt-3"
        >
          {{ $t('planes.plan1.name') }}
        </h3>
        <div class="mt-4">
          <span class="text-3xl sm:text-4xl font-bold tabular-nums">{{ $t('planes.plan1.price') }}</span>
          <span class="text-brand-text-secondary text-sm">{{ $t('planes.plan1.per') }}</span>
        </div>
        <span class="bg-brand-bg text-sm text-brand-text-secondary font-medium rounded-lg px-4 py-2 mt-4">
          {{ $t('planes.plan1.tagline') }}
        </span>
        <ul class="mt-6 space-y-3 flex-1">
          <li
            v-for="i in 6"
            :key="'plan1-f-' + (i - 1)"
            class="flex items-start gap-3 text-sm"
          >
            <svg
              class="w-5 h-5 text-brand-primary shrink-0 mt-0.5"
              aria-hidden="true"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="3"
            >
              <polyline points="20 6 9 17 4 12" />
            </svg>
            {{ $t('planes.plan1.feature.' + (i - 1)) }}
          </li>
        </ul>
        <div class="mt-6 pt-4 border-t border-brand-border">
          <p class="text-xs text-brand-text-secondary">
            <span class="font-semibold text-brand-text">{{ $t('planes.plan1.ideal') }}</span>
          </p>
        </div>
        <a
          href="#contacto"
          class="mt-6 inline-flex items-center justify-center border border-brand-primary text-brand-primary hover:bg-brand-primary hover:text-white dark:hover:bg-brand-border-strong dark:hover:text-brand-text rounded-lg px-6 py-3 text-sm font-medium transition duration-300"
        >
          {{ $t('planes.plan1.cta') }}
          <svg
            class="w-4 h-4 ml-2"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
          </svg>
        </a>
      </div>

      <!-- Plan 2: Evolución de Producto (highlighted) -->
      <div
        class="p-6 sm:p-8 rounded-xl border-brand-violet border-2 shadow-lg transition duration-300 flex flex-col relative bg-brand-card"
      >
        <div
          class="absolute -top-3 left-1/2 -translate-x-1/2 bg-brand-violet text-white dark:bg-brand-border-strong dark:text-brand-violet text-xs font-semibold px-4 py-1 rounded-full"
        >
          {{ $t('planes.plan2.badge') }}
        </div>
        <span class="text-brand-primary text-xs font-semibold uppercase tracking-wider mt-2">PLAN 2</span>
        <h3
          class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl mt-3"
        >
          {{ $t('planes.plan2.name') }}
        </h3>
        <div class="mt-4">
          <span class="text-3xl sm:text-4xl font-bold tabular-nums">{{ $t('planes.plan2.price') }}</span>
          <span class="text-brand-text-secondary text-sm">{{ $t('planes.plan2.per') }}</span>
        </div>
        <span class="bg-brand-violet/10 text-brand-violet text-sm font-medium rounded-lg px-4 py-2 mt-4">
          {{ $t('planes.plan2.tagline') }}
        </span>
        <ul class="mt-6 space-y-3 flex-1">
          <li
            v-for="i in 8"
            :key="'plan2-f-' + (i - 1)"
            class="flex items-start gap-3 text-sm"
          >
            <svg
              class="w-5 h-5 text-brand-primary shrink-0 mt-0.5"
              aria-hidden="true"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="3"
            >
              <polyline points="20 6 9 17 4 12" />
            </svg>
            {{ $t('planes.plan2.feature.' + (i - 1)) }}
          </li>
        </ul>
        <div class="mt-6 pt-4 border-t border-brand-border">
          <p class="text-xs text-brand-text-secondary">
            <span class="font-semibold text-brand-text">{{ $t('planes.plan2.ideal') }}</span>
          </p>
        </div>
        <a
          href="#contacto"
          class="mt-6 inline-flex items-center justify-center brand-gradient text-white glow-accent rounded-lg px-6 py-3 text-sm font-medium transition duration-300 shadow-lg"
        >
          {{ $t('planes.plan2.cta') }}
          <svg
            class="w-4 h-4 ml-2"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
          </svg>
        </a>
      </div>
    </div>

    <p class="text-center text-brand-text-secondary text-xs sm:text-sm mt-8 reveal max-w-4xl mx-auto leading-relaxed">
      {{ $t('planes.addon') }}
    </p>

    <p class="text-center text-brand-text-secondary text-sm mt-12 reveal max-w-4xl mx-auto">
      {{ $t('planes.footer') }}
    </p>
  </section>
</template>
