<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceFrictionlessDetailsType;

final class ThreeDSecureStandaloneResourceFrictionlessDetails extends DTO
{
    #[Required]
    public ThreeDSecureStandaloneResourceFrictionlessDetailsType $type;
}
