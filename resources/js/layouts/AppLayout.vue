<script setup lang="ts">
import AppNavbar from '@/components/landing/AppNavbar.vue'
import AppFooter from '@/components/landing/AppFooter.vue'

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