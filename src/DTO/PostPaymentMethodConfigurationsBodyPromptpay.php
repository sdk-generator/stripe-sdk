<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyPromptpay extends DTO
{
    public PostPaymentMethodConfigurationsBodyPromptpayDisplayPreference $display_preference;
}
