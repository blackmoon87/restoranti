import { api } from '@/api'

export function getAppTranslations () {
  return api.get('/v1/app/translations')
}

export function getTranslations () {
  return api.get('/v1/translations')
}

export function updateTranslation (key: string, locale: string, value: string | null) {
  return api.put(`/v1/translations/${key}`, { locale, value })
}
