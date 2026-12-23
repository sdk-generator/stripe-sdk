<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceDataShareDetailsType;

final class ThreeDSecureStandaloneResourceDataShareDetails extends DTO
{
    #[Required]
    public ThreeDSecureStandaloneResourceDataShareDetailsType $type;
}
