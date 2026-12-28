<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\Rendering\Pdf;
use \StripeSDK\Enums\V1\Invoices\ByInvoice\Post\RenderingAmountTaxDisplay;

final class Rendering extends DTO
{
    public RenderingAmountTaxDisplay $amount_tax_display;

    public Pdf $pdf;

    #[Length(max: 5000)]
    public string $template;

    public int|string $template_version;
}
