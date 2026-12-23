<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Client, SetupFutureUsage2};

final class CheckoutWechatPayPaymentMethodOptions extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $app_id;

    public ?Client $client;

    public SetupFutureUsage2 $setup_future_usage;
}
