<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData\ThreeDSecureResult;

final class ThreeDSecure extends DTO
{
    #[Required]
    public ThreeDSecureResult $result;
}
