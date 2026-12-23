<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage7;

final class PostCheckoutSessionsBodyPaymentMethodOptionsUpi extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsUpiMandateOptions $mandate_options;

    public SetupFutureUsage7 $setup_future_usage;
}
