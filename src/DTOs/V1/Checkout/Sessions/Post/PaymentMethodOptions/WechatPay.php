<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CheckoutAffirmPaymentMethodOptionsSetupFutureUsage, CheckoutWechatPayPaymentMethodOptionsClient};

final class WechatPay extends DTO
{
    #[Length(max: 5000)]
    public string $app_id;

    #[Required]
    public CheckoutWechatPayPaymentMethodOptionsClient $client;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
