<?php

namespace Modules\Pos\Services\PosViewer;

use Darryldecode\Cart\Exceptions\InvalidConditionException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;
use Modules\Branch\Models\Branch;
use Modules\Cart\Facades\Cart;
use Modules\Category\Models\Category;
use Modules\Discount\Models\Discount;
use Modules\Menu\Models\Menu;
use Modules\Order\Enums\OrderType;
use Modules\Pos\Enums\PosCashDirection;
use Modules\Pos\Enums\PosCashReason;
use Modules\Pos\Models\PosRegister;
use Modules\Pos\Transformers\Api\V1\Pos\PosCategoryResource;
use Modules\Pos\Transformers\Api\V1\Pos\PosProductResource;
use Modules\Product\Models\Product;
use Modules\User\Enums\DefaultRole;
use Modules\User\Models\User;

class PosViewerService implements PosViewerServiceInterface
{
    /** @inheritDoc
     * @throws InvalidConditionException
     */
    public function getConfiguration(?int $branchId = null): array
    {
        Cart::clear();
        $user = auth()->user();
        $branch = null;
        $data = [
            "branches" => [],
            "menus" => [],
            "registers" => [],
            "order_types" => [],
            "discounts" => [],
            "branch_id" => $branchId,
            "menu_id" => null,
            "register_id" => null,
            "session_id" => null,
            "currency" => setting("default_currency"),
            "directions" => [],
            "reasons" => []
        ];

        if (is_null($data['branch_id'])) {
            if ($user->assignedToBranch()) {
                $data['branches'][] = [
                    "id" => $user->branch->id,
                    "name" => $user->branch->name,
                    "currency" => $user->branch->currency,
                ];
                $branch = $user->branch;
                $data["branch_id"] = $user->branch->id;
            } else {
                $data['branches'] = Branch::list();
            }
            $data["customers"] = User::list(defaultRole: DefaultRole::Customer);

            if ($user->can('admin.pos_cash_movements.create')) {
                $directions = PosCashDirection::toArrayTrans([PosCashDirection::Adjust->value]);
                $reasons = [];

                foreach ($directions as $direction) {
                    $reasons[$direction['id']] = array_map(
                        fn(PosCashReason $reason) => $reason->toTrans(),
                        PosCashReason::getForManageCashMovement(PosCashDirection::from($direction['id']))
                    );
                }
                $data["directions"] = $directions;
                $data["reasons"] = $reasons;
            }
        }

        if (count($data['branches']) > 0 || !is_null($data['branch_id'])) {
            if (is_null($data['branch_id'])) {
                $data['branch_id'] = $data['branches'][0]['id'];
            }

            $branch = $branch ?? Branch::select(
                'id',
                'name',
                'order_types',
                'currency')
                ->findOrFail($data['branch_id']);

            $data['currency'] = $branch->currency;
            Cart::addBranch($branch);

            $orderTypes = $branch->order_types ?: [];

            if ($user->hasRole(DefaultRole::Waiter->value) && in_array(OrderType::DineIn->value, $orderTypes)) {
                $orderTypes = [OrderType::DineIn->value];
            }

            if (count($orderTypes) > 0) {
                Cart::addOrderType(OrderType::from($orderTypes[0]));
            }

            $data["waiters"] = User::list($branchId, DefaultRole::Waiter);
            $data["discounts"] = Discount::list($branchId);

            $data['order_types'] = array_values(array_filter(
                OrderType::toArrayTrans(),
                fn($orderType) => in_array($orderType['id'], $orderTypes)
            ));
            $data['menus'] = Menu::list($data['branch_id'], true);
            $data['menu_id'] = $data['menus'][0]['id'] ?? null;

            $data['registers'] = PosRegister::list($data['branch_id'], true);
            $data['register_id'] = $data['registers'][0]['id'] ?? null;
            $data['session_id'] = $data['registers'][0]['session']['id'] ?? null;
        }

        return $data;
    }

    /** @inheritDoc */
    public function getMenuItems(int $menuId): array
    {
        return [
            "categories" => $this->getCategories($menuId),
            "products" => $this->getProducts($menuId),
        ];
    }

    /** @inheritDoc */
    public function getCategories(int $menuId): AnonymousResourceCollection
    {
        return Cache::tags("categories")
            ->rememberForever(
                makeCacheKey([
                    'categories',
                    "menu-$menuId",
                    'pos_tree'
                ]),
                fn() => PosCategoryResource::collection(
                    Category::query()
                        ->select(['id', 'name', 'parent_id', 'order', 'menu_id'])
                        ->with(["childrenRecursive", "files"])
                        ->whereNull("parent_id")
                        ->whereMenu($menuId)
                        ->withOutGlobalBranchPermission()
                        ->orderBy("order")
                        ->get()
                ));
    }

    /** @inheritDoc */
    public function getProducts(int $menuId): AnonymousResourceCollection
    {
        return Cache::tags(["products", "categories"])
            ->rememberForever(
                makeCacheKey([
                    'products',
                    "menu-$menuId",
                    'pos'
                ]),
                fn() => PosProductResource::collection(
                    Product::query()
                        ->with([
                            "files",
                            "categories:id,menu_id",
                            "options" => fn($query) => $query->with("values")
                        ])
                        ->whereHas(
                            'categories',
                            fn($query) => $query->whereIn('id', Category::getFullyActiveCategoryIds($menuId))
                        )
                        ->whereMenu($menuId)
                        ->latest()
                        ->get())
            );
    }
}
