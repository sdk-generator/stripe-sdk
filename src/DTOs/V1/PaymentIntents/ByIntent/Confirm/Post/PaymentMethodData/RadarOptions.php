<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class RadarOptions extends DTO
{
    #[Length(max: 5000)]
    public string $session;
}
