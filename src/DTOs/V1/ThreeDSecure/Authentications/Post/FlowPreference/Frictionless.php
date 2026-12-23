<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FlowPreference;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\ThreeDSecure\Authentications\Post\FlowPreference\FrictionlessType;

final class Frictionless extends DTO
{
    #[Required]
    public FrictionlessType $type;
}
