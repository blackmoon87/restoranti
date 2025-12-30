import { api } from '@/api'

export function login (identifier: string, password: string) {
  return api.post('/v1/auth/login', { identifier, password })
}

export function logout () {
  return api.post('/v1/auth/logout')
}

export function check () {
  return api.post('/v1/auth/check')
}
