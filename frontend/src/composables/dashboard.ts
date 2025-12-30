import {
  bestPerformingBranches,
  branchWiseSalesComparison,
  cashMovementsOverview,
  hourlySalesTrend,
  lowStockAlerts,
  orderTotalByStatus,
  orderTypeDistribution,
  overview,
  paymentsOverview,
  salesAnalytics,
  topSellingProducts,
} from '@/api/dashboard/dashboard.ts'

export function useDashboard () {
  return {
    overview,
    salesAnalytics,
    bestPerformingBranches,
    orderTypeDistribution,
    orderTotalByStatus,
    paymentsOverview,
    hourlySalesTrend,
    branchWiseSalesComparison,
    cashMovementsOverview,
    topSellingProducts,
    lowStockAlerts,
  }
}
