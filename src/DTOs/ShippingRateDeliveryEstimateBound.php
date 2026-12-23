<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Unit2;

final class ShippingRateDeliveryEstimateBound extends DTO
{
    #[Required]
    public Unit2 $unit;

    #[Required]
    public int $value;
}
