import { api } from '@/api'

export function exportReport (key: string, method: string, filters: Record<string, any>) {
  return api.get(`/v1/reports/${key}/export/${method}`, { params: { filters }, responseType: 'blob' })
}
