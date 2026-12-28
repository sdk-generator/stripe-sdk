<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ThreeDSecureStandaloneResourceInstallment extends DTO
{
    public int $amount;

    #[Required]
    public ThreeDSecureStandaloneResourceExpiry $expiry;

    #[Wire('interval')]
    public const string INTERVAL = 'day';

    #[Required]
    public int $interval_count;

    #[Required]
    public int $number;
}
