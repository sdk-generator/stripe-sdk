<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceExpiryType;

final class ThreeDSecureStandaloneResourceExpiry extends DTO
{
    #[Length(max: 5000)]
    public string $date;

    #[Required]
    public ThreeDSecureStandaloneResourceExpiryType $type;
}
