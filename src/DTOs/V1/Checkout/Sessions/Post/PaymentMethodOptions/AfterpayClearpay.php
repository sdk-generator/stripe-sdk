<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    AfterpayClearpayCaptureMethod, AfterpayClearpaySetupFutureUsage
};

final class AfterpayClearpay extends DTO
{
    public AfterpayClearpayCaptureMethod $capture_method;

    public AfterpayClearpaySetupFutureUsage $setup_future_usage;
}
