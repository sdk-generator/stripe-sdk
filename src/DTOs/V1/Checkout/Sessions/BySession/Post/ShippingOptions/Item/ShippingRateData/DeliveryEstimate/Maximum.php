<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\DeliveryEstimate;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\DeliveryEstimate\MaximumUnit;

final class Maximum extends DTO
{
    #[Required]
    public MaximumUnit $unit;

    #[Required]
    public int $value;
}
