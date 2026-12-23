<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsSatispayCaptureMethod, PaymentMethodOptionsSatispaySetupFutureUsage};

final class PaymentMethodOptionsSatispay extends DTO
{
    public PaymentMethodOptionsSatispayCaptureMethod $capture_method;

    public PaymentMethodOptionsSatispaySetupFutureUsage $setup_future_usage;
}
