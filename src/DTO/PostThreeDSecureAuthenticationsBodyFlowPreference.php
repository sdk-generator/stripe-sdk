<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type90;

final class PostThreeDSecureAuthenticationsBodyFlowPreference extends DTO
{
    public PostThreeDSecureAuthenticationsBodyFlowPreferenceChallenge $challenge;

    public PostThreeDSecureAuthenticationsBodyFlowPreferenceDataShare $data_share;

    public PostThreeDSecureAuthenticationsBodyFlowPreferenceFrictionless $frictionless;

    #[Required]
    public Type90 $type;
}
