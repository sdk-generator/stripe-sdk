<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class BillingBillResourceInvoicingPricingPricing extends DTO
{
    public BillingBillResourceInvoicingPricingPricingPriceDetails $price_details;

    #[Wire('type')]
    public const string TYPE = 'price_details';

    public ?string $unit_amount_decimal;
}
