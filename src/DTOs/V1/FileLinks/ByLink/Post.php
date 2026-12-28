<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FileLinks\ByLink;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    public string|int $expires_at;

    public string|stdClass $metadata;
}
