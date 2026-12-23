<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordOxxo extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $number;
}
