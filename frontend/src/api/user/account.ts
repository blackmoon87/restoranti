import { api } from '@/api'

export function me () {
  return api.get('/v1/accounts/me')
}

export function updateProfile (data: Record<string, any>) {
  return api.put('/v1/accounts/profile/update', data)
}

export function updatePassword (data: Record<string, any>) {
  return api.put('/v1/accounts/password/update', data)
}
