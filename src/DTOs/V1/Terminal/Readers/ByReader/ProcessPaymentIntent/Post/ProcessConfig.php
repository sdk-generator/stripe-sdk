<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ProcessPaymentIntent\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ProcessPaymentIntent\Post\ProcessConfig\Tipping;
use \StripeSDK\Enums\V1\Terminal\Readers\ByReader\ProcessPaymentIntent\Post\ProcessConfigAllowRedisplay;

final class ProcessConfig extends DTO
{
    public ProcessConfigAllowRedisplay $allow_redisplay;

    public bool $enable_customer_cancellation;

    public string $return_url;

    public bool $skip_tipping;

    public Tipping $tipping;
}
