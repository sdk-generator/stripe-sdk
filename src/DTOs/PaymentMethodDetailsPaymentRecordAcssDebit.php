<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordAcssDebit extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000)]
    public string $expected_debit_date;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $institution_number;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    #[Length(max: 5000)]
    public string $mandate;

    #[Length(max: 5000), NullableField]
    public ?string $transit_number;
}
