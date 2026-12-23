<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code7;

final class GelatoSessionLastError extends DTO
{
    public ?Code7 $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
