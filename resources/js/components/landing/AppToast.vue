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
import { useToast } from '@/composables/useToast'

const { toast, hide } = useToast()
</script>

<template>
  <Teleport to="body">
    <div
      v-if="toast.visible"
      class="fixed bottom-6 right-6 z-50 animate-slide-up"
      role="status"
      aria-live="polite"
    >
      <div
        :class="[
          'flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl text-white text-sm font-medium',
          toast.type === 'success'
            ? 'bg-brand-success dark:bg-brand-card dark:text-brand-success'
            : toast.type === 'warning'
              ? 'bg-brand-warning dark:bg-brand-card dark:text-brand-warning'
              : 'bg-brand-error dark:bg-brand-card dark:text-brand-error',
        ]"
      >
        <svg
          v-if="toast.type === 'success'"
          class="w-5 h-5 shrink-0"
          aria-hidden="true"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
        <svg
          v-else-if="toast.type === 'warning'"
          class="w-5 h-5 shrink-0"
          aria-hidden="true"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <svg
          v-else
          class="w-5 h-5 shrink-0"
          aria-hidden="true"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
        <span>{{ toast.message }}</span>
        <button
          type="button"
          class="ml-2 hover:opacity-80 shrink-0"
          :aria-label="$t('toast.cerrar')"
          @click="hide"
        >
          <svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
