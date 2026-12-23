<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ExemptionIndicator;

final class PostThreeDSecureAuthenticationsBodyFlowPreferenceFrictionless extends DTO
{
    #[Required]
    public ExemptionIndicator $type;
}
