<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData\{
    AuthenticationExemptionClaimedBy, AuthenticationExemptionType
};

final class AuthenticationExemption extends DTO
{
    #[Required]
    public AuthenticationExemptionClaimedBy $claimed_by;

    #[Required]
    public AuthenticationExemptionType $type;
}
