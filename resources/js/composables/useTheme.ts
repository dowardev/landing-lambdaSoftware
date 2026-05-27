import { useDark, useToggle } from '@vueuse/core'

export const isDark = useDark({
  selector: 'html',
  attribute: 'class',
  valueDark: 'dark',
  valueLight: '',
  key: 'vueuse-dark',
})

export const toggleTheme = useToggle(isDark)

export function toggleThemeWithTransition() {
  if (!document.startViewTransition) {
    toggleTheme()

    return
  }

  document.startViewTransition(() => {
    toggleTheme()
  })
}