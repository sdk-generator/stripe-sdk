<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\CryptoSetupFutureUsage;

final class Crypto extends DTO
{
    public CryptoSetupFutureUsage $setup_future_usage;
}
