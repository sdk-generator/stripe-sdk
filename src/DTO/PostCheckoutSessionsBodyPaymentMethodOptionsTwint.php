<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage3;

final class PostCheckoutSessionsBodyPaymentMethodOptionsTwint extends DTO
{
    public SetupFutureUsage3 $setup_future_usage;
}
