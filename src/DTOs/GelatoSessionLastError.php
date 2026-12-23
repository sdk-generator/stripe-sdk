<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\GelatoSessionLastErrorCode;

final class GelatoSessionLastError extends DTO
{
    public ?GelatoSessionLastErrorCode $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
