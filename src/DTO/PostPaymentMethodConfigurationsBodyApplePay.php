<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyApplePay extends DTO
{
    public PostPaymentMethodConfigurationsBodyApplePayDisplayPreference $display_preference;
}
