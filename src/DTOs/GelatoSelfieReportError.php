<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\GelatoSelfieReportErrorCode;

final class GelatoSelfieReportError extends DTO
{
    public ?GelatoSelfieReportErrorCode $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
