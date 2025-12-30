<?php

namespace Modules\Printer\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;
use Modules\Core\Http\Requests\Request;
use Modules\Printer\Enum\PrinterConnectionType;
use Modules\Printer\Enum\PrinterPaperSize;
use Modules\Printer\Enum\PrinterSpoolerColorMode;
use Modules\Printer\Enum\PrinterSpoolerOrientation;
use Modules\Printer\Enum\PrinterSpoolerSide;
use Modules\Printer\Enum\PrinterUsbRawEndpoint;

class SavePrinterRequest extends Request
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            ...$this->getTranslationRules([
                "name" => "required|string|max:255",
            ]),
            ...$this->getBranchRule(),
            "connection_type" => ["required", "string", Rule::enum(PrinterConnectionType::class)],
            "is_active" => "required|boolean",
            'options' => "required|array",
            'options.paper_size' => ['nullable', Rule::enum(PrinterPaperSize::class)],
            ...$this->printerTypeRules(),
        ];
    }

    /**
     * Printer type rules
     *
     * @return array
     */
    protected function printerTypeRules(): array
    {
        return match ($this->input('connection_type')) {
            PrinterConnectionType::Tcp->value => [
                'options.host' => "required|max:255",
                'options.port' => "required|integer|min:1|max:65535",
                'options.copies' => "nullable|integer|min:1|max:5",
                'options.timeout_ms' => 'nullable|integer|min:3000|max:30000',
                'options.retries' => 'nullable|min:0|max:5',
                'options.cut_paper' => "required|boolean",
                'options.beep' => "required|boolean",
                'options.open_cash_drawer' => "required|boolean",
            ],
            PrinterConnectionType::Spooler->value => [
                'options.spooler_name' => "required|string|max:255",
                'options.host' => "nullable|max:255",
                'options.copies' => "nullable|integer|min:1|max:5",
                'options.timeout_ms' => 'nullable|integer|min:3000|max:30000',
                'options.sides' => ['nullable', Rule::enum(PrinterSpoolerSide::class)],
                'options.color_mode' => ['nullable', Rule::enum(PrinterSpoolerColorMode::class)],
                'options.raw' => "required|boolean",
                'options.orientation' => ['nullable', Rule::enum(PrinterSpoolerOrientation::class)],
                'options.margins' => "required|array",
                'options.margins.top' => "nullable|integer|min:0|max:30",
                'options.margins.right' => "nullable|integer|min:0|max:30",
                'options.margins.bottom' => "nullable|integer|min:0|max:30",
                'options.margins.left' => "nullable|integer|min:0|max:30",
                'options.fallback_text_mode' => "required|boolean",
            ],
            PrinterConnectionType::UsbRaw->value => [
                'options.vendor_id' => "required|regex:/^0x[0-9a-fA-F]+$/",
                'options.product_id' => "required|regex:/^0x[0-9a-fA-F]+$/",
                'options.endpoint' => ['nullable', Rule::enum(PrinterUsbRawEndpoint::class)],
                'options.interface_index' => "nullable|integer|min:0",
                'options.detach_kernel_driver' => "required|boolean",
                'options.copies' => "nullable|integer|min:1|max:5",
                'options.timeout_ms' => "nullable|integer|min:3000|max:30000",
            ],
            default => [],
        };
    }

    /** @inheritDoc */
    protected function availableAttributes(): string
    {
        return "printer::attributes.printers";
    }
}
