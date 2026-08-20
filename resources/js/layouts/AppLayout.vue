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
      {{ $t('nav.saltar_contenido') }}
    </a>
    <AppNavbar />
    <main id="main-content" class="flex-1 pt-14">
      <slot />
    </main>
    <AppFooter />
    <AppToast />
    <noscript>
      <style>
        .reveal {
          opacity: 1 !important;
          transform: none !important;
        }
      </style>
    </noscript>
  </div>
</template>