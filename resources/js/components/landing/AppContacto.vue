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
import { useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useToast } from '@/composables/useToast'
import { matrixUrl, whatsappUrl } from '@/data/landing'

const { t } = useI18n()
const { show } = useToast()

const page = usePage()
const flash = computed(() => (page.props.flash ?? {}) as { success?: string; error?: string; warning?: string })

const form = useForm({
  name: '',
  email: '',
  message: ''
})

function validateField(field: 'name' | 'email' | 'message', showError = true): boolean {
  let error = ''

  if (field === 'email') {
    if (!form.email.trim()) {
      error = t('contacto.validation_email')
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
      error = t('contacto.validation_email')
    } else {
      form.clearErrors('email')

      return true
    }
  }

  if (field === 'name' && !form.name.trim()) {
    error = t('contacto.validation_nombre')
  }

  if (field === 'message' && !form.message.trim()) {
    error = t('contacto.validation_mensaje')
  }

  if (error) {
    if (showError) {
      form.setError(field, error)
    }

    return false
  }

  form.clearErrors(field)

  return true
}

function validateAll(): boolean {
  const validName = validateField('name')
  const validEmail = validateField('email')
  const validMessage = validateField('message')

  return validName && validEmail && validMessage
}

function submit() {
  if (!validateAll()) {
    return
  }

  form.post('/contacto', {
    preserveScroll: true,
    onSuccess: (page) => {
      const flash = page.props.flash as { success?: string; error?: string; warning?: string } | undefined

      if (flash?.error) {
        show(t(flash.error), 'error')

        return
      }

      form.reset()

      if (flash?.warning) {
        show(t(flash.warning), 'warning')
      } else {
        show(t(flash?.success ?? 'contacto.exito'), 'success')
      }
    },
    onError: () => {
      show(t('contacto.error_envio'), 'error')
    },
  })
}
</script>

