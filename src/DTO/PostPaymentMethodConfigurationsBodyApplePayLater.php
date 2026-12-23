<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyApplePayLater extends DTO
{
    public PostPaymentMethodConfigurationsBodyApplePayLaterDisplayPreference $display_preference;
}
