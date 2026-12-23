<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsPaymentRecordEpsBank;

final class PaymentMethodDetailsPaymentRecordEps extends DTO
{
    public ?PaymentMethodDetailsPaymentRecordEpsBank $bank;

    #[Length(max: 5000), NullableField]
    public ?string $verified_name;
}
