<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\RenderingOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\RenderingOptions\Option1AmountTaxDisplay;

final class Option1 extends DTO
{
    public Option1AmountTaxDisplay $amount_tax_display;

    #[Length(max: 5000)]
    public string $template;
}
