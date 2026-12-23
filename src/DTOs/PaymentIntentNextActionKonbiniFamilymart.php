<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionKonbiniFamilymart extends DTO
{
    #[Length(max: 5000)]
    public string $confirmation_number;

    #[Required, Length(max: 5000)]
    public string $payment_code;
}
