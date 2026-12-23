<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage;

final class PostCheckoutSessionsBodyPaymentMethodOptionsBoleto extends DTO
{
    public int $expires_after_days;

    public SetupFutureUsage $setup_future_usage;
}
