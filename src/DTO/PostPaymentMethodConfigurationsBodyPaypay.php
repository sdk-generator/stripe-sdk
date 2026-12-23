<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyPaypay extends DTO
{
    public PostPaymentMethodConfigurationsBodyPaypayDisplayPreference $display_preference;
}
