<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Interval7;

final class PostThreeDSecureAuthenticationsBodyFutureUsageRecurring extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public PostThreeDSecureAuthenticationsBodyFutureUsageRecurringExpiry $expiry;

    public Interval7 $interval;

    public int $interval_count;
}
