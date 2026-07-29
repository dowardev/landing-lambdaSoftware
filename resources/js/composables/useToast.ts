import { ref } from 'vue'

type ToastType = 'success' | 'error'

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
