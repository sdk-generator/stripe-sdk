<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyFpx extends DTO
{
    public PostPaymentMethodConfigurationsBodyFpxDisplayPreference $display_preference;
}
