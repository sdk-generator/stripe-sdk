<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Formula;

final class BillingMeterResourceAggregationSettings extends DTO
{
    #[Required]
    public Formula $formula;
}
