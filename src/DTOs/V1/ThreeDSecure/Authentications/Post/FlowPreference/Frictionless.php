<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FlowPreference;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceFrictionlessDetailsType;

final class Frictionless extends DTO
{
    #[Required]
    public ThreeDSecureStandaloneResourceFrictionlessDetailsType $type;
}
