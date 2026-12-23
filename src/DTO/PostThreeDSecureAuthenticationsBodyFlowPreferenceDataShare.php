<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type86;

final class PostThreeDSecureAuthenticationsBodyFlowPreferenceDataShare extends DTO
{
    #[Required]
    public Type86 $type;
}
