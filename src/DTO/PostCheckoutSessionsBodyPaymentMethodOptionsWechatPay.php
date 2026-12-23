<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Client, SetupFutureUsage2};

final class PostCheckoutSessionsBodyPaymentMethodOptionsWechatPay extends DTO
{
    #[Length(max: 5000)]
    public string $app_id;

    #[Required]
    public Client $client;

    public SetupFutureUsage2 $setup_future_usage;
}
