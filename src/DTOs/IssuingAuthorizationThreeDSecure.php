<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingAuthorizationThreeDSecureResult;

final class IssuingAuthorizationThreeDSecure extends DTO
{
    #[Required]
    public IssuingAuthorizationThreeDSecureResult $result;
}
