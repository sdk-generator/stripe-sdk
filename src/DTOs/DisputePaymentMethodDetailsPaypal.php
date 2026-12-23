<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class DisputePaymentMethodDetailsPaypal extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $case_id;

    #[Length(max: 5000), NullableField]
    public ?string $reason_code;
}
