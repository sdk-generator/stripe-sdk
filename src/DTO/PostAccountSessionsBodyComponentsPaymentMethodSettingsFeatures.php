<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsPaymentMethodSettingsFeatures extends DTO
{
    public bool $disable_stripe_user_authentication;
}
