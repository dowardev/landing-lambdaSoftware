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
import { ref, computed } from 'vue'
import { testimonials } from '@/data/landing'

const showAll = ref(false)

const displayedTestimonials = computed(() => {
  return showAll.value ? testimonials : testimonials.slice(0, 3)
})
</script>

<template>
  <section id="testimonios" class="scroll-mt-[var(--nav-height)] bg-brand-bg py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-brand-primary text-brand-primary"
      >
        {{ $t('sections.testimonios.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-4 text-brand-text"
      >
        {{ $t('sections.testimonios.title') }}
      </h2>
      <p class="text-brand-text-muted text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.testimonios.subtitle') }}
      </p>
    </div>

    <div
      class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto"
    >
      <div
        v-for="testimonial in displayedTestimonials"
        :key="testimonial.id"
        class="p-6 sm:p-10 rounded-xl border border-brand-border bg-brand-bg-soft shadow-sm hover:border-brand-primary transition duration-300"
      >
        <div class="flex items-center gap-1 mb-3">
          <svg
            v-for="star in 5"
            :key="star"
            class="w-4 h-4 text-brand-primary"
            aria-hidden="true"
            fill="currentColor"
            viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
            />
          </svg>
          <span class="text-brand-primary text-sm font-medium ml-2">
            {{ testimonial.rating.toFixed(1) }}
          </span>
        </div>

        <blockquote class="relative pl-6 italic text-brand-text text-base mb-5 leading-relaxed">
          <svg
            class="absolute left-0 top-0 text-brand-primary/40 w-6 h-6"
            aria-hidden="true"
            fill="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V21z"
            />
            <path
              d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"
            />
          </svg>
          {{ $t('testimonials.' + testimonial.id + '.quote') }}
        </blockquote>

        <div class="flex flex-col gap-2">
          <a
            v-if="testimonial.url"
            :href="testimonial.url"
            target="_blank"
            rel="noopener"
            class="text-brand-text font-semibold underline decoration-dotted decoration-brand-primary/50 hover:text-brand-primary hover:decoration-solid transition-colors cursor-pointer"
          >
            <span>{{ $t('testimonials.' + testimonial.id + '.client') }}</span>
          </a>
          <span v-else class="text-brand-text font-semibold">{{ $t('testimonials.' + testimonial.id + '.client') }}</span>
          <span v-if="testimonial.url" class="flex items-center gap-1 text-brand-primary text-sm">
            <svg
              aria-hidden="true"
              xmlns="http://www.w3.org/2000/svg"
              width="12"
              height="12"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
              <polyline points="22 4 12 14.01 9 11.01" />
            </svg>
            {{ $t('testimonials.cliente_verificado') }} {{ testimonial.source === 'upwork' ? 'Upwork' : 'Workana' }}
          </span>
          <span v-else class="flex items-center gap-1 text-brand-primary text-sm">
            <svg
              aria-hidden="true"
              xmlns="http://www.w3.org/2000/svg"
              width="12"
              height="12"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
              <polyline points="22 4 12 14.01 9 11.01" />
            </svg>
            {{ $t('testimonials.verificado') }}
          </span>
        </div>
      </div>
    </div>

    <div class="mt-12 text-center">
      <button
        type="button"
        v-if="!showAll"
        @click="showAll = true"
        class="px-6 py-3 rounded-lg border border-brand-primary text-brand-primary hover:bg-brand-primary hover:text-white dark:hover:bg-brand-border-strong dark:hover:text-brand-text transition-colors"
      >
        {{ $t('testimonials.ver_todos') }}
      </button>
      <button
        type="button"
        v-else
        @click="showAll = false"
        class="px-6 py-3 rounded-lg border border-brand-primary text-brand-primary hover:bg-brand-primary hover:text-white dark:hover:bg-brand-border-strong dark:hover:text-brand-text transition-colors"
      >
        {{ $t('testimonials.ver_menos') }}
      </button>
    </div>
  </section>
</template>