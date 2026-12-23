<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyGiropay extends DTO
{
    public PostPaymentMethodConfigurationsBodyGiropayDisplayPreference $display_preference;
}
