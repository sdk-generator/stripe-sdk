<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CheckoutLinkPaymentMethodOptionsCaptureMethod, CheckoutLinkPaymentMethodOptionsSetupFutureUsage};

final class CheckoutLinkPaymentMethodOptions extends DTO
{
    public CheckoutLinkPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutLinkPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
