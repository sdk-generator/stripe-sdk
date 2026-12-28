<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData\Option2\CustomerAcceptance;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Online extends DTO
{
    public string $ip_address;

    #[Length(max: 5000)]
    public string $user_agent;
}
