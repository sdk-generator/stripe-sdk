<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage6;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPaytoOption1 extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPaytoOption1MandateOptions $mandate_options;

    public SetupFutureUsage6 $setup_future_usage;
}
