<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage7;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsUpiOption1 extends DTO
{
    public PostPaymentIntentsIntentBodyPaymentMethodOptionsUpiOption1MandateOptions $mandate_options;

    public SetupFutureUsage7 $setup_future_usage;
}
