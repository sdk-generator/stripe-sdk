<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Entitlements\Features\ById;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public bool $active;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 80)]
    public string $name;
}
