<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsConfigurationBodyGiropay extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodyGiropayDisplayPreference $display_preference;
}
