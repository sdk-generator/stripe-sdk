<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsConfigurationBodyPaypay extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodyPaypayDisplayPreference $display_preference;
}
