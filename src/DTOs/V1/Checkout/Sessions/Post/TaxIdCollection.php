<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Required as Required2;

final class TaxIdCollection extends DTO
{
    #[Required]
    public bool $enabled;

    public Required2 $required;
}
