<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\AccountSessions\Post\Components;

final class Post extends DTO
{
    #[Required]
    public string $account;

    #[Required]
    public Components $components;

    public StringMap $expand;
}
