<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage;

final class CheckoutUpiPaymentMethodOptions extends DTO
{
    public MandateOptionsUpi $mandate_options;

    public SetupFutureUsage $setup_future_usage;
}
