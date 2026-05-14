import { ref } from 'vue'

export const isDark = ref(false)

export const applyTheme = (dark: boolean) => {
  isDark.value = dark
  if (dark) {
    document.documentElement.setAttribute('data-theme', 'macchiato')
  } else {
    document.documentElement.removeAttribute('data-theme')
  }
}

export const detectSystemTheme = () => {
  return window.matchMedia('(prefers-color-scheme: dark)').matches
}

export const initTheme = () => {
  applyTheme(detectSystemTheme())

  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    applyTheme(e.matches)
  })
}

export const toggleTheme = () => {
  applyTheme(!isDark.value)
}