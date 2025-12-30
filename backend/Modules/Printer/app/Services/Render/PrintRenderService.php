<?php

namespace Modules\Printer\Services\Render;

use Illuminate\View\View;
use Modules\Printer\Enum\PrintContentType;
use Modules\Printer\Enum\PrinterPaperSize;
use Modules\Printer\Services\Render\Templates\TemplateBuilder;
use Spatie\Browsershot\Browsershot;


class PrintRenderService implements PrintRenderServiceInterface
{
    /** @inheritDoc */
    public function renderToBase64(
        PrintContentType $type,
        array            $payload,
        PrinterPaperSize $paperSize = PrinterPaperSize::Paper80mm
    ): string
    {
        return base64_encode($this->renderToImage($type, $payload, $paperSize));
    }

    /** @inheritDoc */
    public function renderToImage(
        PrintContentType $type,
        array            $payload,
        PrinterPaperSize $paperSize = PrinterPaperSize::Paper80mm
    ): string
    {
        $profile = config("printer.media_profiles." . $paperSize->value, []);
        $pixelWidth = (int)($profile['pixel_width'] ?? 302);

        return Browsershot::html($this->renderToHtml($type, $payload, $paperSize))
            ->emulateMedia('screen')
            ->setScreenshotType('png')
            ->windowSize($pixelWidth, 800)
            ->deviceScaleFactor(1)
            ->fullPage()
            ->setOption('omitBackground', false)
            ->screenshot();
    }

    /** @inheritDoc */
    public function renderToHtml(
        PrintContentType $type,
        array            $payload,
        PrinterPaperSize $paperSize = PrinterPaperSize::Paper80mm
    ): string
    {
        return $this->build($type, $payload, $paperSize)->render();
    }

    /** @inheritDoc */
    public function build(
        PrintContentType $type,
        array            $payload,
        PrinterPaperSize $paperSize = PrinterPaperSize::Paper80mm
    ): View
    {
        return (new TemplateBuilder())->build($type, $payload, $paperSize);
    }
}
