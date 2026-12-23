<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\Meters\ById;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Length(max: 250)]
    public string $display_name;

    public StringMap $expand;
}
