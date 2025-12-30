import { api } from '@/api'

export function show (id: number) {
  return api.get(`/v1/loyalty-transactions/${id}`)
}
