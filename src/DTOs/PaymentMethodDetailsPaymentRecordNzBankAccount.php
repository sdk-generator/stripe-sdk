<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordNzBankAccount extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $account_holder_name;

    #[Required, Length(max: 5000)]
    public string $bank_code;

    #[Required, Length(max: 5000)]
    public string $bank_name;

    #[Required, Length(max: 5000)]
    public string $branch_code;

    #[Length(max: 5000)]
    public string $expected_debit_date;

    #[Required, Length(max: 5000)]
    public string $last4;

    #[Length(max: 5000), NullableField]
    public ?string $suffix;
}
