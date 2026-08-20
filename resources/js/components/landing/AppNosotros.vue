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
import IsoVortinext from '@/components/icons/IsoVortinext.vue'
</script>

<template>
  <section id="nosotros" class="scroll-mt-[var(--nav-height)] bg-brand-bg-soft py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-brand-violet text-brand-violet"
      >
        {{ $t('sections.nosotros.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6 mb-4"
      >
        {{ $t('sections.nosotros.title') }}
      </h2>
      <p class="text-brand-text-muted text-lg max-w-xl mx-auto">
        {{ $t('sections.nosotros.subtitle') }}
      </p>
    </div>

    <div class="flex flex-col md:flex-row gap-8 md:gap-12 items-start max-w-4xl mx-auto">
      <div class="w-12 h-12 md:w-14 md:h-14 rounded-2xl bg-brand-violet/10 flex items-center justify-center shrink-0 mt-1">
        <IsoVortinext :size="24" />
      </div>

      <div class="text-brand-text-muted space-y-5">
        <div class="pl-4 border-l-3 border-l-brand-violet">
          <p class="leading-loose italic text-brand-text">
            {{ $t('nosotros.p1') }}
          </p>
        </div>
        <p class="leading-loose">
          {{ $t('nosotros.p2') }}
        </p>
        <p class="leading-loose">
          {{ $t('nosotros.p3') }}
        </p>
        <div class="flex flex-wrap gap-3 pt-2">
          <span class="text-xs text-brand-text-secondary border border-brand-border px-3 py-1 rounded-full">
            {{ $t('nosotros.tagline') }}
          </span>
        </div>
      </div>
    </div>
  </section>
</template>