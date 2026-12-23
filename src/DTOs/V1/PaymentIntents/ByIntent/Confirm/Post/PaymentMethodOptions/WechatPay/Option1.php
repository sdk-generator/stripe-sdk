<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\WechatPay;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\WechatPay\{
    Option1Client, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    #[Length(max: 5000)]
    public string $app_id;

    public Option1Client $client;

    public Option1SetupFutureUsage $setup_future_usage;
}
