<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Formula;

final class PostBillingMetersBodyDefaultAggregation extends DTO
{
    #[Required]
    public Formula $formula;
}
