<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\AccountSessions\Post\Components\PaymentMethodSettings\Features;

final class PaymentMethodSettings extends DTO
{
    #[Required]
    public bool $enabled;

    public Features $features;
}
