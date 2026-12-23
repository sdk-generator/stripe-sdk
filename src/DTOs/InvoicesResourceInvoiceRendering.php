<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class InvoicesResourceInvoiceRendering extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $amount_tax_display;

    public ?InvoiceRenderingPdf $pdf;

    #[Length(max: 5000), NullableField]
    public ?string $template;

    public ?int $template_version;
}
