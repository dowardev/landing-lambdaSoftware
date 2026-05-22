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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
        <div class="flex flex-col items-center space-y-4">
          <img
            src="/lambda_soft_v1.svg"
            alt="Lambda Software"
            class="h-[120px] opacity-70 dark:invert dark:hue-rotate-180"
          />
          <p class="text-ctp-subtext1 text-sm text-center">
            {{ $t('footer.tagline') }}
          </p>
        </div>

        <div>
          <h3 class="text-ctp-text text-xs uppercase tracking-widest font-semibold mb-4">{{ $t('footer.navegacion') }}</h3>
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
          <h3 class="text-ctp-text text-xs uppercase tracking-widest font-semibold mb-4">{{ $t('footer.servicios') }}</h3>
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
          <h3 class="text-ctp-text text-xs uppercase tracking-widest font-semibold mb-4">{{ $t('footer.siguenos') }}</h3>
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
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 512 512">
                <path d="M480,173.59c0-104.13-68.26-134.65-68.26-134.65C377.3,23.15,318.2,16.5,256.8,16h-1.51c-61.4.5-120.46,7.15-154.88,22.94,0,0-68.27,30.52-68.27,134.65,0,23.85-.46,52.35.29,82.59C34.91,358,51.11,458.37,145.32,483.29c43.43,11.49,80.73,13.89,110.76,12.24,54.47-3,85-19.42,85-19.42l-1.79-39.5s-38.93,12.27-82.64,10.77c-43.31-1.48-89-4.67-96-57.81a108.44,108.44,0,0,1-1-14.9,558.91,558.91,0,0,0,96.39,12.85c32.95,1.51,63.84-1.93,95.22-5.67,60.18-7.18,112.58-44.24,119.16-78.09C480.84,250.42,480,173.59,480,173.59ZM399.46,307.75h-50V185.38c0-25.8-10.86-38.89-32.58-38.89-24,0-36.06,15.53-36.06,46.24v67H231.16v-67c0-30.71-12-46.24-36.06-46.24-21.72,0-32.58,13.09-32.58,38.89V307.75h-50V181.67q0-38.65,19.75-61.39c13.6-15.15,31.4-22.92,53.51-22.92,25.58,0,44.95,9.82,57.75,29.48L256,147.69l12.45-20.85c12.81-19.66,32.17-29.48,57.75-29.48,22.11,0,39.91,7.77,53.51,22.92Q399.5,143,399.46,181.67Z"/>6-.02-.665a2.73 2.73 0 0 0-.146-.607c-.072-.2-.165-.39-.28-.57-.114-.18-.248-.346-.402-.496a3.42 3.42 0 0 0-.52-.42c-.186-.126-.387-.234-.6-.323-.214-.09-.438-.163-.67-.218a3.33 3.33 0 0 0-.71-.104H7.19l-.114.006H2.8l-.085.007-.074.016a5.45 5.45 0 0 0-.61.114 7.48 7.48 0 0 0-.552.18c-.192.073-.377.16-.553.263-.175.103-.34.22-.49.353-.15.133-.29.278-.41.435-.12.157-.227.326-.32.505-.093.18-.174.37-.24.57-.066.2-.12.41-.163.63-.042.218-.073.44-.092.665-.018.225-.025.45-.02.676l.004.133.015.132c.027.225.074.44.14.645.066.206.152.402.258.587.105.185.23.36.375.52.145.163.31.31.494.44.184.13.387.24.606.33.22.09.452.163.695.218.244.055.5.09.768.105.268.015.538.012.81-.01.27-.022.538-.057.802-.105.264-.05.522-.114.772-.192.25-.078.492-.173.725-.284.233-.112.456-.24.668-.382.212-.143.41-.303.595-.48.185-.178.35-.373.494-.585.144-.212.268-.44.372-.685.104-.245.188-.5.252-.765.064-.265.108-.535.132-.81.024-.276.027-.554.01-.83l-.009-.144c-.02-.19-.06-.37-.122-.54-.06-.17-.139-.33-.233-.48-.093-.15-.2-.288-.32-.414-.12-.125-.253-.238-.4-.336-.146-.098-.304-.184-.473-.258-.17-.073-.347-.136-.533-.187a4.22 4.22 0 0 0-.582-.146l-.076-.014-.076-.007.11-.078c.114-.08.223-.165.325-.256.103-.092.2-.19.29-.3l.005-.006a4.32 4.32 0 0 0 .24-.324l.006-.008c.072-.113.137-.23.194-.353l.002-.004c.057-.123.107-.25.148-.38.04-.13.073-.263.097-.398.024-.134.04-.27.052-.408.01-.138.015-.277.012-.416v-.007l-.005-.135.016-.133c.024-.2.027-.405.01-.606-.016-.2-.053-.398-.108-.594a2.54 2.54 0 0 0-.213-.556c-.093-.193-.204-.375-.334-.543-.129-.168-.273-.322-.432-.46-.158-.138-.33-.26-.513-.367-.183-.106-.38-.196-.59-.27-.208-.073-.428-.13-.658-.17a3.15 3.15 0 0 0-.695-.092H.958l-.093.006-.08.02-.071.026a6.12 6.12 0 0 0-.54.18 7.49 7.49 0 0 0-.485.248c-.167.099-.32.214-.46.345-.138.13-.266.274-.38.43-.115.156-.218.325-.308.505-.09.18-.167.37-.23.57-.063.2-.114.41-.15.63-.037.218-.063.44-.078.664-.016.224-.018.45-.008.675l.006.14c.01.16.036.31.08.45.042.14.096.27.163.39.067.12.147.23.24.33.092.1.2.186.32.26.12.074.252.136.398.186.145.05.3.09.464.12.164.03.333.05.507.06.175.01.35.005.528-.016.177-.022.35-.055.518-.1.168-.045.33-.103.484-.174.155-.07.3-.155.434-.254.135-.1.257-.214.365-.342.108-.128.2-.267.278-.416.078-.15.143-.31.195-.48.05-.17.09-.346.12-.527.027-.18.045-.363.05-.55l.004-.134-.016-.133a2.5 2.5 0 0 0-.235-.597c-.113-.214-.245-.41-.395-.586-.15-.176-.32-.334-.51-.472-.19-.138-.397-.258-.62-.358-.223-.1-.46-.183-.71-.248-.25-.065-.51-.11-.78-.136-.27-.025-.543-.033-.82-.023-.277.01-.548.04-.812.09-.265.05-.522.117-.77.2-.248.083-.487.185-.715.305-.228.12-.443.26-.646.42-.203.16-.39.34-.56.54-.17.2-.322.42-.456.66-.134.24-.24.493-.32.76-.08.266-.132.54-.155.82-.023.28-.02.56.01.84l.015.135c.02.18.058.35.114.51.056.16.128.31.216.45.088.14.193.27.315.39.122.12.26.224.415.31.156.087.325.158.508.213.183.055.378.094.585.118.206.024.42.032.64.024.22-.008.44-.03.65-.068.212-.038.416-.09.61-.158.195-.067.38-.148.552-.242.173-.094.333-.2.48-.318.148-.118.28-.25.393-.395.114-.145.21-.303.29-.473.08-.17.14-.352.19-.545.05-.193.08-.393.09-.6l.005-.133-.02-.13z"/>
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