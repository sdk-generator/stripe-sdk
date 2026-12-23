<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type92;

final class ThreeDSecureStandaloneResourceFutureUsage extends DTO
{
    public ThreeDSecureStandaloneResourceInstallment $installment;

    public ThreeDSecureStandaloneResourceRecurring $recurring;

    #[Required]
    public Type92 $type;
}
