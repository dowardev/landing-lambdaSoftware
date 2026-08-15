<script setup lang="ts">
import { useToast } from '@/composables/useToast'

const { toast, hide } = useToast()
</script>

<template>
  <Teleport to="body">
    <div
      v-if="toast.visible"
      class="fixed bottom-6 right-6 z-50 animate-slide-up"
    >
      <div
        :class="[
          'flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl text-white text-sm font-medium',
          toast.type === 'success'
            ? 'bg-brand-success dark:bg-brand-border-strong dark:text-brand-success'
            : 'bg-brand-error dark:bg-brand-border-strong dark:text-brand-error',
        ]"
      >
        <svg
          v-if="toast.type === 'success'"
          class="w-5 h-5 shrink-0"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
        <svg
          v-else
          class="w-5 h-5 shrink-0"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ toast.message }}</span>
        <button
          class="ml-2 hover:opacity-80 shrink-0"
          @click="hide"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </Teleport>
</template>

<style scoped>
@keyframes slide-up {
  from {
    opacity: 0;
    transform: translateY(1rem);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-slide-up {
  animation: slide-up 0.3s ease-out;
}
</style>
