<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class SourceRedirectFlow extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $failure_reason;

    #[Required, Length(max: 5000)]
    public string $return_url;

    #[Required, Length(max: 5000)]
    public string $status;

    #[Required, Length(max: 2048)]
    public string $url;
}
