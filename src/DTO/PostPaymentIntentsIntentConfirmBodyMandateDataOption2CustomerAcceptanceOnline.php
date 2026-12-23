<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyMandateDataOption2CustomerAcceptanceOnline extends DTO
{
    public string $ip_address;

    #[Length(max: 5000)]
    public string $user_agent;
}
