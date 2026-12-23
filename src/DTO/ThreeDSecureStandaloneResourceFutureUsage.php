<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type89;

final class ThreeDSecureStandaloneResourceFutureUsage extends DTO
{
    public ThreeDSecureStandaloneResourceInstallment $installment;

    public ThreeDSecureStandaloneResourceRecurring $recurring;

    #[Required]
    public Type89 $type;
}
