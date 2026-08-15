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
import { portfolio } from '@/data/landing'
</script>

<template>
  <section id="portafolio" class="bg-brand-bg-soft py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-brand-primary text-brand-primary">
        {{ $t('sections.portafolio.badge') }}
      </span>
      <h2         class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6">
        {{ $t('sections.portafolio.title') }}
      </h2>
      <p class="text-brand-text-muted text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.portafolio.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
      <div
        v-for="item in portfolio"
        :key="item.id"
        class="p-6 sm:p-8 rounded-xl border border-brand-border bg-brand-card shadow-sm hover:border-brand-primary hover:-translate-y-1 hover:shadow-accent transition-all duration-300 active:scale-[0.98] active:translate-y-0"
      >
        <div class="flex items-start gap-4 mb-4">
          <div class="w-10 h-10 rounded-lg bg-brand-primary/10 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-brand-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002 7.5v14.25a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 21V12a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="text-brand-text-secondary text-xs uppercase tracking-wider">
              {{ $t('portfolio.' + item.id + '.client') }}
            </span>
            <h3 class="font-[family-name:var(--font-heading)] font-semibold text-lg">
              {{ $t('portfolio.' + item.id + '.title') }}
            </h3>
          </div>
        </div>

        <p class="text-brand-text-muted text-sm mb-5 leading-relaxed">
          {{ $t('portfolio.' + item.id + '.description') }}
        </p>

        <div class="flex flex-wrap gap-2 mb-4">
          <span
            v-for="tech in item.technologies"
            :key="tech"
            class="px-2 py-1 text-xs rounded-full bg-brand-border/50 text-brand-text-secondary"
          >
            {{ tech }}
          </span>
        </div>

        <div v-if="item.result" class="text-brand-violet text-sm mb-4">
          {{ $t('portfolio.' + item.id + '.result') }}
        </div>

        <a
          v-if="item.link"
          :href="item.link"
          target="_blank"
          rel="noopener noreferrer"
          class="text-brand-primary text-sm hover:text-brand-primary-hover hover:underline cursor-pointer transition-colors"
        >
          {{ $t('portfolio.ver_proyecto') }}
        </a>
      </div>
    </div>
  </section>
</template>