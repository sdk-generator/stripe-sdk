<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordGiropay extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $bank_code;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000), NullableField]
    public ?string $bic;

    #[Length(max: 5000), NullableField]
    public ?string $verified_name;
}
