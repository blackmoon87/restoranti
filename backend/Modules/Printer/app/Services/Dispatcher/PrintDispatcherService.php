<?php

namespace Modules\Printer\Services\Dispatcher;

use Arr;
use Modules\Order\Models\Order;
use Modules\Printer\app\Factories\PrintContentFactory;
use Modules\Printer\Enum\PrintContentType;
use Modules\Printer\Enum\PrinterPaperSize;
use Modules\Printer\Models\Printer;
use Modules\Printer\Models\PrintJob;
use Modules\Printer\Services\Render\PrintRenderServiceInterface;
use Throwable;

readonly class PrintDispatcherService implements PrintDispatcherServiceInterface
{
    /**
     * Create a new instance of PrintDispatcherService
     *
     * @param PrintRenderServiceInterface $renderer
     */
    public function __construct(private PrintRenderServiceInterface $renderer)
    {
    }

    /** @inheritDoc */
    public function dispatchBill(Order $order, ?int $registerId = null): void
    {
        $this->dispatch($order, PrintContentType::Bill, $registerId);
    }

    /** @inheritDoc */
    public function dispatch(Order $order, PrintContentType $type, ?int $specificId = null): void
    {
        $factory = PrintContentFactory::resolve($type);

        $order->load($factory->relations());
        $payload = $factory->resource($order);

        if ($type == PrintContentType::Kitchen) {
            $kitchenIds = collect($payload['kitchens'])->keys()->all();
            $printers = $factory->printers(Arr::wrap($specificId ?: $kitchenIds));
            $kitchens = $payload["kitchens"];
            unset($payload["kitchens"]);
            foreach ($printers as $userId => $printer) {
                $products = $kitchens[$userId] ?? null;
                if (!empty($products)) {
                    $this->createPrintJob($printer, $order->branch_id, $type, [...$payload, "products" => $products]);
                }
            }
        } else {
            $printer = $factory->printers($specificId ?: $order->pos_register_id);
            if ($printer) {
                $this->createPrintJob($printer, $order->branch_id, $type, $payload);
            }
        }

    }

    /**
     * Create print Job
     *
     * @param Printer $printer
     * @param int $branchId
     * @param PrintContentType $type
     * @param array $payload
     * @return void
     * @throws Throwable
     */
    private function createPrintJob(Printer $printer, int $branchId, PrintContentType $type, array $payload): void
    {
        $config = $printer->mapPrinterConfig();
        $paperSize = PrinterPaperSize::tryFrom(data_get($config, 'settings.media'))
            ?? PrinterPaperSize::Paper80mm;

        PrintJob::query()
            ->create([
                'branch_id' => $branchId,
                'printer_config' => $config,
                'rendered_bytes' => $this->renderer->renderToBase64($type, $payload, $paperSize),
            ]);
    }

    /** @inheritDoc */
    public function dispatchInvoice(Order $order, ?int $registerId = null): void
    {
        $this->dispatch($order, PrintContentType::Invoice, $registerId);
    }

    /** @inheritDoc */
    public function dispatchDelivery(Order $order, ?int $registerId = null): void
    {
        $this->dispatch($order, PrintContentType::Delivery, $registerId);
    }

    /** @inheritDoc */
    public function dispatchWaiter(Order $order, ?int $registerId = null): void
    {
        $this->dispatch($order, PrintContentType::Waiter, $registerId);
    }

    /** @inheritDoc */
    public function dispatchKitchens(Order $order, ?int $kitchenId = null): void
    {
        $this->dispatch($order, PrintContentType::Kitchen, $kitchenId);
    }
}
