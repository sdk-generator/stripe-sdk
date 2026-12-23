<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmountTaxDisplay;

final class PostInvoicesInvoiceBodyRendering extends DTO
{
    public AmountTaxDisplay $amount_tax_display;

    public PostInvoicesInvoiceBodyRenderingPdf $pdf;

    #[Length(max: 5000)]
    public string $template;

    public int|string $template_version;
}
