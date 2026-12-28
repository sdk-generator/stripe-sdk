<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TosAcceptance extends DTO
{
    public int $date;

    public string $ip;

    #[Length(max: 5000)]
    public string $service_agreement;

    #[Length(max: 5000)]
    public string $user_agent;
}
