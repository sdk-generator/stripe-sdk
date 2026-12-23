<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PayoutsTraceId extends DTO
{
    #[Required, Length(max: 5000)]
    public string $status;

    #[Length(max: 5000), NullableField]
    public ?string $value;
}
