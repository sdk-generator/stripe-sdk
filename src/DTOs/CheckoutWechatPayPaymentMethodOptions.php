<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutWechatPayPaymentMethodOptionsClient, CheckoutWechatPayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutWechatPayPaymentMethodOptions extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $app_id;

    public ?CheckoutWechatPayPaymentMethodOptionsClient $client;

    public CheckoutWechatPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
