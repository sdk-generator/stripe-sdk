<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsConfigurationBodyWechatPay extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodyWechatPayDisplayPreference $display_preference;
}
