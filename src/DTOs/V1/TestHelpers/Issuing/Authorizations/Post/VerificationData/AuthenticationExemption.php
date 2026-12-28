<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    IssuingAuthorizationAuthenticationExemptionClaimedBy, IssuingAuthorizationAuthenticationExemptionType
};

final class AuthenticationExemption extends DTO
{
    #[Required]
    public IssuingAuthorizationAuthenticationExemptionClaimedBy $claimed_by;

    #[Required]
    public IssuingAuthorizationAuthenticationExemptionType $type;
}
