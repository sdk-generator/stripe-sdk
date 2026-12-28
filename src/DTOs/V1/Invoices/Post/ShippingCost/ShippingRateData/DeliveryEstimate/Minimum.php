<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post\ShippingCost\ShippingRateData\DeliveryEstimate;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ShippingRateDeliveryEstimateBoundUnit;

final class Minimum extends DTO
{
    #[Required]
    public ShippingRateDeliveryEstimateBoundUnit $unit;

    #[Required]
    public int $value;
}
