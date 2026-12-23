<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentMethodOptionsAfterpayClearpayCaptureMethod, PaymentMethodOptionsAfterpayClearpaySetupFutureUsage
};

final class PaymentMethodOptionsAfterpayClearpay extends DTO
{
    public PaymentMethodOptionsAfterpayClearpayCaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    public PaymentMethodOptionsAfterpayClearpaySetupFutureUsage $setup_future_usage;
}
