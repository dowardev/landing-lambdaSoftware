<script setup lang="ts">
</script>

<template>
  <section id="planes" class="bg-ctp-mantle py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-ctp-accent text-ctp-accent"
      >
        {{ $t('sections.planes.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6"
      >
        {{ $t('sections.planes.title') }}
      </h2>
      <p class="text-ctp-subtext1 text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.planes.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto items-stretch">
      <!-- Plan 1: Continuidad Digital -->
      <div
        class="p-6 sm:p-8 rounded-xl border border-ctp-surface0 bg-ctp-base shadow-sm hover:-translate-y-1 hover:shadow-lg transition-all duration-300 flex flex-col"
      >
        <span class="text-ctp-accent text-xs font-semibold uppercase tracking-wider">PLAN 1</span>
        <h3
          class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl mt-3"
        >
          {{ $t('planes.plan1.name') }}
        </h3>
        <div class="mt-4">
          <span class="text-3xl sm:text-4xl font-bold">{{ $t('planes.plan1.price') }}</span>
          <span class="text-ctp-subtext0 text-sm">{{ $t('planes.plan1.per') }}</span>
        </div>
        <span class="bg-ctp-mantle text-sm text-ctp-subtext0 font-medium rounded-lg px-4 py-2 mt-4">
          {{ $t('planes.plan1.tagline') }}
        </span>
        <ul class="mt-6 space-y-3 flex-1">
          <li
            v-for="i in 6"
            :key="'plan1-f-' + (i - 1)"
            class="flex items-start gap-3 text-sm"
          >
            <svg
              class="w-5 h-5 text-ctp-accent shrink-0 mt-0.5"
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
        <div class="mt-6 pt-4 border-t border-ctp-surface0">
          <p class="text-xs text-ctp-subtext0">
            <span class="font-semibold text-ctp-text">{{ $t('planes.plan1.ideal') }}</span>
          </p>
        </div>
        <a
          href="#contacto"
          class="mt-6 inline-flex items-center justify-center border border-ctp-accent text-ctp-accent hover:bg-ctp-accent hover:text-white rounded-lg px-6 py-3 text-sm font-medium transition-all duration-300"
        >
          {{ $t('planes.plan1.cta') }}
          <svg
            class="w-4 h-4 ml-2"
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
        class="p-6 sm:p-8 rounded-xl border-ctp-accent border-2 shadow-lg md:scale-105 hover:shadow-xl transition-all duration-300 flex flex-col relative bg-ctp-base"
      >
        <div
          class="absolute -top-3 left-1/2 -translate-x-1/2 bg-ctp-accent text-white text-xs font-semibold px-4 py-1 rounded-full whitespace-nowrap"
        >
          {{ $t('planes.plan2.badge') }}
        </div>
        <span class="text-ctp-accent text-xs font-semibold uppercase tracking-wider mt-2">PLAN 2</span>
        <h3
          class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl mt-3"
        >
          {{ $t('planes.plan2.name') }}
        </h3>
        <div class="mt-4">
          <span class="text-3xl sm:text-4xl font-bold">{{ $t('planes.plan2.price') }}</span>
          <span class="text-ctp-subtext0 text-sm">{{ $t('planes.plan2.per') }}</span>
        </div>
        <span class="bg-ctp-accent/10 text-ctp-accent text-sm font-medium rounded-lg px-4 py-2 mt-4">
          {{ $t('planes.plan2.tagline') }}
        </span>
        <ul class="mt-6 space-y-3 flex-1">
          <li
            v-for="i in 8"
            :key="'plan2-f-' + (i - 1)"
            class="flex items-start gap-3 text-sm"
          >
            <svg
              class="w-5 h-5 text-ctp-accent shrink-0 mt-0.5"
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
        <div class="mt-6 pt-4 border-t border-ctp-surface0">
          <p class="text-xs text-ctp-subtext0">
            <span class="font-semibold text-ctp-text">{{ $t('planes.plan2.ideal') }}</span>
          </p>
        </div>
        <a
          href="#contacto"
          class="mt-6 inline-flex items-center justify-center bg-ctp-accent text-white hover:bg-ctp-accent-hover shadow-lg shadow-ctp-accent/30 rounded-lg px-6 py-3 text-sm font-medium transition-all duration-300"
        >
          {{ $t('planes.plan2.cta') }}
          <svg
            class="w-4 h-4 ml-2"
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

    <p class="text-center text-ctp-subtext0 text-sm mt-12 reveal">
      {{ $t('planes.footer') }}
    </p>
  </section>
</template>
