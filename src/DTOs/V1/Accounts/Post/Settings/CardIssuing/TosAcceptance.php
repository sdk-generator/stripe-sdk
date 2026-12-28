<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Settings\CardIssuing;

use \SDKRuntime\Models\DTO;

final class TosAcceptance extends DTO
{
    public int $date;

    public string $ip;

    public string $user_agent;
}
