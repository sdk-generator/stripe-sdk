<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    OutboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType,
    OutboundTransfersPaymentMethodDetailsUsBankAccountAccountType,
    OutboundTransfersPaymentMethodDetailsUsBankAccountNetwork
};

final class OutboundTransfersPaymentMethodDetailsUsBankAccount extends DTO
{
    public ?OutboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    public ?OutboundTransfersPaymentMethodDetailsUsBankAccountAccountType $account_type;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    public string|Mandate $mandate;

    #[Required]
    public OutboundTransfersPaymentMethodDetailsUsBankAccountNetwork $network;

    #[Length(max: 5000), NullableField]
    public ?string $routing_number;
}
