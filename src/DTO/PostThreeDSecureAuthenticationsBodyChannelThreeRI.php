<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type93;

final class PostThreeDSecureAuthenticationsBodyChannelThreeRI extends DTO
{
    #[Required, Length(max: 5000)]
    public string $previous_authentication;

    #[Required]
    public Type93 $type;
}
