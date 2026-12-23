<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostFileLinksLinkBody extends DTO
{
    public StringMap $expand;

    public string|int $expires_at;

    public string|stdClass $metadata;
}
