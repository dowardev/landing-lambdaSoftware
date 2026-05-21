<script setup lang="ts">
</script>

<template>
  <section id="nosotros" class="bg-ctp-mantle py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-ctp-accent text-ctp-accent"
      >
        Nosotros
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6 mb-4"
      >
        ¿Quiénes Somos?
      </h2>
      <p class="text-ctp-subtext1 text-lg max-w-xl mx-auto">
        Creamos soluciones digitales que impulsan el crecimiento de tu negocio.
      </p>
    </div>

    <div
      class="flex flex-col md:flex-row gap-8 md:gap-12 items-start max-w-6xl mx-auto"
    >
      <div
        class="w-20 h-20 md:w-25 md:h-25 rounded-2xl bg-ctp-accent/10 flex items-center justify-center shrink-0"
      >
        <svg
          class="w-12 h-12 text-ctp-accent"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
          />
        </svg>
      </div>

      <div class="text-ctp-subtext1 space-y-5 text-center md:text-left">
        <p class="leading-loose">
          Somos una agencia de desarrollo web y móvil enfocada en crear software a la medida. Creemos que cada proyecto es único, por eso no usamos soluciones genéricas: construimos exactamente lo que tu negocio necesita.
        </p>
        <p class="leading-loose">
          Nuestro enfoque combina tecnología moderna con un proceso claro y transparente. Desde la primera reunión hasta el lanzamiento, trabajas con nosotros directamente — sin intermediarios ni capas de gestión.
        </p>
        <p class="leading-loose">
          Nos especializamos en Vue.js, Ionic, Electron y Laravel, tecnologías que nos permiten crear desde sitios web responsivos hasta aplicaciones móviles y de escritorio con una experiencia de usuario consistente.
        </p>
      </div>
    </div>
  </section>
</template>