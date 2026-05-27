<script setup lang="ts">
import { services } from '@/data/landing'

const accentMap: Record<string, string> = {
  web: 'ctp-accent',
  mobile: 'ctp-flamingo',
}
</script>

<template>
  <section id="servicios" class="bg-ctp-base py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-ctp-accent text-ctp-accent"
      >
        {{ $t('sections.servicios.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6"
      >
        {{ $t('sections.servicios.title') }}
      </h2>
      <p class="text-ctp-subtext1 text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.servicios.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
      <div
        v-for="service in services"
        :key="service.id"
        class="p-6 sm:p-10 rounded-xl border border-ctp-surface0 bg-ctp-base hover:border-ctp-surface2 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 active:scale-[0.98] active:translate-y-0"
        :style="{ borderTopColor: `var(--${accentMap[service.icon] || 'ctp-accent'})`, borderTopWidth: '3px' }"
      >
        <div
          class="w-13 h-13 rounded-lg flex items-center justify-center mb-6"
          :class="service.icon === 'mobile' ? 'bg-ctp-flamingo/10' : 'bg-ctp-accent/10'"
        >
          <svg
            v-if="service.icon === 'web'"
            class="w-6 h-6 text-ctp-accent"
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
            class="w-6 h-6 text-ctp-flamingo"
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
        <p class="text-ctp-subtext1 mb-5 leading-relaxed">{{ $t('services.' + service.id + '.description') }}</p>
        <ul class="space-y-2">
          <li
            v-for="(bullet, index) in service.bullets"
            :key="index"
            class="text-ctp-subtext0 text-sm"
          >
            <span
              class="before:content-[''] before:w-1.5 before:h-1.5 before:rounded-full before:bg-ctp-accent before:inline-block before:mr-2"
            ></span>
            {{ $t('services.' + service.id + '.bullet.' + index) }}
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>