<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\ById;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public string|int $active_from;

    public StringMap $expand;

    public string|int $expires_at;
}
