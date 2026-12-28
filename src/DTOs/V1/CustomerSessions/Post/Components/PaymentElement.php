<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\PaymentElement\Features;

final class PaymentElement extends DTO
{
    #[Required]
    public bool $enabled;

    public Features $features;
}
