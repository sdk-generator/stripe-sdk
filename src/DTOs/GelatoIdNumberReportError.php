<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code4;

final class GelatoIdNumberReportError extends DTO
{
    public ?Code4 $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
