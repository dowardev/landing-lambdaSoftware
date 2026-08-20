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
import { useScrollTo } from '@/composables/useScrollTo'

const { scrollTo } = useScrollTo()

function isModifierClick(event: MouseEvent) {
  return event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
}
</script>

<template>
  <section id="hero" class="scroll-mt-[var(--nav-height)] min-h-[calc(100vh-var(--nav-height))] min-h-[calc(100dvh-var(--nav-height))] flex items-center justify-center py-8 sm:py-12 md:py-16 lg:py-32 px-4 sm:px-8 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid pointer-events-none"></div>
    <div class="absolute inset-0 bg-glow pointer-events-none"></div>
    <div class="absolute inset-0 bg-aurora pointer-events-none"></div>

    <div class="max-w-5xl text-center relative z-10">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-brand-border bg-brand-bg/50 mb-4 sm:mb-8 anim-fade-up anim-delay-0">
        <IsoVortinext :size="18" class="shrink-0" />
        <span class="text-brand-text-secondary text-sm">{{ $t('hero.badge') }}</span>
      </div>

      <h1 class="font-[family-name:var(--font-heading)] text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold tracking-tight mb-4 sm:mb-6 text-brand-text anim-fade-up anim-delay-1 text-balance">
        {{ $t('hero.title') }}<br />
        <span class="brand-gradient-text">{{ $t('hero.title_accent') }}</span>
      </h1>

      <p class="text-base sm:text-lg md:text-xl text-brand-text-muted max-w-2xl mx-auto mb-6 sm:mb-10 anim-fade-up anim-delay-2">
        {{ $t('hero.subtitle') }}
      </p>

      <div class="flex flex-wrap justify-center gap-4 anim-fade-up anim-delay-3">
        <a
          href="#contacto"
          class="brand-gradient text-white rounded-lg px-7 py-3.5 hover:-translate-y-0.5 hover:shadow-lg glow-accent transition"
          @click="(e: MouseEvent) => { if (!isModifierClick(e)) { e.preventDefault(); scrollTo({ href: '#contacto' }) } }"
        >
          {{ $t('hero.cta_primary') }}
        </a>
        <a
          href="#portafolio"
          class="border border-brand-border-faint text-brand-text hover:border-brand-primary hover:text-brand-primary rounded-lg px-7 py-3.5 transition"
          @click="(e: MouseEvent) => { if (!isModifierClick(e)) { e.preventDefault(); scrollTo({ href: '#portafolio' }) } }"
        >
          {{ $t('hero.cta_secondary') }}
        </a>
      </div>
    </div>
  </section>
</template>

<style scoped>
.bg-grid {
  background-image:
  linear-gradient(var(--color-brand-grid) 1px, transparent 1px),
  linear-gradient(90deg, var(--color-brand-grid) 1px, transparent 1px);
  background-size: 60px 60px;
  opacity: 0.15;
  mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 30%, transparent 100%);
  -webkit-mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 30%, transparent 100%);
}

.bg-glow {
  background: radial-gradient(ellipse 80% 60% at 50% 40%, var(--color-brand-primary) 0%, transparent 70%);
  opacity: 0.05;
  animation: pulse-glow 4s ease-in-out infinite;
}

.anim-fade-up {
  animation: fadeInUp 0.6s both;
}

.anim-delay-0 {
  animation-delay: 0s;
}

.anim-delay-1 {
  animation-delay: 0.15s;
}

.anim-delay-2 {
  animation-delay: 0.3s;
}

.anim-delay-3 {
  animation-delay: 0.45s;
}
</style>