<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsAchCreditTransfer extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $account_number;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000), NullableField]
    public ?string $routing_number;

    #[Length(max: 5000), NullableField]
    public ?string $swift_code;
}
