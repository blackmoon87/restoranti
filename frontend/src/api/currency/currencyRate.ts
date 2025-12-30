import { api } from '@/api'

export function refresh () {
  return api.put('/v1/currency-rates/refresh')
}

export function getCurrencyRate (id: number) {
  return api.get(`/v1/currency-rates/${id}`)
}

export function updateCurrencyRate (id: number, rate: number) {
  return api.put(`/v1/currency-rates/${id}`, { rate })
}
