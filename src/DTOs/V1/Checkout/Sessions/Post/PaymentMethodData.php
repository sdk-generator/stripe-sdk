<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AllowRedisplay;

final class PaymentMethodData extends DTO
{
    public AllowRedisplay $allow_redisplay;
}
