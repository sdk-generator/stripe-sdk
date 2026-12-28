<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\Channel;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceThreeRiDetailsType;

final class ThreeRI extends DTO
{
    #[Required, Length(max: 5000)]
    public string $previous_authentication;

    #[Required]
    public ThreeDSecureStandaloneResourceThreeRiDetailsType $type;
}
