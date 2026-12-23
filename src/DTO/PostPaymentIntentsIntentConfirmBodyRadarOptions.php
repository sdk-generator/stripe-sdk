<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyRadarOptions extends DTO
{
    public string $referrer;

    #[Length(max: 5000)]
    public string $session;
}
