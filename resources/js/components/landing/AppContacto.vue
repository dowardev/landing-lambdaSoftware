<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { whatsappUrl } from '@/data/landing'

const { t } = useI18n()

const form = useForm({
  name: '',
  email: '',
  message: ''
})

function validate(): boolean {
  const errors: Record<string, string> = {}

  if (!form.name.trim()) {
    errors.name = t('contacto.validation_nombre')
  }

  if (!form.email.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
    errors.email = t('contacto.validation_email')
  }

  if (!form.message.trim()) {
    errors.message = t('contacto.validation_mensaje')
  }

  Object.keys(errors).forEach((key) => {
    form.setError(key as 'name' | 'email' | 'message', errors[key])
  })

  return Object.keys(errors).length === 0
}

function submit() {
  if (!validate()) {
    return
  }

  form.post('/contacto', {
    onSuccess: () => {
      form.reset()
      document.getElementById('contacto')?.scrollIntoView({ behavior: 'smooth' })
    }
  })
}
</script>

<template>
  <section id="contacto" class="bg-ctp-mantle py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-ctp-accent text-ctp-accent">
        {{ $t('sections.contacto.badge') }}
      </span>
      <h2 class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6 mb-4">
        {{ $t('sections.contacto.title') }}
      </h2>
      <p class="text-ctp-subtext1 text-lg max-w-xl mx-auto">
        {{ $t('sections.contacto.subtitle') }}
      </p>
    </div>

    <div class="max-w-3xl mx-auto space-y-8">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="flex items-center gap-6 p-6 rounded-xl border border-ctp-surface0 bg-ctp-surface0/30">
          <div class="w-12 h-12 rounded-full bg-ctp-accent/10 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-ctp-accent" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium">{{ $t('contacto.agendar_cita') }}</p>
            <p class="text-xs text-ctp-subtext0">{{ $t('contacto.agendar_desc') }}</p>
          </div>
          <a
            href="https://cloud.disroot.org/apps/calendar/appointment/t5bGmzAt9MX7"
            target="_blank"
            class="shrink-0 px-5 py-2.5 rounded-lg border border-ctp-accent text-ctp-accent hover:bg-ctp-accent hover:text-white transition-all text-sm whitespace-nowrap"
          >
            {{ $t('contacto.agendar_btn') }}
          </a>
        </div>

        <div class="flex items-center gap-6 p-6 rounded-xl border border-ctp-surface0 bg-ctp-surface0/30">
          <div class="w-12 h-12 rounded-full bg-ctp-accent/10 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-ctp-accent" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium">{{ $t('contacto.whatsapp') }}</p>
            <p class="text-xs text-ctp-subtext0">{{ $t('contacto.whatsapp_desc') }}</p>
          </div>
          <a
            :href="whatsappUrl"
            target="_blank"
            class="shrink-0 px-5 py-2.5 rounded-lg border border-ctp-accent text-ctp-accent hover:bg-ctp-accent hover:text-white transition-all text-sm whitespace-nowrap"
          >
            {{ $t('contacto.whatsapp_btn') }}
          </a>
        </div>
      </div>

      <div class="p-6 sm:p-8 rounded-xl border border-ctp-surface0 bg-ctp-surface0/30">
        <h3 class="font-[family-name:var(--font-heading)] text-xl font-semibold mb-2 text-center">
          {{ $t('contacto.formulario') }}
        </h3>
        <p class="text-ctp-subtext0 text-sm text-center mb-6">
          {{ $t('contacto.formulario_desc') }}
        </p>
        <form class="space-y-6" @submit.prevent="submit" novalidate>
          <div class="relative">
            <input
              id="contact-name"
              v-model="form.name"
              type="text"
              placeholder=" "
              class="peer w-full bg-ctp-base/30 border border-ctp-surface1 rounded-lg text-ctp-text focus:border-ctp-accent focus:ring-2 focus:ring-ctp-accent/20 outline-none pt-6 pb-2 px-3 transition-all"
              :class="{ 'border-red-500 dark:border-red-400': form.errors.name }"
              required
            >
            <label
              for="contact-name"
              class="absolute left-3 top-3 text-ctp-subtext0 text-sm transition-all"
            >
              {{ $t('contacto.nombre') }}
            </label>
            <p v-if="form.errors.name" class="text-red-500 dark:text-red-400 text-xs mt-1" role="alert">
              {{ form.errors.name }}
            </p>
          </div>
          <div class="relative">
            <input
              id="contact-email"
              v-model="form.email"
              type="email"
              placeholder=" "
              class="peer w-full bg-ctp-base/30 border border-ctp-surface1 rounded-lg text-ctp-text focus:border-ctp-accent focus:ring-2 focus:ring-ctp-accent/20 outline-none pt-6 pb-2 px-3 transition-all"
              :class="{ 'border-red-500 dark:border-red-400': form.errors.email }"
              required
            >
            <label
              for="contact-email"
              class="absolute left-3 top-3 text-ctp-subtext0 text-sm transition-all"
            >
              {{ $t('contacto.email') }}
            </label>
            <p v-if="form.errors.email" class="text-red-500 dark:text-red-400 text-xs mt-1" role="alert">
              {{ form.errors.email }}
            </p>
          </div>
          <div class="relative">
            <textarea
              id="contact-message"
              v-model="form.message"
              placeholder=" "
              rows="6"
              class="peer w-full bg-ctp-base/30 border border-ctp-surface1 rounded-lg text-ctp-text focus:border-ctp-accent focus:ring-2 focus:ring-ctp-accent/20 outline-none pt-6 pb-2 px-3 transition-all resize-none"
              :class="{ 'border-red-500 dark:border-red-400': form.errors.message }"
              required
            ></textarea>
            <label
              for="contact-message"
              class="absolute left-3 top-3 text-ctp-subtext0 text-sm transition-all"
            >
              {{ $t('contacto.mensaje') }}
            </label>
            <p v-if="form.errors.message" class="text-red-500 dark:text-red-400 text-xs mt-1" role="alert">
              {{ form.errors.message }}
            </p>
          </div>
          <button
            type="submit"
            class="w-full flex items-center justify-center px-6 py-3.5 rounded-lg bg-ctp-accent text-white hover:bg-ctp-accent-hover hover:-translate-y-0.5 hover:shadow-lg shadow-ctp-accent/30 transition-all disabled:opacity-50"
            :disabled="form.processing"
          >
            {{ $t('contacto.enviar') }}
          </button>
          <div aria-live="polite" class="text-center">
            <p v-if="form.recentlySuccessful" class="text-ctp-green text-sm">
              {{ $t('contacto.exito') }}
            </p>
            <p v-else-if="form.hasErrors" class="text-red-500 dark:text-red-400 text-sm">
              {{ $t('contacto.error_envio') }}
            </p>
          </div>
        </form>
      </div>
    </div>
  </section>
</template>

<style scoped>
.peer:not(:placeholder-shown) + label,
.peer:focus + label {
  top: 0.25rem;
  font-size: 0.75rem;
  line-height: 1rem;
  color: var(--color-ctp-accent);
}
</style>
