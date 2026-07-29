import { createI18n } from 'vue-i18n'
import en from './locales/en-US.json'
import es from './locales/es.json'
import ptBR from './locales/pt-BR.json'

function getInitialLocale(): string {
  if (typeof window !== 'undefined') {
    const stored = localStorage.getItem('locale')

    if (stored) {
      return stored
    }

    const navLang = navigator.language?.slice(0, 2)

    if (navLang === 'en') {
      return 'en'
    }

    if (navLang === 'pt') {
      return 'pt-BR'
    }
  }

  return 'es'
}

export const supportedLocales = ['es', 'en', 'pt-BR'] as const
export type Locale = (typeof supportedLocales)[number]

const messages = {
  es,
  en,
  ['pt-BR']: ptBR,
}

const i18n = createI18n({
  legacy: false,
  locale: getInitialLocale(),
  fallbackLocale: 'es',
  messages,
})

export function setLocale(locale: Locale) {
  i18n.global.locale.value = locale
  localStorage.setItem('locale', locale)
  document.documentElement.lang = locale
}

export default i18n
