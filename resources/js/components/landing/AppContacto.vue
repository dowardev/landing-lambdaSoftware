<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { whatsappUrl } from '@/data/landing'

const form = useForm({
  name: '',
  email: '',
  message: ''
})

function submit() {
  form.post('/contacto', {
    onSuccess: () => {
      form.reset()
      document.getElementById('contacto')?.scrollIntoView({ behavior: 'smooth' })
    }
  })
}
</script>

<template>
  <section id="contacto" class="bg-ctp-mantle py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-ctp-accent text-ctp-accent"
      >
        {{ $t('sections.contacto.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6 mb-4"
      >
        {{ $t('sections.contacto.title') }}
      </h2>
      <p class="text-ctp-subtext1 text-lg max-w-xl mx-auto">
        {{ $t('sections.contacto.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
      <div
        class="p-6 sm:p-8 rounded-xl border border-ctp-surface0 bg-ctp-surface0/30 text-center"
      >
        <div
          class="w-14 h-14 rounded-full bg-ctp-accent/10 flex items-center justify-center mx-auto mb-5"
        >
          <svg
            class="w-7 h-7 text-ctp-accent"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
            />
          </svg>
        </div>
        <h3 class="font-[family-name:var(--font-heading)] text-xl font-semibold mb-2">
          {{ $t('contacto.agendar_cita') }}
        </h3>
        <p class="text-ctp-subtext0 text-sm mb-6 leading-relaxed">
          {{ $t('contacto.agendar_desc') }}
        </p>
        <a
          href="https://cloud.disroot.org/apps/calendar/appointment/t5bGmzAt9MX7"
          target="_blank"
          class="inline-block mt-4 px-6 py-2.5 rounded-lg border border-ctp-accent text-ctp-accent hover:bg-ctp-accent hover:text-white transition-all"
        >
          {{ $t('contacto.agendar_btn') }}
        </a>
      </div>

      <div
        class="p-6 sm:p-8 rounded-xl border border-ctp-surface0 bg-ctp-surface0/30 text-center"
      >
        <div
          class="w-14 h-14 rounded-full bg-ctp-accent/10 flex items-center justify-center mx-auto mb-5"
        >
          <svg
            class="w-7 h-7 text-ctp-accent"
            xmlns="http://www.w3.org/2000/svg"
            fill="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
            />
          </svg>
        </div>
        <h3 class="font-[family-name:var(--font-heading)] text-xl font-semibold mb-2">
          {{ $t('contacto.whatsapp') }}
        </h3>
        <p class="text-ctp-subtext0 text-sm mb-6 leading-relaxed">
          {{ $t('contacto.whatsapp_desc') }}
        </p>
        <a
          :href="whatsappUrl"
          target="_blank"
          class="inline-block mt-4 px-6 py-2.5 rounded-lg border border-ctp-accent text-ctp-accent hover:bg-ctp-accent hover:text-white transition-all"
        >
          {{ $t('contacto.whatsapp_btn') }}
        </a>
      </div>

      <div
        class="p-6 sm:p-8 rounded-xl border border-ctp-surface0 bg-ctp-surface0/30 text-center"
      >
        <div
          class="w-14 h-14 rounded-full bg-ctp-accent/10 flex items-center justify-center mx-auto mb-5"
        >
          <svg
            class="w-7 h-7 text-ctp-accent"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
            />
          </svg>
        </div>
        <h3 class="font-[family-name:var(--font-heading)] text-xl font-semibold mb-2">
          {{ $t('contacto.formulario') }}
        </h3>
        <p class="text-ctp-subtext0 text-sm mb-6 leading-relaxed">
          {{ $t('contacto.formulario_desc') }}
        </p>
        <form class="text-left mt-4 space-y-4" @submit.prevent="submit">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="contact-name" class="sr-only">{{ $t('contacto.nombre') }}</label>
              <input
                id="contact-name"
                v-model="form.name"
                type="text"
                :placeholder="$t('contacto.nombre')"
                class="w-full bg-transparent border-b border-ctp-surface2 text-ctp-text focus:border-ctp-accent outline-none py-3.5 transition-all"
                required
              >
            </div>
            <div>
              <label for="contact-email" class="sr-only">{{ $t('contacto.email') }}</label>
              <input
                id="contact-email"
                v-model="form.email"
                type="email"
                :placeholder="$t('contacto.email')"
                class="w-full bg-transparent border-b border-ctp-surface2 text-ctp-text focus:border-ctp-accent outline-none py-3.5 transition-all"
                required
              >
            </div>
          </div>
          <div>
            <label for="contact-message" class="sr-only">{{ $t('contacto.mensaje') }}</label>
            <textarea
              id="contact-message"
              v-model="form.message"
              :placeholder="$t('contacto.mensaje')"
              rows="3"
              class="w-full bg-transparent border-b border-ctp-surface2 text-ctp-text focus:border-ctp-accent outline-none py-3.5 transition-all resize-none"
              required
            ></textarea>
          </div>
          <button
            type="submit"
            class="w-full flex items-center justify-center px-6 py-3.5 rounded-lg bg-ctp-accent text-white hover:bg-ctp-accent-hover transition-all disabled:opacity-50"
            :disabled="form.processing"
          >
            {{ $t('contacto.enviar') }}
          </button>
          <p v-if="form.recentlySuccessful" class="text-ctp-green text-sm text-center">
            {{ $t('contacto.exito') }}
          </p>
        </form>
      </div>
    </div>
  </section>
</template>