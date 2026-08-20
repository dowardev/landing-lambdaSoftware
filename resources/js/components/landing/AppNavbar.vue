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
import { useScrollLock, onKeyStroke } from '@vueuse/core'
import { ref, watch, computed, onMounted, onUnmounted, nextTick } from 'vue'
import IsoVortinext from '@/components/icons/IsoVortinext.vue'
import { useScrollTo } from '@/composables/useScrollTo'
import { useScrollY } from '@/composables/useScrollY'
import { isDark, toggleThemeWithTransition } from '@/composables/useTheme'
import { navLinks } from '@/data/landing'
import AppLocaleSelector from './AppLocaleSelector.vue'

const isMobileMenuOpen = ref(false)
const isScrollLocked = useScrollLock(document.body, false)
const mobileMenuRef = ref<HTMLElement | null>(null)
const hamburgerRef = ref<HTMLElement | null>(null)

const { scrollTo } = useScrollTo()
const { scrollY } = useScrollY()

const isScrolled = computed(() => scrollY.value > 10)

const sectionIds = ['hero', 'servicios', 'nosotros', 'proceso', 'portafolio', 'testimonios', 'stack', 'contacto']
const activeSection = ref('hero')

let scrollSpyObserver: IntersectionObserver | null = null

onMounted(() => {
  scrollSpyObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          activeSection.value = entry.target.id

          if (entry.target.id === 'hero') {
            history.replaceState(null, '', location.pathname)
          } else {
            history.replaceState(null, '', '#' + entry.target.id)
          }
        }
      })
    },
    { rootMargin: '-50% 0px -50% 0px' }
  )
  sectionIds.forEach((id) => {
    const el = document.getElementById(id)

    if (el) {
      scrollSpyObserver?.observe(el)
    }
  })
})

onUnmounted(() => {
  scrollSpyObserver?.disconnect()
})

function scrollToAndClose(href: string) {
  scrollTo({ href, afterScroll: () => {
    isMobileMenuOpen.value = false
  }})
}

function isModifierClick(event: MouseEvent) {
  return event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
}

function toggleMenu() {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}

watch(isMobileMenuOpen, async (open) => {
  isScrollLocked.value = open

  const background = document.querySelectorAll('main, footer')

  if (open) {
    background.forEach((el) => {
      el.setAttribute('aria-hidden', 'true')
      el.setAttribute('inert', '')
    })
  } else {
    background.forEach((el) => {
      el.removeAttribute('aria-hidden')
      el.removeAttribute('inert')
    })
  }

  if (open) {
    await nextTick()
    const firstLink = mobileMenuRef.value?.querySelector('a')
    firstLink?.focus()
  } else {
    hamburgerRef.value?.focus()
  }
})

onKeyStroke('Escape', () => {
  if (isMobileMenuOpen.value) {
    isMobileMenuOpen.value = false
  }
})

const focusableSelector = 'a, button, select, textarea, input, [tabindex]:not([tabindex="-1"])'

onKeyStroke('Tab', (e) => {
  if (!isMobileMenuOpen.value || !mobileMenuRef.value) {
    return
  }

  const focusable = mobileMenuRef.value.querySelectorAll<HTMLElement>(focusableSelector)

  if (!focusable.length) {
    return
  }

  const first = focusable[0]
  const last = focusable[focusable.length - 1]

  if (e.shiftKey) {
    if (document.activeElement === first) {
      e.preventDefault()
      last.focus()
    }
  } else {
    if (document.activeElement === last) {
      e.preventDefault()
      first.focus()
    }
  }
})
</script>

<template>
  <nav
    class="fixed top-0 left-0 right-0 z-50 overflow-x-clip max-w-[100vw] transition duration-300"
    :class="isScrolled ? 'bg-brand-bg/80 backdrop-blur-lg border-b border-brand-border/50' : 'bg-brand-bg border-b border-brand-border'"
  >
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-14">
        <a href="#hero" class="flex items-center gap-2 shrink-0" @click.prevent="scrollToAndClose('#hero')">
          <IsoVortinext :size="28" class="shrink-0" />
          <span translate="no" class="font-[family-name:var(--font-heading)] font-semibold text-sm whitespace-nowrap">Vortinext Labs</span>
        </a>

        <div class="hidden lg:flex items-center gap-4">
          <a
            v-for="link in navLinks"
            :key="link.id"
            :href="link.href"
            class="text-sm transition-colors cursor-pointer"
            :class="activeSection === link.id ? 'text-brand-primary font-semibold underline underline-offset-4 decoration-2' : 'text-brand-text hover:text-brand-primary'"
            :aria-current="activeSection === link.id ? 'location' : undefined"
            @click="(e: MouseEvent) => { if (!isModifierClick(e)) { e.preventDefault(); scrollTo({ href: link.href }) } }"
          >
            {{ $t('nav.' + link.id) }}
          </a>
        </div>

        <div class="hidden lg:flex items-center gap-2">
          <button
            type="button"
            @click="toggleThemeWithTransition()"
            class="p-2 rounded-lg hover:bg-brand-border transition-colors"
            :aria-label="$t('nav.cambiar_tema')"
          >
            <svg v-if="isDark" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg v-else aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>
          <AppLocaleSelector />
        </div>

        <button
          type="button"
          ref="hamburgerRef"
          class="lg:hidden p-2 rounded-lg hover:bg-brand-border transition-colors"
          @click="toggleMenu"
          :aria-expanded="isMobileMenuOpen"
          :aria-controls="isMobileMenuOpen ? 'mobile-menu' : undefined"
          :aria-label="$t('nav.menu')"
        >
          <svg v-if="!isMobileMenuOpen" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg v-else aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <Transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="opacity-0 -translate-y-4"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-4"
    >
      <div v-if="isMobileMenuOpen" id="mobile-menu" ref="mobileMenuRef" class="lg:hidden border-t border-brand-border bg-brand-bg-deep" role="dialog" aria-modal="true" :aria-label="$t('nav.menu')">
        <div class="max-w-5xl mx-auto px-4 py-6 space-y-4">
          <a
            v-for="link in navLinks"
            :key="link.id"
            :href="link.href"
            class="block text-brand-text text-lg py-2 hover:text-brand-primary transition-colors"
            :aria-current="activeSection === link.id ? 'location' : undefined"
            @click="(e: MouseEvent) => { if (!isModifierClick(e)) { e.preventDefault(); scrollToAndClose(link.href) } }"
          >
            {{ $t('nav.' + link.id) }}
          </a>
          <div class="flex items-center justify-center gap-3 pt-4 border-t border-brand-border-strong">
            <button
              type="button"
              @click="toggleThemeWithTransition()"
              class="p-2 rounded-lg hover:bg-brand-border transition-colors"
              :aria-label="$t('nav.cambiar_tema')"
            >
              <svg v-if="isDark" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
              <svg v-else aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
              </svg>
            </button>
            <AppLocaleSelector />
          </div>
        </div>
      </div>
    </Transition>
  </nav>
</template>