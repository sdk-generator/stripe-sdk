<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType;

final class PaymentMethodDetailsAchDebit extends DTO
{
    public ?InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    #[Length(max: 5000), NullableField]
    public ?string $routing_number;
}
