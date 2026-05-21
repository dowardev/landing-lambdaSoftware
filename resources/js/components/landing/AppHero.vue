<script setup lang="ts">
const scrollTo = (href: string) => {
  const id = href.replace('#', '')
  const el = document.getElementById(id)
  if (el) {
    el.scrollIntoView({ behavior: 'smooth' })
  }
}
</script>

<template>
  <section id="hero" class="scroll-mt-14 lg:min-h-[calc(100vh-3.5rem)] flex items-center justify-center py-16 sm:py-20 md:py-16 lg:py-32 px-4 sm:px-8 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid pointer-events-none"></div>
    <div class="absolute inset-0 bg-glow pointer-events-none"></div>

    <div class="max-w-5xl text-center relative z-10">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-ctp-surface0 bg-ctp-base/50 mb-4 sm:mb-8">
        <span class="text-ctp-accent font-semibold">λ</span>
        <span class="text-ctp-subtext0 text-sm">Lambda Software</span>
      </div>

      <h1 class="font-[family-name:var(--font-heading)] text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold tracking-tight mb-4 sm:mb-6 text-ctp-text">
        Creamos el software que<br />
        <span class="text-ctp-accent">tu negocio necesita</span>
      </h1>

      <p class="text-base sm:text-lg md:text-xl text-ctp-subtext1 max-w-2xl mx-auto mb-6 sm:mb-10">
        Somos una agencia de desarrollo de software especializada en crear soluciones digitales que impulsan el crecimiento de tu negocio.
      </p>

      <div class="flex flex-wrap justify-center gap-4">
        <a
          href="#contacto"
          class="bg-ctp-accent text-white rounded-lg px-7 py-3.5 hover:-translate-y-0.5 hover:shadow-lg shadow-ctp-accent/30 transition-all"
          @click.prevent="scrollTo('#contacto')"
        >
          Contáctanos
        </a>
        <a
          href="#portafolio"
          class="border border-ctp-surface2 text-ctp-text hover:border-ctp-accent hover:text-ctp-accent rounded-lg px-7 py-3.5 transition-all"
          @click.prevent="scrollTo('#portafolio')"
        >
          Ver portafolio
        </a>
      </div>
    </div>
  </section>
</template>

<style scoped>
.bg-grid {
  background-image:
  linear-gradient(var(--color-ctp-surface0) 1px, transparent 1px),
  linear-gradient(90deg, var(--color-ctp-surface0) 1px, transparent 1px);
  background-size: 60px 60px;
  opacity: 0.3;
  mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 30%, transparent 100%);
  -webkit-mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 30%, transparent 100%);
}

.bg-glow {
  background: radial-gradient(ellipse 80% 60% at 50% 40%, var(--color-ctp-accent) 0%, transparent 70%);
  opacity: 0.12;
}
</style>