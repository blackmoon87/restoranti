import { api } from '@/api'

export function show (id: number | string) {
  return api.get(`/v1/invoices/${id}/show`)
}
