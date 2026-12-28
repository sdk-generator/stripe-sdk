<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\Post\ShippingCost\ShippingRateData;

final class ShippingCost extends DTO
{
    #[Length(max: 5000)]
    public string $shipping_rate;

    public ShippingRateData $shipping_rate_data;
}
