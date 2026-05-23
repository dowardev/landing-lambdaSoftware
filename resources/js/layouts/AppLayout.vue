<script setup lang="ts">
import AppFooter from '@/components/landing/AppFooter.vue'
import AppNavbar from '@/components/landing/AppNavbar.vue'

defineProps<{
  title?: string
}>()
</script>

<template>
  <div class="min-h-screen bg-ctp-base text-ctp-text flex flex-col overflow-x-clip">
    <AppNavbar />
    <main class="flex-1 pt-14">
      <slot />
    </main>
    <AppFooter />
  </div>
</template>