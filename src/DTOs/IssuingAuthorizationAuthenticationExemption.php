<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    IssuingAuthorizationAuthenticationExemptionClaimedBy, IssuingAuthorizationAuthenticationExemptionType
};

final class IssuingAuthorizationAuthenticationExemption extends DTO
{
    #[Required]
    public IssuingAuthorizationAuthenticationExemptionClaimedBy $claimed_by;

    #[Required]
    public IssuingAuthorizationAuthenticationExemptionType $type;
}
