<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsAmazonPayCaptureMethod, PaymentMethodOptionsAmazonPaySetupFutureUsage};

final class PaymentMethodOptionsAmazonPay extends DTO
{
    public PaymentMethodOptionsAmazonPayCaptureMethod $capture_method;

    public PaymentMethodOptionsAmazonPaySetupFutureUsage $setup_future_usage;
}
