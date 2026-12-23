<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage3;

final class CheckoutPaytoPaymentMethodOptions extends DTO
{
    public MandateOptionsPayto $mandate_options;

    public SetupFutureUsage3 $setup_future_usage;
}
