<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;

final class ManagedPayments extends DTO
{
    public bool $enabled;
}
