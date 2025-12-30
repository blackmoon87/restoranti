<?php

use Modules\User\Enums\{PermissionAction as Action};

return [
    'permissions' => [
        "reports" => [
            Action::Index,
            Action::Sales,
            Action::ProductsPurchase,
            Action::Tax,
            Action::BranchPerformance,
            Action::Payments,
            Action::ProductTax,
            Action::IngredientUsage,
            Action::LowStockAlerts,
            Action::RegisterSummary,
            Action::CashMovement,
            Action::SalesByCreator,
            Action::SalesByCashier,
            Action::CategorizedProducts,
            Action::UpcomingOrders,
            Action::CostAndRevenueByOrder,
            Action::CostAndRevenueByProduct,
        ],
    ],
];
