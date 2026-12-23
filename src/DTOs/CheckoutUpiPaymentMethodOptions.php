<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutUpiPaymentMethodOptionsSetupFutureUsage;

final class CheckoutUpiPaymentMethodOptions extends DTO
{
    public MandateOptionsUpi $mandate_options;

    public CheckoutUpiPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
