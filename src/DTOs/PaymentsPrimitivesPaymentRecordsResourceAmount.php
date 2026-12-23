<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentsPrimitivesPaymentRecordsResourceAmount extends DTO
{
    #[Required]
    public string $currency;

    #[Required]
    public int $value;
}
