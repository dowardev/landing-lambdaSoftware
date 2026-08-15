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
import { useId } from 'vue'

interface Props {
  size?: number
}
withDefaults(defineProps<Props>(), {
  size: 28,
})

const gradientId = `vortinext-${useId()}`
</script>

<template>
  <svg
    :width="size"
    :height="size"
    viewBox="0 0 100 100"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
  >
    <defs>
      <linearGradient :id="gradientId" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="var(--brand-primary)" />
        <stop offset="60%" stop-color="var(--brand-violet)" />
        <stop offset="100%" stop-color="var(--brand-deep)" />
      </linearGradient>
    </defs>
    <g :stroke="`url(#${gradientId})`" stroke-width="4" fill="none" stroke-linecap="round">
      <path d="M 6 10 L 50 98 L 94 10" stroke-width="6" opacity="0.9" />
      <path d="M 22 26 L 50 82 L 78 26" opacity="0.7" />
      <path d="M 38 42 L 50 66 L 62 42" opacity="0.5" />
    </g>
    <circle cx="50" cy="50" r="2.5" fill="var(--brand-primary)" />
  </svg>
</template>
