<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Apps\Secrets\Find\Get\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Apps\Secrets\Find\Get\Query\ScopeType;

final class Scope extends DTO
{
    #[Required]
    public ScopeType $type;

    #[Length(max: 5000)]
    public string $user;
}
