<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionCustomTextPosition extends DTO
{
    #[Required, Length(max: 1200)]
    public string $message;
}
