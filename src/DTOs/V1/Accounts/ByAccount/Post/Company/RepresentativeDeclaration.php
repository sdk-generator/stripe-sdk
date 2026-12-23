<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Company;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class RepresentativeDeclaration extends DTO
{
    public int $date;

    public string $ip;

    #[Length(max: 5000)]
    public string $user_agent;
}
