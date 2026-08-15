/*
 * Vortinext Labs — Landing website
 * Copyright (C) 2026 Vortinext Labs
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

import { shallowRef, onMounted, onUnmounted } from 'vue'

export function useScrollY() {
  const scrollY = shallowRef(0)
  let ticking = false
  let rafId: number | null = null

  function update() {
    scrollY.value = window.scrollY
    ticking = false
    rafId = null
  }

  function onScroll() {
    if (!ticking) {
      rafId = requestAnimationFrame(update)
      ticking = true
    }
  }

  onMounted(() => {
    scrollY.value = window.scrollY
    window.addEventListener('scroll', onScroll, { passive: true })
  })

  onUnmounted(() => {
    if (rafId !== null) {
      cancelAnimationFrame(rafId)
    }

    window.removeEventListener('scroll', onScroll)
  })

  return { scrollY }
}
