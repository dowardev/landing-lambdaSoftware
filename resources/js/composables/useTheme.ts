import { useDark, useToggle } from '@vueuse/core'

export const isDark = useDark({
  selector: 'html',
  attribute: 'class',
  valueDark: 'dark',
  valueLight: '',
  storageKey: 'vueuse-dark',
})

const toggleTheme = useToggle(isDark)

export function toggleThemeWithTransition() {
  if (!document.startViewTransition) {
    toggleTheme()

    return
  }

  document.startViewTransition(() => {
    toggleTheme()
  })
}