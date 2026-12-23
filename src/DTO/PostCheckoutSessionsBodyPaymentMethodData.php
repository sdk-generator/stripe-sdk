<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AllowRedisplay;

final class PostCheckoutSessionsBodyPaymentMethodData extends DTO
{
    public AllowRedisplay $allow_redisplay;
}
