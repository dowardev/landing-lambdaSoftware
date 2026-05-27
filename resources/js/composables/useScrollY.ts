import { shallowRef, onMounted, onUnmounted } from 'vue'

export function useScrollY() {
  const scrollY = shallowRef(0)
  let ticking = false
  let rafId: number | null = null

  function update() {
    scrollY.value = window.scrollY
    ticking = false
    rafId = null
  }

  function onScroll() {
    if (!ticking) {
      rafId = requestAnimationFrame(update)
      ticking = true
    }
  }

  onMounted(() => {
    scrollY.value = window.scrollY
    window.addEventListener('scroll', onScroll, { passive: true })
  })

  onUnmounted(() => {
    if (rafId !== null) {
      cancelAnimationFrame(rafId)
    }

    window.removeEventListener('scroll', onScroll)
  })

  return { scrollY }
}
