<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\AutomaticTax\Liability;

final class AutomaticTax extends DTO
{
    #[Required]
    public bool $enabled;

    public Liability $liability;
}
