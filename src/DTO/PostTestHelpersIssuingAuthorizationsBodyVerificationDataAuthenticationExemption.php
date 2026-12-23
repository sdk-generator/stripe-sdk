<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{ClaimedBy, Type41};

final class PostTestHelpersIssuingAuthorizationsBodyVerificationDataAuthenticationExemption extends DTO
{
    #[Required]
    public ClaimedBy $claimed_by;

    #[Required]
    public Type41 $type;
}
