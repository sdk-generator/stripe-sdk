<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyPayco extends DTO
{
    public PostPaymentMethodConfigurationsBodyPaycoDisplayPreference $display_preference;
}
