<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerPortal extends DTO
{
    #[Required]
    public bool $enabled;
}
