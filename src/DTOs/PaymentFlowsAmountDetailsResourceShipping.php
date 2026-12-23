<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentFlowsAmountDetailsResourceShipping extends DTO
{
    public ?int $amount;

    #[Length(max: 5000), NullableField]
    public ?string $from_postal_code;

    #[Length(max: 5000), NullableField]
    public ?string $to_postal_code;
}
