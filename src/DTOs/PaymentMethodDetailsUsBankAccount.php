<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodDetailsUsBankAccountAccountHolderType, PaymentMethodDetailsUsBankAccountAccountType};

final class PaymentMethodDetailsUsBankAccount extends DTO
{
    public ?PaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    public ?PaymentMethodDetailsUsBankAccountAccountType $account_type;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000)]
    public string $expected_debit_date;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    public string|Mandate $mandate;

    #[Length(max: 5000), NullableField]
    public ?string $payment_reference;

    #[Length(max: 5000), NullableField]
    public ?string $routing_number;
}
