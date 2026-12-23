<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceChallengeDetailsType;

final class ThreeDSecureStandaloneResourceChallengeDetails extends DTO
{
    #[Required]
    public ThreeDSecureStandaloneResourceChallengeDetailsType $type;
}
