<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class PostCheckoutSessionsBodyPaymentMethodOptionsSofort extends DTO
{
    public SetupFutureUsage2 $setup_future_usage;
}
