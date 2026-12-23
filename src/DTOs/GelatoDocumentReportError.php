<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code2;

final class GelatoDocumentReportError extends DTO
{
    public ?Code2 $code;

    #[Length(max: 5000), NullableField]
    public ?string $reason;
}
