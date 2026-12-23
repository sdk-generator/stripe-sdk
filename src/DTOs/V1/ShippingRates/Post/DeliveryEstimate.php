<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\ShippingRates\Post\DeliveryEstimate\{Maximum, Minimum};

final class DeliveryEstimate extends DTO
{
    public Maximum $maximum;

    public Minimum $minimum;
}
