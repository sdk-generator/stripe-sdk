<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsWechatPayClient, PaymentMethodOptionsWechatPaySetupFutureUsage};

final class PaymentMethodOptionsWechatPay extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $app_id;

    public ?PaymentMethodOptionsWechatPayClient $client;

    public PaymentMethodOptionsWechatPaySetupFutureUsage $setup_future_usage;
}
