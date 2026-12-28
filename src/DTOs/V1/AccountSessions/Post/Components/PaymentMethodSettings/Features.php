<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components\PaymentMethodSettings;

use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    public bool $disable_stripe_user_authentication;
}
