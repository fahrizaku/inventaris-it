import { onScopeDispose, ref, shallowRef } from 'vue'
import { errorMessage } from '../api'

/**
 * Mengambil data sambil mencatat status loading dan error. Permintaan lama
 * dibatalkan, jadi jawaban yang terlambat tidak menimpa hasil yang lebih baru.
 */
export function useLoader<T>(fetcher: (signal: AbortSignal) => Promise<T>) {
  const data = shallowRef<T | null>(null)
  const error = ref('')
  const loading = ref(false)
  let controller: AbortController | undefined

  async function load() {
    controller?.abort()
    const current = (controller = new AbortController())
    loading.value = true
    error.value = ''
    try {
      const result = await fetcher(current.signal)
      if (current === controller) data.value = result
    } catch (e) {
      if (current === controller) error.value = errorMessage(e)
    } finally {
      if (current === controller) loading.value = false
    }
  }

  onScopeDispose(() => {
    const last = controller
    controller = undefined
    last?.abort()
  })

  return { data, error, loading, load }
}
