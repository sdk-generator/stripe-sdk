<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodDataAllowRedisplay;

final class PaymentMethodData extends DTO
{
    public PaymentMethodDataAllowRedisplay $allow_redisplay;
}
