<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyMandateDataOption1CustomerAcceptanceOnline extends DTO
{
    #[Required]
    public string $ip_address;

    #[Required, Length(max: 5000)]
    public string $user_agent;
}
