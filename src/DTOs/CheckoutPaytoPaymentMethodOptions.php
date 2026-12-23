<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutPaytoPaymentMethodOptionsSetupFutureUsage;

final class CheckoutPaytoPaymentMethodOptions extends DTO
{
    public MandateOptionsPayto $mandate_options;

    public CheckoutPaytoPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
