<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1\ShippingRateData\DeliveryEstimate;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\ByInvoice\Post\ShippingCost\Option1\ShippingRateData\DeliveryEstimate\MinimumUnit;

final class Minimum extends DTO
{
    #[Required]
    public MinimumUnit $unit;

    #[Required]
    public int $value;
}
