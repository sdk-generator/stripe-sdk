<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type90;

final class ThreeDSecureStandaloneResourceFlowPreference extends DTO
{
    public ThreeDSecureStandaloneResourceChallengeDetails $challenge;

    public ThreeDSecureStandaloneResourceDataShareDetails $data_share;

    public ThreeDSecureStandaloneResourceFrictionlessDetails $frictionless;

    #[Required]
    public Type90 $type;
}
