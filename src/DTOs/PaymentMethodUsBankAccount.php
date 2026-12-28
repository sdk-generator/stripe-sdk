<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType,
    InboundTransfersPaymentMethodDetailsUsBankAccountAccountType
};

final class PaymentMethodUsBankAccount extends DTO
{
    public ?InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    public ?InboundTransfersPaymentMethodDetailsUsBankAccountAccountType $account_type;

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
