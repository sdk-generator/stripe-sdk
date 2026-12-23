<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSwishOption1 extends DTO
{
    public string $reference;

    public SetupFutureUsage2 $setup_future_usage;
}
