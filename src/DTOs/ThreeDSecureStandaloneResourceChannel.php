<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceChannelType;

final class ThreeDSecureStandaloneResourceChannel extends DTO
{
    public ThreeDSecureStandaloneResourceBrowserDetails $browser;

    public ThreeDSecureStandaloneResourceThreeRiDetails $three_r_i;

    #[Required]
    public ThreeDSecureStandaloneResourceChannelType $type;
}
