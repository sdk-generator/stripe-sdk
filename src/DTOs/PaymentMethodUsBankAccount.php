<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodUsBankAccountAccountHolderType, PaymentMethodUsBankAccountAccountType};

final class PaymentMethodUsBankAccount extends DTO
{
    public ?PaymentMethodUsBankAccountAccountHolderType $account_holder_type;

    public ?PaymentMethodUsBankAccountAccountType $account_type;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000), NullableField]
    public ?string $financial_connections_account;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    public ?UsBankAccountNetworks $networks;

    #[Length(max: 5000), NullableField]
    public ?string $routing_number;

    public ?PaymentMethodUsBankAccountStatusDetails $status_details;
}
