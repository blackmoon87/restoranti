import { getConfiguration, getOrders, moveToNextStatus } from '@/api/pos/kitchenViewer.ts'

export function useKitchenViewer () {
  return { getOrders, getConfiguration, moveToNextStatus }
}
