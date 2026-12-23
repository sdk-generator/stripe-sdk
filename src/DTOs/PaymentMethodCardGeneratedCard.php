<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodCardGeneratedCard extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $charge;

    public ?CardGeneratedFromPaymentMethodDetails $payment_method_details;

    public string|SetupAttempt|null $setup_attempt;
}
