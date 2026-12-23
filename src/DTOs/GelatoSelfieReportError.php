<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code6;

final class GelatoSelfieReportError extends DTO
{
    public ?Code6 $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
