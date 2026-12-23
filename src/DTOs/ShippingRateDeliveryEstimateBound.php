<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ShippingRateDeliveryEstimateBoundUnit;

final class ShippingRateDeliveryEstimateBound extends DTO
{
    #[Required]
    public ShippingRateDeliveryEstimateBoundUnit $unit;

    #[Required]
    public int $value;
}
