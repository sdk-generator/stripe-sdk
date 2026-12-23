<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordAuBecsDebit extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $bsb_number;

    #[Length(max: 5000)]
    public string $expected_debit_date;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    #[Length(max: 5000)]
    public string $mandate;
}
