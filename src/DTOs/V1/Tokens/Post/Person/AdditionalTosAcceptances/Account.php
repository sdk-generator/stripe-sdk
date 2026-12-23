<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person\AdditionalTosAcceptances;

use \SDKRuntime\Models\DTO;

final class Account extends DTO
{
    public int $date;

    public string $ip;

    public string $user_agent;
}
