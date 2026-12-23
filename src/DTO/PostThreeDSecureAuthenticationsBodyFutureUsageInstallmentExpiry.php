<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type87;

final class PostThreeDSecureAuthenticationsBodyFutureUsageInstallmentExpiry extends DTO
{
    #[Length(max: 5000)]
    public string $date;

    #[Required]
    public Type87 $type;
}
