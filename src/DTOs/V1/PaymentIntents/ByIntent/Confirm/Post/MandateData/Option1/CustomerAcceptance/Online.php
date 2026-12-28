<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData\Option1\CustomerAcceptance;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Online extends DTO
{
    #[Required]
    public string $ip_address;

    #[Required, Length(max: 5000)]
    public string $user_agent;
}
