<script setup lang="ts">
import { onMounted } from 'vue'
import AppFooter from '@/components/landing/AppFooter.vue'
import AppNavbar from '@/components/landing/AppNavbar.vue'
import AppToast from '@/components/landing/AppToast.vue'

defineProps<{
  title?: string
}>()

onMounted(() => {
  const revealElements = document.querySelectorAll('.reveal')

  if (!('IntersectionObserver' in window)) {
    revealElements.forEach((el) => el.classList.add('revealed'))

    return
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed')
          observer.unobserve(entry.target)
        }
      })
    },
    { threshold: 0.1 }
  )

  revealElements.forEach((el) => observer.observe(el))
})
</script>

<template>
  <div class="min-h-screen bg-brand-bg text-brand-text flex flex-col overflow-x-clip">
    <a
      href="#main-content"
      class="skip-link sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:bg-brand-primary focus:text-white dark:focus:bg-brand-border-strong dark:focus:text-brand-text focus:rounded-lg focus:shadow-lg"
    >
      Saltar al contenido principal
    </a>
    <AppNavbar />
    <main id="main-content" class="flex-1 pt-14">
      <slot />
    </main>
    <AppFooter />
    <AppToast />
  </div>
</template>