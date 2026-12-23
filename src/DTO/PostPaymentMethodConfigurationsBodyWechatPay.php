<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyWechatPay extends DTO
{
    public PostPaymentMethodConfigurationsBodyWechatPayDisplayPreference $display_preference;
}
