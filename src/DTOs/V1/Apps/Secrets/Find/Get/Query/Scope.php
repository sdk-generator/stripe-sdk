<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Apps\Secrets\Find\Get\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SecretServiceResourceScopeType;

final class Scope extends DTO
{
    #[Required]
    public SecretServiceResourceScopeType $type;

    #[Length(max: 5000)]
    public string $user;
}
