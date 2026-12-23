<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code5;

final class GelatoPhoneReportError extends DTO
{
    public ?Code5 $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
