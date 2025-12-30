<?php

namespace Modules\Invoice\Services\InvoiceNumberGenerator;

use Modules\Branch\Models\Branch;
use Modules\Invoice\Models\Invoice;

class InvoiceNumberGeneratorService implements InvoiceNumberGeneratorServiceInterface
{
    /** @inheritDoc */
    public function generate(Branch $branch, string $prefix = "INV"): array
    {
        $last = Invoice::query()
            ->whereHas("seller", fn($q) => $q->where("cr_number", $branch->registration_number))
            ->lockForUpdate()
            ->max('invoice_counter') ?? 0;

        $next = $last + 1;

        return [
            'counter' => $next,
            'number' => sprintf('%s-%02d-%05d', strtoupper($prefix), $branch->id, $next),
        ];
    }
}
