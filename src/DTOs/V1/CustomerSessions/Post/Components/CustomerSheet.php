<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\CustomerSheet\Features;

final class CustomerSheet extends DTO
{
    #[Required]
    public bool $enabled;

    public Features $features;
}
