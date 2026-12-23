<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Entitlements\Features;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required, Length(max: 80)]
    public string $lookup_key;

    public StringMap $metadata;

    #[Required, Length(max: 80)]
    public string $name;
}
