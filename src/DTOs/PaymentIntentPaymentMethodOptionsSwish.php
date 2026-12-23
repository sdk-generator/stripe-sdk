<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentIntentPaymentMethodOptionsSwishSetupFutureUsage;

final class PaymentIntentPaymentMethodOptionsSwish extends DTO
{
    #[Length(max: 35), NullableField]
    public ?string $reference;

    public PaymentIntentPaymentMethodOptionsSwishSetupFutureUsage $setup_future_usage;
}
