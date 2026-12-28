<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CardAllowRedisplay;

final class PaymentMethodData extends DTO
{
    public CardAllowRedisplay $allow_redisplay;
}
