<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type91;

final class PostThreeDSecureAuthenticationsBodyFlowPreferenceFrictionless extends DTO
{
    #[Required]
    public Type91 $type;
}
