<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceFutureUsageType;

final class ThreeDSecureStandaloneResourceFutureUsage extends DTO
{
    public ThreeDSecureStandaloneResourceInstallment $installment;

    public ThreeDSecureStandaloneResourceRecurring $recurring;

    #[Required]
    public ThreeDSecureStandaloneResourceFutureUsageType $type;
}
