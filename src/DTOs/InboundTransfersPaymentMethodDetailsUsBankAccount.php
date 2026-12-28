<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType,
    InboundTransfersPaymentMethodDetailsUsBankAccountAccountType
};

final class InboundTransfersPaymentMethodDetailsUsBankAccount extends DTO
{
    public ?InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    public ?InboundTransfersPaymentMethodDetailsUsBankAccountAccountType $account_type;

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
