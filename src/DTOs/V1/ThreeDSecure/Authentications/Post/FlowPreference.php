<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FlowPreference\{Challenge, DataShare, Frictionless};
use \StripeSDK\Enums\ThreeDSecureStandaloneResourceFlowPreferenceType;

final class FlowPreference extends DTO
{
    public Challenge $challenge;

    public DataShare $data_share;

    public Frictionless $frictionless;

    #[Required]
    public ThreeDSecureStandaloneResourceFlowPreferenceType $type;
}
