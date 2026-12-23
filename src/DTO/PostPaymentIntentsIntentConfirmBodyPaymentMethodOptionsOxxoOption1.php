<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsOxxoOption1 extends DTO
{
    public int $expires_after_days;

    public SetupFutureUsage2 $setup_future_usage;
}
