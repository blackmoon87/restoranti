import { api } from '@/api'

export function show (id: number) {
  return api.get(`/v1/pos/cash-movements/${id}`)
}

export function store (item: Record<string, any>) {
  return api.post(`/v1/pos/cash-movements`, item)
}
