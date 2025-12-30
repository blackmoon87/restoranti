<?php

namespace Modules\Printer\Factories\PrintContents;

use Modules\Order\Models\Order;
use Modules\Order\Models\OrderProduct;
use Modules\Order\Models\OrderTax;
use Modules\Pos\Models\PosRegister;
use Modules\Printer\app\Factories\OrderResourceFactory;
use Modules\Printer\Contracts\PrintContentFactoryInterface;
use Modules\Printer\Models\Printer;

class PrintWaiterContentFactory implements PrintContentFactoryInterface
{

    /** @inheritDoc */
    public function relations(): array
    {
        return [
            "customer",
            "products",
            "taxes",
            "table:id,name",
            "discount",
        ];
    }

    /** @inheritDoc */
    public function resource(Order $order): array
    {
        return [
            "order" => OrderResourceFactory::order($order),
            "customer" => OrderResourceFactory::customer($order),
            "table" => !is_null($order->table) ? OrderResourceFactory::table($order->table) : null,
            "discount" => !is_null($order->discount) ? OrderResourceFactory::discount($order->discount) : null,
            "taxes" => $order->taxes->map(fn(OrderTax $orderTax) => OrderResourceFactory::tax($orderTax)),
            "products" => $order->products->map(fn(OrderProduct $product) => OrderResourceFactory::product($product)),
        ];
    }

    /** @inheritDoc */
    public function printers(int|array $specificIds): array|Printer|null
    {
        $register = PosRegister::query()
            ->with("waiterPrinter")
            ->where('id', $specificIds)
            ->first();

        return $register?->waiterPrinter;
    }
}
