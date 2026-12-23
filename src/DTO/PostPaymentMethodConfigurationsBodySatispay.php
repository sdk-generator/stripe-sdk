<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodySatispay extends DTO
{
    public PostPaymentMethodConfigurationsBodySatispayDisplayPreference $display_preference;
}
