import { flushPromises, mount } from '@vue/test-utils'
import { afterEach, expect, test, vi } from 'vitest'
import DeviceForm from './DeviceForm.vue'

const respond = (status: number, body: unknown) =>
  vi.stubGlobal('fetch', vi.fn(async () => new Response(JSON.stringify(body), { status })))

afterEach(() => vi.unstubAllGlobals())

test('menampilkan pesan dari server di kolom yang salah', async () => {
  respond(422, { errors: { code: ['Kode sudah dipakai.'] } })
  const form = mount(DeviceForm)
  await form.find('form').trigger('submit')
  await flushPromises()

  expect(form.text()).toContain('Kode sudah dipakai.')
  expect(form.emitted('saved')).toBeUndefined()
})

test('mengirim tanggal kosong sebagai null lalu memberi tahu induknya', async () => {
  respond(201, { data: { id: 7 } })
  const form = mount(DeviceForm)
  await form.find('[name=code]').setValue(' PRN-9 ')
  await form.find('form').trigger('submit')
  await flushPromises()

  const body = JSON.parse(vi.mocked(fetch).mock.calls[0]![1]!.body as string)
  expect(body).toMatchObject({ code: 'PRN-9', purchased_at: null, notes: null })
  expect(form.emitted('saved')![0]).toEqual([{ id: 7 }])
})
