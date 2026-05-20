<script setup lang="ts">
import { ref } from 'vue'
import { navLinks } from '@/data/landing'
import { isDark, toggleTheme } from '@/composables/useTheme'

const isMobileMenuOpen = ref(false)

const scrollTo = (href: string) => {
  const id = href.replace('#', '')
  const el = document.getElementById(id)
  if (el) {
    el.scrollIntoView({ behavior: 'smooth' })
  }
  isMobileMenuOpen.value = false
}
</script>

<template>
  <nav class="fixed top-0 left-0 right-0 z-50 bg-ctp-base/80 backdrop-blur-xl border-b border-ctp-surface0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-14">
        <a href="#hero" class="flex items-center" @click.prevent="scrollTo('#hero')">
          <img
            src="/lambda_soft_v1.svg"
            alt="Lambda Software"
            class="h-12 dark:invert dark:hue-rotate-180"
          />
        </a>

        <div class="hidden md:flex items-center gap-8">
          <a
            v-for="link in navLinks"
            :key="link.id"
            :href="link.href"
            class="text-ctp-text text-sm hover:text-ctp-accent transition-colors"
            @click.prevent="scrollTo(link.href)"
          >
            {{ link.label }}
          </a>
        </div>

        <div class="hidden md:flex items-center gap-3">
          <button
            @click="toggleTheme()"
            class="p-2 rounded-lg hover:bg-ctp-surface0 transition-colors"
            aria-label="Cambiar tema"
          >
            <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>
          <a
            href="#contacto"
            class="px-4 py-2 border border-ctp-accent text-ctp-accent rounded-lg hover:bg-ctp-accent/10 transition-colors text-sm"
            @click.prevent="scrollTo('#contacto')"
          >
            Contáctanos
          </a>
        </div>

        <button
          class="md:hidden p-2 rounded-lg hover:bg-ctp-surface0 transition-colors"
          @click="isMobileMenuOpen = !isMobileMenuOpen"
          :aria-expanded="isMobileMenuOpen"
          aria-label="Menu"
        >
          <svg v-if="!isMobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <div
      v-if="isMobileMenuOpen"
      class="md:hidden fixed inset-0 bg-black/50 z-40"
      @click="isMobileMenuOpen = false"
    />

    <div
      class="md:hidden fixed bottom-0 left-0 right-0 bg-ctp-crust/95 backdrop-blur-xl rounded-t-2xl transform transition-transform duration-300 z-50"
      :class="isMobileMenuOpen ? 'translate-y-0' : 'translate-y-full'"
    >
      <div class="px-4 py-6 space-y-4">
        <a
          v-for="link in navLinks"
          :key="link.id"
          :href="link.href"
          class="block text-ctp-text text-lg py-2 hover:text-ctp-accent transition-colors"
          @click.prevent="scrollTo(link.href)"
        >
          {{ link.label }}
        </a>
        <div class="flex items-center justify-between pt-4 border-t border-ctp-surface0">
          <button
            @click="toggleTheme()"
            class="flex items-center gap-2 text-ctp-text hover:text-ctp-accent transition-colors"
          >
            <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
            <span>Cambiar tema</span>
          </button>
          <a
            href="#contacto"
            class="px-4 py-2 border border-ctp-accent text-ctp-accent rounded-lg hover:bg-ctp-accent/10 transition-colors"
            @click.prevent="scrollTo('#contacto')"
          >
            Contáctanos
          </a>
        </div>
      </div>
    </div>
  </nav>
</template>