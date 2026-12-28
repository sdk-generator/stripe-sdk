<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\GelatoIdNumberReportErrorCode;

final class GelatoIdNumberReportError extends DTO
{
    public ?GelatoIdNumberReportErrorCode $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
