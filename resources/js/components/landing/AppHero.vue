<script setup lang="ts">
import IsoVortinext from '@/components/icons/IsoVortinext.vue'
import { useScrollTo } from '@/composables/useScrollTo'

const { scrollTo } = useScrollTo()
</script>

<template>
  <section id="hero" class="scroll-mt-14 min-h-[calc(100vh-3.5rem)] min-h-[calc(100dvh-3.5rem)] flex items-center justify-center py-8 sm:py-12 md:py-16 lg:py-32 px-4 sm:px-8 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid pointer-events-none"></div>
    <div class="absolute inset-0 bg-glow pointer-events-none"></div>
    <div class="absolute inset-0 bg-aurora pointer-events-none"></div>

    <div class="max-w-5xl text-center relative z-10">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-ctp-surface0 bg-ctp-base/50 mb-4 sm:mb-8" style="animation:fadeInUp 0.6s both;">
        <IsoVortinext :size="18" class="shrink-0" />
        <span class="text-ctp-subtext0 text-sm">{{ $t('hero.badge') }}</span>
      </div>

      <h1 class="font-[family-name:var(--font-heading)] text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold tracking-tight mb-4 sm:mb-6 text-ctp-text" style="animation:fadeInUp 0.6s both;animation-delay:0.15s;">
        {{ $t('hero.title') }}<br />
        <span class="brand-gradient-text">{{ $t('hero.title_accent') }}</span>
      </h1>

      <p class="text-base sm:text-lg md:text-xl text-ctp-subtext1 max-w-2xl mx-auto mb-6 sm:mb-10" style="animation:fadeInUp 0.6s both;animation-delay:0.3s;">
        {{ $t('hero.subtitle') }}
      </p>

      <div class="flex flex-wrap justify-center gap-4" style="animation:fadeInUp 0.6s both;animation-delay:0.45s;">
        <a
          href="#contacto"
          class="brand-gradient text-white rounded-lg px-7 py-3.5 hover:-translate-y-0.5 hover:shadow-lg glow-accent transition-all"
          @click.prevent="scrollTo({ href: '#contacto' })"
        >
          {{ $t('hero.cta_primary') }}
        </a>
        <a
          href="#portafolio"
          class="border border-ctp-surface2 text-ctp-text hover:border-ctp-accent hover:text-ctp-accent rounded-lg px-7 py-3.5 transition-all"
          @click.prevent="scrollTo({ href: '#portafolio' })"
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
  linear-gradient(var(--color-ctp-hero-grid) 1px, transparent 1px),
  linear-gradient(90deg, var(--color-ctp-hero-grid) 1px, transparent 1px);
  background-size: 60px 60px;
  opacity: 0.15;
  mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 30%, transparent 100%);
  -webkit-mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 30%, transparent 100%);
}

.bg-glow {
  background: radial-gradient(ellipse 80% 60% at 50% 40%, var(--color-ctp-accent) 0%, transparent 70%);
  opacity: 0.05;
  animation: pulse-glow 4s ease-in-out infinite;
}


</style>