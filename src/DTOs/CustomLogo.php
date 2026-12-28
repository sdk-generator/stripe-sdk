<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class CustomLogo extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $content_type;

    #[Required, Length(max: 5000)]
    public string $url;
}
