<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Increment;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public int $increment_amount;

    public bool $is_amount_controllable;
}
