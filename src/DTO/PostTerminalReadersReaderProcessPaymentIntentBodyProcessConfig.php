<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AllowRedisplay;

final class PostTerminalReadersReaderProcessPaymentIntentBodyProcessConfig extends DTO
{
    public AllowRedisplay $allow_redisplay;

    public bool $enable_customer_cancellation;

    public string $return_url;

    public bool $skip_tipping;

    public PostTerminalReadersReaderProcessPaymentIntentBodyProcessConfigTipping $tipping;
}
