<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type84;

final class PostThreeDSecureAuthenticationsBodyFlowPreferenceChallenge extends DTO
{
    #[Required]
    public Type84 $type;
}
