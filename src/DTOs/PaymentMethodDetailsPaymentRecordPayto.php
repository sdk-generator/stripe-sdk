<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordPayto extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $bsb_number;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    #[Length(max: 5000)]
    public string $mandate;

    #[Length(max: 5000), NullableField]
    public ?string $pay_id;
}
