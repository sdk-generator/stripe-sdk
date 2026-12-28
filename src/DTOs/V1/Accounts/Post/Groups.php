<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post;

use \SDKRuntime\Models\DTO;

final class Groups extends DTO
{
    public string $payments_pricing;
}
