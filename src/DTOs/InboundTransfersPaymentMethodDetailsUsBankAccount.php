<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AccountHolderType, AccountType};

final class InboundTransfersPaymentMethodDetailsUsBankAccount extends DTO
{
    public ?AccountHolderType $account_holder_type;

    public ?AccountType $account_type;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    public string|Mandate $mandate;

    #[Wire('network')]
    public const string NETWORK = 'ach';

    #[Length(max: 5000), NullableField]
    public ?string $routing_number;
}
