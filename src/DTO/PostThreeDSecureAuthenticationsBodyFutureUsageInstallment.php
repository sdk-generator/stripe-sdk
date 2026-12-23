<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Interval7;

final class PostThreeDSecureAuthenticationsBodyFutureUsageInstallment extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public PostThreeDSecureAuthenticationsBodyFutureUsageInstallmentExpiry $expiry;

    public Interval7 $interval;

    public int $interval_count;

    #[Required]
    public int $number;
}
