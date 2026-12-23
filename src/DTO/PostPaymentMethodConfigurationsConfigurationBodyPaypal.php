<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsConfigurationBodyPaypal extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodyPaypalDisplayPreference $display_preference;
}
