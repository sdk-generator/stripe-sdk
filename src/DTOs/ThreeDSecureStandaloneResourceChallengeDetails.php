<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type86;

final class ThreeDSecureStandaloneResourceChallengeDetails extends DTO
{
    #[Required]
    public Type86 $type;
}
