<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\AfterExpiration;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Recovery extends DTO
{
    public bool $allow_promotion_codes;

    #[Required]
    public bool $enabled;
}
