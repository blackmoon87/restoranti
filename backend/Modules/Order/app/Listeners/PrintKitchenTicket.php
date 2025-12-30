<?php

namespace Modules\Order\Listeners;

use Modules\Order\Enums\OrderStatus;
use Modules\Order\Events\OrderCreated;
use Modules\Order\Events\OrderUpdateStatus;
use Modules\Printer\Services\Dispatcher\PrintDispatcherServiceInterface;
use Throwable;

class PrintKitchenTicket
{
    /**
     * Handle the event.
     * @throws Throwable
     */
    public function handle(OrderCreated|OrderUpdateStatus $event): void
    {
        $status = $event instanceof OrderCreated ? $event->order->status : $event->status;
        $order = $event->order;

        if ($status === OrderStatus::Confirmed && $order->isScheduledForToday()) {
            app(PrintDispatcherServiceInterface::class)->dispatchKitchens($event->order);
        }
    }
}
