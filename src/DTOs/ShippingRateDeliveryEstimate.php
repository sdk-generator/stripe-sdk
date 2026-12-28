<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ShippingRateDeliveryEstimate extends DTO
{
    public ?ShippingRateDeliveryEstimateBound $maximum;

    public ?ShippingRateDeliveryEstimateBound $minimum;
}
