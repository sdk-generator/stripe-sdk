<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\DeliveryEstimate\{
    Maximum, Minimum
};

final class DeliveryEstimate extends DTO
{
    public Maximum $maximum;

    public Minimum $minimum;
}