<template>
  <section id="contacto" class="scroll-mt-[var(--nav-height)] bg-brand-bg-soft py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-brand-violet text-brand-violet">
        {{ $t('sections.contacto.badge') }}
      </span>
      <h2 class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6 mb-4">
        {{ $t('sections.contacto.title') }}
      </h2>
      <p class="text-brand-text-muted text-lg max-w-xl mx-auto">
        {{ $t('sections.contacto.subtitle') }}
      </p>
    </div>

    <div class="max-w-3xl mx-auto space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center gap-6 p-6 rounded-xl border border-brand-primary bg-brand-primary/10">
          <div class="w-12 h-12 rounded-full bg-brand-primary/15 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-brand-primary" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
              <path d="M.632.55v22.9H2.28V24H0V0h2.28v.55zm7.043 7.26v1.157h.033c.309-.443.683-.784 1.117-1.024.433-.245.936-.365 1.5-.365.54 0 1.033.107 1.481.314.448.208.785.582 1.02 1.108.254-.374.6-.706 1.034-.992.434-.287.95-.43 1.546-.43.453 0 .872.056 1.26.167.388.11.716.286.993.53.276.245.489.559.646.951.152.392.23.863.23 1.417v5.728h-2.349V11.52c0-.286-.01-.559-.032-.812a1.755 1.755 0 0 0-.18-.66 1.106 1.106 0 0 0-.438-.448c-.194-.11-.457-.166-.785-.166-.332 0-.6.064-.803.189a1.38 1.38 0 0 0-.48.499 1.946 1.946 0 0 0-.231.696 5.56 5.56 0 0 0-.06.785v4.768h-2.35v-4.8c0-.254-.004-.503-.018-.752a2.074 2.074 0 0 0-.143-.688 1.052 1.052 0 0 0-.415-.503c-.194-.125-.476-.19-.854-.19-.111 0-.259.024-.439.074-.18.051-.36.143-.53.282-.171.138-.319.337-.439.595-.12.259-.18.6-.18 1.02v4.966H5.46V7.81zm15.693 15.64V.55H21.72V0H24v24h-2.28v-.55z"/>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold">{{ $t('contacto.matrix') }}</p>
            <p class="text-xs text-brand-text-secondary">{{ $t('contacto.matrix_desc') }}</p>
            <span class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-brand-primary">
              <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z" />
              </svg>
              {{ $t('contacto.matrix_badge') }}
            </span>
          </div>
          <a
            :href="matrixUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="shrink-0 px-5 py-2.5 rounded-lg bg-brand-primary text-white hover:opacity-90 dark:hover:bg-brand-border-strong dark:hover:text-brand-text transition text-sm whitespace-nowrap"
          >
            {{ $t('contacto.matrix_btn') }}
          </a>
        </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="flex items-center gap-6 p-6 rounded-xl border border-brand-border bg-brand-card">
          <div class="w-12 h-12 rounded-full bg-brand-primary/10 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-brand-primary" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium">{{ $t('contacto.agendar_cita') }}</p>
            <p class="text-xs text-brand-text-secondary">{{ $t('contacto.agendar_desc') }}</p>
          </div>
          <a
            href="https://calendar.proton.me/bookings#UtwaohcBmQOhxRSQ1C-Pn8mVf4-ppmgxDkd_4zUk8Ro="
            target="_blank"
            rel="noopener noreferrer"
            class="shrink-0 px-5 py-2.5 rounded-lg border border-brand-primary text-brand-primary hover:bg-brand-primary hover:text-white dark:hover:bg-brand-border-strong dark:hover:text-brand-text transition text-sm whitespace-nowrap"
          >
            {{ $t('contacto.agendar_btn') }}
          </a>
        </div>

        <div class="flex items-center gap-6 p-6 rounded-xl border border-brand-border bg-brand-card">
          <div class="w-12 h-12 rounded-full bg-brand-primary/10 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-brand-primary" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium">{{ $t('contacto.whatsapp') }}</p>
            <p class="text-xs text-brand-text-secondary">{{ $t('contacto.whatsapp_desc') }}</p>
          </div>
          <a
            :href="whatsappUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="shrink-0 px-5 py-2.5 rounded-lg border border-brand-primary text-brand-primary hover:bg-brand-primary hover:text-white dark:hover:bg-brand-border-strong dark:hover:text-brand-text transition text-sm whitespace-nowrap"
          >
            {{ $t('contacto.whatsapp_btn') }}
          </a>
        </div>

      </div>

      <div class="p-6 sm:p-8 rounded-xl border border-brand-border bg-brand-card">
        <h3 class="font-[family-name:var(--font-heading)] text-xl font-semibold mb-2 text-center">
          {{ $t('contacto.formulario') }}
        </h3>
        <p class="text-brand-text-secondary text-sm text-center mb-6">
          {{ $t('contacto.formulario_desc') }}
        </p>
        <form class="space-y-6" @submit.prevent="submit" novalidate>
          <div class="relative">
            <input
              id="contact-name"
              name="name"
              v-model="form.name"
              type="text"
              placeholder=" "
              autocomplete="name"
              class="peer w-full bg-brand-bg/30 border border-brand-border-strong rounded-lg text-brand-text focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 outline-none pt-6 pb-2 px-3 transition"
              :class="{ 'border-brand-error': form.errors.name }"
              :aria-invalid="form.errors.name ? 'true' : undefined"
              aria-describedby="contact-name-error"
              @blur="validateField('name')"
              required
            >
            <label
              for="contact-name"
              class="absolute left-3 top-3 text-brand-text-secondary text-sm transition"
            >
              {{ $t('contacto.nombre') }}
            </label>
            <p v-if="form.errors.name" id="contact-name-error" class="text-brand-error text-xs mt-1" role="alert">
              {{ form.errors.name }}
            </p>
          </div>
          <div class="relative">
            <input
              id="contact-email"
              name="email"
              v-model="form.email"
              type="email"
              placeholder=" "
              autocomplete="email"
              class="peer w-full bg-brand-bg/30 border border-brand-border-strong rounded-lg text-brand-text focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 outline-none pt-6 pb-2 px-3 transition"
              :class="{ 'border-brand-error': form.errors.email }"
              :aria-invalid="form.errors.email ? 'true' : undefined"
              aria-describedby="contact-email-error"
              @blur="validateField('email')"
              @input="validateField('email', false)"
              required
            >
            <label
              for="contact-email"
              class="absolute left-3 top-3 text-brand-text-secondary text-sm transition"
            >
              {{ $t('contacto.email') }}
            </label>
            <p v-if="form.errors.email" id="contact-email-error" class="text-brand-error text-xs mt-1" role="alert">
              {{ form.errors.email }}
            </p>
          </div>
          <div class="relative">
            <textarea
              id="contact-message"
              name="message"
              v-model="form.message"
              placeholder=" "
              rows="6"
              autocomplete="off"
              class="peer w-full bg-brand-bg/30 border border-brand-border-strong rounded-lg text-brand-text focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 outline-none pt-6 pb-2 px-3 transition resize-none"
              :class="{ 'border-brand-error': form.errors.message }"
              :aria-invalid="form.errors.message ? 'true' : undefined"
              aria-describedby="contact-message-error"
              @blur="validateField('message')"
              required
            ></textarea>
            <label
              for="contact-message"
              class="absolute left-3 top-3 text-brand-text-secondary text-sm transition"
            >
              {{ $t('contacto.mensaje') }}
            </label>
            <p v-if="form.errors.message" id="contact-message-error" class="text-brand-error text-xs mt-1" role="alert">
              {{ form.errors.message }}
            </p>
          </div>
          <button
            type="submit"
            class="w-full max-w-xs mx-auto flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg brand-gradient text-white hover:opacity-90 hover:-translate-y-0.5 hover:shadow-lg glow-accent transition disabled:opacity-50 disabled:hover:translate-y-0"
            :disabled="form.processing"
          >
            <svg v-if="form.processing" class="w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
            {{ $t(form.processing ? 'contacto.enviando' : 'contacto.enviar') }}
          </button>
          <div v-if="flash.success" class="text-center" role="status" aria-live="polite">
            <p class="text-brand-success text-sm">{{ $t(flash.success) }}</p>
          </div>
          <div v-else-if="flash.error" class="text-center" role="status" aria-live="polite">
            <p class="text-brand-error text-sm">{{ $t(flash.error) }}</p>
          </div>
          <div v-else-if="flash.warning" class="text-center" role="status" aria-live="polite">
            <p class="text-brand-warning text-sm">{{ $t(flash.warning) }}</p>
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
  color: var(--color-brand-primary);
}
</style>
