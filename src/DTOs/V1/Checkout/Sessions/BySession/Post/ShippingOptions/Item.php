<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData;

final class Item extends DTO
{
    #[Length(max: 5000)]
    public string $shipping_rate;

    public ShippingRateData $shipping_rate_data;
}
