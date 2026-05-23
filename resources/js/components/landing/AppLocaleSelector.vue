<script setup lang="ts">
import { useI18n } from 'vue-i18n'
import { setLocale, type Locale } from '@/i18n'

const { locale } = useI18n()

function handleChange(event: Event) {
  const target = event.target as HTMLSelectElement
  setLocale(target.value as Locale)
}
</script>

<template>
  <div class="flex items-center gap-1">
    <span class="text-base">🌐</span>
    <select
      :value="locale"
      @change="handleChange"
      class="bg-transparent text-ctp-text text-sm border border-ctp-surface1 rounded px-2 py-1 cursor-pointer focus:outline-none focus:border-ctp-accent"
      :aria-label="$t('nav.idioma')"
    >
      <option value="es">ES</option>
      <option value="en">EN</option>
      <option value="pt-BR">PT-BR</option>
    </select>
  </div>
</template>
