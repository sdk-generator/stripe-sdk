<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1\ShippingRateData;

final class Option1 extends DTO
{
    #[Length(max: 5000)]
    public string $shipping_rate;

    public ShippingRateData $shipping_rate_data;
}
