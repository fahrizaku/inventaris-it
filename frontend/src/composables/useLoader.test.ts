import { flushPromises } from '@vue/test-utils'
import { effectScope } from 'vue'
import { expect, test } from 'vitest'
import { useLoader } from './useLoader'

test('jawaban lama yang datang terlambat tidak menimpa jawaban baru', async () => {
  const resolvers: ((value: string) => void)[] = []
  const loader = effectScope().run(() => useLoader(() => new Promise<string>((resolve) => resolvers.push(resolve))))!

  loader.load()
  loader.load()
  resolvers[1]!('baru')
  resolvers[0]!('lama')
  await flushPromises()

  expect(loader.data.value).toBe('baru')
  expect(loader.loading.value).toBe(false)
})
