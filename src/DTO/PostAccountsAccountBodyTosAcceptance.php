<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodyTosAcceptance extends DTO
{
    public int $date;

    public string $ip;

    #[Length(max: 5000)]
    public string $service_agreement;

    #[Length(max: 5000)]
    public string $user_agent;
}
