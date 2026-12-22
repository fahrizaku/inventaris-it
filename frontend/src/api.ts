/** Kesalahan dari API. `fields` berisi pesan per kolom untuk ditampilkan di formulir. */
export class ApiError extends Error {
  status: number
  fields: Record<string, string>

  constructor(status: number, message: string, fields: Record<string, string> = {}) {
    super(message)
    this.status = status
    this.fields = fields
  }
}

const TOKEN_KEY = 'inventaris-token'

export const token = {
  get: () => localStorage.getItem(TOKEN_KEY),
  set: (value: string) => localStorage.setItem(TOKEN_KEY, value),
  clear: () => localStorage.removeItem(TOKEN_KEY),
}

let onUnauthorized = () => {}
/** Dipanggil saat token ditolak, supaya pengguna diarahkan ke halaman login. */
export function setUnauthorizedHandler(handler: () => void) {
  onUnauthorized = handler
}

interface Options { method?: string; body?: unknown; signal?: AbortSignal }

/** Mengirim permintaan dan melempar ApiError kalau gagal. */
async function send(path: string, options: Options = {}): Promise<Response> {
  const headers: Record<string, string> = { Accept: 'application/json' }
  const current = token.get()
  if (current) headers.Authorization = `Bearer ${current}`
  if (options.body !== undefined) headers['Content-Type'] = 'application/json'

  let response: Response
  try {
    response = await fetch(`/api${path}`, {
      method: options.method ?? 'GET',
      headers,
      body: options.body === undefined ? undefined : JSON.stringify(options.body),
      signal: options.signal,
    })
  } catch (error) {
    if (error instanceof DOMException && error.name === 'AbortError') throw error
    throw new ApiError(0, 'Server tidak bisa dihubungi. Periksa koneksi Anda.')
  }

  if (response.ok) return response
  const json = await response.json().catch(() => null)

  if (response.status === 401 && current) onUnauthorized()

  // Laravel mengirim daftar pesan per kolom; yang ditampilkan cukup yang pertama.
  const fields = Object.fromEntries(
    Object.entries((json?.errors ?? {}) as Record<string, string[]>).map(([key, list]) => [key, list[0] ?? '']),
  )
  const messages: Record<number, string> = {
    401: 'Sesi Anda sudah habis. Silakan masuk lagi.',
    403: 'Anda tidak punya akses untuk tindakan ini.',
    404: 'Data tidak ditemukan.',
    422: Object.values(fields)[0] ?? 'Data belum benar.',
    429: 'Terlalu banyak percobaan. Tunggu satu menit lalu coba lagi.',
  }
  throw new ApiError(response.status, messages[response.status] ?? 'Terjadi kesalahan di server.', fields)
}

export async function api<T>(path: string, options?: Options): Promise<T> {
  const response = await send(path, options)
  return response.status === 204 ? (undefined as T) : response.json()
}

/**
 * Mengunduh file. Tautan biasa (<a href>) tidak bisa membawa token login,
 * jadi filenya diambil lewat fetch dulu, lalu disimpan dari memori browser.
 */
export async function download(path: string, filename: string): Promise<void> {
  const url = URL.createObjectURL(await (await send(path)).blob())
  const link = document.createElement('a')
  link.href = url
  link.download = filename
  link.click()
  setTimeout(() => URL.revokeObjectURL(url), 1000)
}

export const errorMessage = (error: unknown) => (error instanceof Error ? error.message : 'Terjadi kesalahan.')
