<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Client, SetupFutureUsage2};

final class WechatPay extends DTO
{
    #[Length(max: 5000)]
    public string $app_id;

    #[Required]
    public Client $client;

    public SetupFutureUsage2 $setup_future_usage;
}
