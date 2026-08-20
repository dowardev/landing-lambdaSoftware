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
import { services } from '@/data/landing'
</script>

<template>
  <section id="servicios" class="scroll-mt-[var(--nav-height)] bg-brand-bg py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-brand-primary text-brand-primary"
      >
        {{ $t('sections.servicios.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6"
      >
        {{ $t('sections.servicios.title') }}
      </h2>
      <p class="text-brand-text-muted text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.servicios.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
      <div
        v-for="service in services"
        :key="service.id"
        class="p-6 sm:p-10 rounded-xl border border-brand-border bg-brand-bg-soft hover:border-brand-primary transition duration-300"
      >
        <div
          class="w-13 h-13 rounded-lg bg-brand-primary/10 flex items-center justify-center mb-6"
        >
          <svg
            v-if="service.icon === 'web'"
            class="w-6 h-6 text-brand-primary"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"
            />
          </svg>
          <svg
            v-else-if="service.icon === 'mobile'"
            class="w-6 h-6 text-brand-primary"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"
            />
          </svg>
        </div>
        <h3
          class="font-[family-name:var(--font-heading)] text-xl font-semibold mb-3"
        >
          {{ $t('services.' + service.id + '.title') }}
        </h3>
        <p class="text-brand-text-muted mb-5 leading-relaxed">{{ $t('services.' + service.id + '.description') }}</p>
        <ul class="space-y-2">
          <li
            v-for="(bullet, index) in service.bullets"
            :key="bullet"
            class="text-brand-text-secondary text-sm"
          >
            <span
              class="before:content-[''] before:w-1.5 before:h-1.5 before:rounded-full before:bg-brand-primary before:inline-block before:mr-2"
            ></span>
            {{ $t('services.' + service.id + '.bullet.' + index) }}
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>