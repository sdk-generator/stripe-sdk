<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodySamsungPay extends DTO
{
    public PostPaymentMethodConfigurationsBodySamsungPayDisplayPreference $display_preference;
}
