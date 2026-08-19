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

import { ref } from 'vue'

type ToastType = 'success' | 'error' | 'warning'

interface ToastState {
  visible: boolean
  message: string
  type: ToastType
}

const toast = ref<ToastState>({
  visible: false,
  message: '',
  type: 'success',
})

let timeout: ReturnType<typeof setTimeout> | null = null

export function useToast() {
  function show(message: string, type: ToastType = 'success', duration = 4000) {
    if (timeout) {
      clearTimeout(timeout)
    }

    toast.value = { visible: true, message, type }

    timeout = setTimeout(() => {
      toast.value.visible = false
    }, duration)
  }

  function hide() {
    if (timeout) {
      clearTimeout(timeout)
    }

    toast.value.visible = false
  }

  return { toast, show, hide }
}
