<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage3;

final class PostCheckoutSessionsBodyPaymentMethodOptionsPayto extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsPaytoMandateOptions $mandate_options;

    public SetupFutureUsage3 $setup_future_usage;
}
