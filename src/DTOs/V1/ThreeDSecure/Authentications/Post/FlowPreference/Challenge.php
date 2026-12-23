<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FlowPreference;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\ThreeDSecure\Authentications\Post\FlowPreference\ChallengeType;

final class Challenge extends DTO
{
    #[Required]
    public ChallengeType $type;
}
