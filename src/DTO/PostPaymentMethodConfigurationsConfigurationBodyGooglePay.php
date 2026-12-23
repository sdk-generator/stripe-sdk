<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsConfigurationBodyGooglePay extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodyGooglePayDisplayPreference $display_preference;
}
