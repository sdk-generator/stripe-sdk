<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\BoletoSetupFutureUsage;

final class Boleto extends DTO
{
    public int $expires_after_days;

    public BoletoSetupFutureUsage $setup_future_usage;
}
