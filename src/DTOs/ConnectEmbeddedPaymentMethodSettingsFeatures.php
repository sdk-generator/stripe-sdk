<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedPaymentMethodSettingsFeatures extends DTO
{
    #[Required]
    public bool $disable_stripe_user_authentication;
}
