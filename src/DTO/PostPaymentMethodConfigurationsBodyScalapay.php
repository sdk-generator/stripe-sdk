<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyScalapay extends DTO
{
    public PostPaymentMethodConfigurationsBodyScalapayDisplayPreference $display_preference;
}
