<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\Meters\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BillingMeterResourceAggregationSettingsFormula;

final class DefaultAggregation extends DTO
{
    #[Required]
    public BillingMeterResourceAggregationSettingsFormula $formula;
}
