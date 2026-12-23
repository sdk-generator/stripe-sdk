<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectPaymentMethod\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectPaymentMethod\Post\CollectConfig\Tipping;
use \StripeSDK\Enums\V1\Terminal\Readers\ByReader\CollectPaymentMethod\Post\CollectConfigAllowRedisplay;

final class CollectConfig extends DTO
{
    public CollectConfigAllowRedisplay $allow_redisplay;

    public bool $enable_customer_cancellation;

    public bool $skip_tipping;

    public Tipping $tipping;
}
