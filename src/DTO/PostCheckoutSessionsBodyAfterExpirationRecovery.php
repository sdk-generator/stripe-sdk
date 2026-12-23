<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodyAfterExpirationRecovery extends DTO
{
    public bool $allow_promotion_codes;

    #[Required]
    public bool $enabled;
}
