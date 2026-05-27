<script setup lang="ts">
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import AppLocaleSelector from './AppLocaleSelector.vue'

const { t } = useI18n()

const currentYear = new Date().getFullYear()

const navegacionLinks = computed(() => [
  { id: 'hero', label: t('nav.hero'), href: '#hero' },
  { id: 'servicios', label: t('nav.servicios'), href: '#servicios' },
  { id: 'portafolio', label: t('nav.portafolio'), href: '#portafolio' },
  { id: 'nosotros', label: t('nav.nosotros'), href: '#nosotros' },
  { id: 'proceso', label: t('nav.proceso'), href: '#proceso' },
  { id: 'contacto', label: t('nav.contacto'), href: '#contacto' },
])

const serviciosLinks = computed(() => [
  { id: 'desarrollo-web', label: t('footer_services.desarrollo-web'), href: '#servicios' },
  { id: 'apps-moviles', label: t('footer_services.apps-moviles'), href: '#servicios' },
  { id: 'consultoria', label: t('footer_services.consultoria'), href: '#contacto' },
])
</script>

<template>
  <footer class="bg-ctp-crust border-t border-ctp-surface0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16">
        <div class="flex flex-col items-center space-y-4">
          <img
            src="/lambda_soft_v1.svg"
            alt="Lambda Software"
            class="h-16 opacity-70 dark:invert dark:hue-rotate-180"
          />
          <p class="text-ctp-subtext1 text-sm text-center">
            {{ $t('footer.tagline') }}
          </p>
        </div>

        <div>
          <h3 class="text-ctp-text text-sm uppercase tracking-widest font-semibold mb-4">{{ $t('footer.navegacion') }}</h3>
          <ul class="space-y-2">
            <li v-for="link in navegacionLinks" :key="link.id">
              <a
                :href="link.href"
                class="text-ctp-subtext1 text-sm hover:text-ctp-accent transition-colors"
              >
                {{ link.label }}
              </a>
            </li>
          </ul>
        </div>

        <div>
          <h3 class="text-ctp-text text-sm uppercase tracking-widest font-semibold mb-4">{{ $t('footer.servicios') }}</h3>
          <ul class="space-y-2">
            <li v-for="link in serviciosLinks" :key="link.id">
              <a
                :href="link.href"
                class="text-ctp-subtext1 text-sm hover:text-ctp-accent transition-colors"
              >
                {{ link.label }}
              </a>
            </li>
          </ul>
        </div>

        <div>
          <h3 class="text-ctp-text text-sm uppercase tracking-widest font-semibold mb-4">{{ $t('footer.siguenos') }}</h3>
          <div class="flex items-center gap-3">
            <a
              href="https://gitlab.com/dowardev"
              target="_blank"
              rel="noopener noreferrer"
              class="w-9 h-9 flex items-center justify-center border border-ctp-surface1 rounded-lg hover:border-ctp-accent hover:text-ctp-accent transition-colors"
              :aria-label="$t('social.gitlab')"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M22.65 14.39L12 22.13 1.35 14.39a.84.84 0 0 1-.3-.94l1.22-3.78 2.44-7.51A.42.42 0 0 1 4.82 2a.43.43 0 0 1 .58 0 .42.42 0 0 1 .11.18l2.44 7.49h8.1l2.44-7.51A.42.42 0 0 1 18.6 2a.43.43 0 0 1 .58 0 .42.42 0 0 1 .11.18l2.44 7.51L23 13.45a.84.84 0 0 1-.35.94z"/>
              </svg>
            </a>
            <a
              href="https://twitter.com"
              target="_blank"
              rel="noopener noreferrer"
              class="w-9 h-9 flex items-center justify-center border border-ctp-surface1 rounded-lg hover:border-ctp-accent hover:text-ctp-accent transition-colors"
              :aria-label="$t('social.twitter')"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
              </svg>
            </a>
            <a
              href="https://linkedin.com"
              target="_blank"
              rel="noopener noreferrer"
              class="w-9 h-9 flex items-center justify-center border border-ctp-surface1 rounded-lg hover:border-ctp-accent hover:text-ctp-accent transition-colors"
              :aria-label="$t('social.linkedin')"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
              </svg>
            </a>
            <a
              href="https://mastodon.social/@dowar"
              target="_blank"
              rel="noopener noreferrer"
              class="w-9 h-9 flex items-center justify-center border border-ctp-surface1 rounded-lg hover:border-ctp-accent hover:text-ctp-accent transition-colors"
              :aria-label="$t('social.mastodon')"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M23.268 5.313c-.35-2.578-2.617-4.61-5.304-5.004C17.51.242 15.792 0 11.813 0h-.03c-3.98 0-4.835.242-5.288.309C3.882.692 1.496 2.518.917 5.127.64 6.412.61 7.837.661 9.143c.074 1.874.088 3.745.26 5.611.118 1.24.325 2.47.62 3.68.55 2.237 2.777 4.098 4.96 4.857 2.336.792 4.849.923 7.256.38.265-.061.527-.132.786-.213.585-.184 1.27-.39 1.774-.753a.057.057 0 0 0 .023-.043v-1.809a.052.052 0 0 0-.02-.041.053.053 0 0 0-.046-.01 20.282 20.282 0 0 1-4.709.545c-2.73 0-3.463-1.284-3.674-1.818a5.593 5.593 0 0 1-.319-1.433.053.053 0 0 1 .066-.054c1.517.363 3.072.546 4.632.546.376 0 .75 0 1.125-.01 1.57-.044 3.224-.124 4.768-.422.038-.008.077-.015.11-.024 2.435-.464 4.753-1.92 4.989-5.604.008-.145.03-1.52.03-1.67.002-.512.167-3.63-.024-5.545zm-3.748 9.195h-2.561V8.29c0-1.309-.55-1.976-1.67-1.976-1.23 0-1.846.79-1.846 2.35v3.403h-2.546V8.663c0-1.56-.617-2.35-1.848-2.35-1.112 0-1.668.668-1.67 1.977v6.218H4.822V8.102c0-1.31.337-2.35 1.011-3.12.696-.77 1.608-1.164 2.74-1.164 1.311 0 2.302.5 2.962 1.498l.638 1.06.638-1.06c.66-.999 1.65-1.498 2.96-1.498 1.13 0 2.043.395 2.74 1.164.675.77 1.012 1.81 1.012 3.12z"/>
              </svg>
            </a>
          </div>
        </div>
      </div>

      <div class="mt-12 pt-8 border-t border-ctp-surface0 text-center md:text-left">
        <div class="flex items-center gap-3">
          <p class="text-ctp-subtext1 text-sm">
            © {{ currentYear }} {{ $t('footer.copyright') }}
          </p>
          <span class="text-ctp-surface1">|</span>
          <AppLocaleSelector />
        </div>
      </div>
    </div>
  </footer>
</template>