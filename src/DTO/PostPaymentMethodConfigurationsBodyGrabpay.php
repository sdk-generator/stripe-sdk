<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyGrabpay extends DTO
{
    public PostPaymentMethodConfigurationsBodyGrabpayDisplayPreference $display_preference;
}
