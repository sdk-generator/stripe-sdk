<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post\Mandate\Acceptance;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Online extends DTO
{
    public int $date;

    public string $ip;

    #[Length(max: 5000)]
    public string $user_agent;
}
