<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Authorizations\ByAuthorization\Decline;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    public string|stdClass $metadata;
}
