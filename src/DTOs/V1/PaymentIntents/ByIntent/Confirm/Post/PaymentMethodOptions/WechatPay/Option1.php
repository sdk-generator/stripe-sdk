<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\WechatPay;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CheckoutAffirmPaymentMethodOptionsSetupFutureUsage, CheckoutWechatPayPaymentMethodOptionsClient};

final class Option1 extends DTO
{
    #[Length(max: 5000)]
    public string $app_id;

    public CheckoutWechatPayPaymentMethodOptionsClient $client;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
