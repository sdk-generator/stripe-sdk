<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BillingBillResourceInvoicingPricingPricingPriceDetails extends DTO
{
    #[Required]
    public string|Price $price;

    #[Required, Length(max: 5000)]
    public string $product;
}
