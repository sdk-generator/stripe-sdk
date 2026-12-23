<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Apps\Secrets\Find\Get\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type65;

final class Scope extends DTO
{
    #[Required]
    public Type65 $type;

    #[Length(max: 5000)]
    public string $user;
}
