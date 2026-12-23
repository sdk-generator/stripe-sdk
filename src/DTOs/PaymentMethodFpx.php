<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodFpxBank;

final class PaymentMethodFpx extends DTO
{
    #[Required]
    public PaymentMethodFpxBank $bank;
}
