<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyGooglePay extends DTO
{
    public PostPaymentMethodConfigurationsBodyGooglePayDisplayPreference $display_preference;
}
