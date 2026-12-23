<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsConfigurationBodyCard extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodyCardDisplayPreference $display_preference;
}
