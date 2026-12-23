<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FutureUsage;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FutureUsage\Installment\Expiry;
use \StripeSDK\Enums\V1\ThreeDSecure\Authentications\Post\FutureUsage\InstallmentInterval;

final class Installment extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public Expiry $expiry;

    public InstallmentInterval $interval;

    public int $interval_count;

    #[Required]
    public int $number;
}
