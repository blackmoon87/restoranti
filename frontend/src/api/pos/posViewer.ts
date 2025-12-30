import { api } from '@/api'

export function getConfiguration (cartId: string, branchId?: number) {
  return api.get(`/v1/pos/viewer/${cartId}/configuration`, { params: { branch_id: branchId } })
}

export function getMenuItems (cartId: string, menuId: number) {
  return api.get(`/v1/pos/viewer/${cartId}/menu-items/${menuId}`)
}
