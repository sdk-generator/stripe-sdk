<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type92;

final class PostThreeDSecureAuthenticationsBodyFutureUsage extends DTO
{
    public PostThreeDSecureAuthenticationsBodyFutureUsageInstallment $installment;

    public PostThreeDSecureAuthenticationsBodyFutureUsageRecurring $recurring;

    #[Required]
    public Type92 $type;
}
