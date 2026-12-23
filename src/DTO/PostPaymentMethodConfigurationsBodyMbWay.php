<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyMbWay extends DTO
{
    public PostPaymentMethodConfigurationsBodyMbWayDisplayPreference $display_preference;
}
