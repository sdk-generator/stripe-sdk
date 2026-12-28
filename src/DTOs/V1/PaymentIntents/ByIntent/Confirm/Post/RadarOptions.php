<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class RadarOptions extends DTO
{
    public string $referrer;

    #[Length(max: 5000)]
    public string $session;
}
