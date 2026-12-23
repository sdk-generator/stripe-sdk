<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Unit2;

final class PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataDeliveryEstimateMaximum extends DTO
{
    #[Required]
    public Unit2 $unit;

    #[Required]
    public int $value;
}
