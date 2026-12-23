<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code3;

final class GelatoEmailReportError extends DTO
{
    public ?Code3 $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
