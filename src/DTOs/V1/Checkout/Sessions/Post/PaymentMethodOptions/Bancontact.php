<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage3;

final class Bancontact extends DTO
{
    public SetupFutureUsage3 $setup_future_usage;
}
