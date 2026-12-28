<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\ById;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    public int|string $expires_at;

    public StringMap $metadata;
}
